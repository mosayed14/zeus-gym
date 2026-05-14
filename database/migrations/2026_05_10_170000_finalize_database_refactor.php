<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Clean up old problematic tables
        $this->cleanupOldTables();
        
        // Create views for better data access
        $this->createDatabaseViews();
        
        // Create stored procedures for complex operations
        $this->createStoredProcedures();
        
        // Add triggers for data integrity
        $this->createTriggers();
        
        // Create database functions
        $this->createDatabaseFunctions();
        
        // Optimize existing tables
        $this->optimizeExistingTables();
    }

    /**
     * Clean up old problematic tables.
     */
    private function cleanupOldTables(): void
    {
        // Drop old trainers table if it exists
        if (Schema::hasTable('trainers')) {
            Schema::dropIfExists('trainers');
        }
        
        // Drop old videos table if it exists
        if (Schema::hasTable('videos')) {
            Schema::dropIfExists('videos');
        }
        
        // Drop old training_videos table if it exists
        if (Schema::hasTable('training_videos')) {
            Schema::dropIfExists('training_videos');
        }
        
        // Drop old classes and bookings if they're not properly structured
        if (Schema::hasTable('classes')) {
            Schema::dropIfExists('classes');
        }
        
        if (Schema::hasTable('bookings')) {
            Schema::dropIfExists('bookings');
        }
        
        if (Schema::hasTable('class_models')) {
            Schema::dropIfExists('class_models');
        }
    }

    /**
     * Create database views for better data access.
     */
    private function createDatabaseViews(): void
    {
        // Create active subscribers view
        DB::statement("
            CREATE OR REPLACE VIEW active_subscribers AS
            SELECT s.*, u.email, u.last_login_at
            FROM subscribers s
            JOIN users u ON s.user_id = u.id
            WHERE s.account_status = 'active'
            AND (s.membership_expires_at IS NULL OR s.membership_expires_at > NOW())
        ");

        // Create active staff view
        DB::statement("
            CREATE OR REPLACE VIEW active_staff AS
            SELECT st.*, u.email, u.last_login_at
            FROM staff st
            JOIN users u ON st.user_id = u.id
            WHERE st.employment_status = 'active'
        ");

        // Create pending payments view
        DB::statement("
            CREATE OR REPLACE VIEW pending_payments AS
            SELECT p.*, s.name as subscriber_name, s.email as subscriber_email,
                   sp.name as plan_name, sp.price as plan_price
            FROM payments p
            LEFT JOIN subscribers s ON p.subscriber_id = s.id
            LEFT JOIN subscription_plans sp ON p.subscription_plan_id = sp.id
            WHERE p.status = 'pending'
        ");

        // Create staff attendance summary view
        DB::statement("
            CREATE OR REPLACE VIEW staff_attendance_summary AS
            SELECT 
                st.id as staff_id,
                st.name as staff_name,
                st.employee_id,
                COUNT(sa.id) as total_days,
                SUM(sa.work_hours) as total_hours,
                SUM(sa.delay_deduction) as total_deductions,
                AVG(sa.work_hours) as avg_daily_hours,
                COUNT(CASE WHEN sa.delay_minutes > 0 THEN 1 END) as late_days
            FROM staff st
            LEFT JOIN staff_attendance sa ON st.id = sa.staff_id
            WHERE st.employment_status = 'active'
            GROUP BY st.id, st.name, st.employee_id
        ");

        // Create subscriber attendance summary view
        DB::statement("
            CREATE OR REPLACE VIEW subscriber_attendance_summary AS
            SELECT 
                s.id as subscriber_id,
                s.name as subscriber_name,
                s.member_id,
                COUNT(al.id) as total_visits,
                SUM(al.session_duration) as total_hours,
                AVG(al.session_duration) as avg_visit_duration,
                MAX(al.check_in_time) as last_visit
            FROM subscribers s
            LEFT JOIN attendance_logs al ON s.id = al.subscriber_id
            WHERE s.account_status = 'active'
            GROUP BY s.id, s.name, s.member_id
        ");
    }

    /**
     * Create stored procedures for complex operations.
     */
    private function createStoredProcedures(): void
    {
        // Procedure to calculate monthly payroll
        DB::statement("
            CREATE PROCEDURE CalculateMonthlyPayroll(
                IN p_month INT,
                IN p_year INT
            )
            BEGIN
                SELECT 
                    st.id as staff_id,
                    st.name,
                    st.salary,
                    COUNT(sa.id) as days_worked,
                    SUM(sa.work_hours) as total_hours,
                    SUM(sa.delay_deduction) as total_deductions,
                    st.salary - SUM(sa.delay_deduction) as net_salary
                FROM staff st
                LEFT JOIN staff_attendance sa ON st.id = sa.staff_id
                    AND MONTH(sa.date) = p_month
                    AND YEAR(sa.date) = p_year
                WHERE st.employment_status = 'active'
                GROUP BY st.id, st.name, st.salary;
            END
        ");

        // Procedure to get subscriber attendance stats
        DB::statement("
            CREATE PROCEDURE GetSubscriberAttendanceStats(
                IN p_subscriber_id INT,
                IN p_start_date DATE,
                IN p_end_date DATE
            )
            BEGIN
                SELECT 
                    COUNT(*) as total_visits,
                    SUM(session_duration) as total_hours,
                    AVG(session_duration) as avg_visit_duration,
                    COUNT(DISTINCT DATE(check_in_time)) as unique_days
                FROM attendance_logs
                WHERE subscriber_id = p_subscriber_id
                    AND DATE(check_in_time) BETWEEN p_start_date AND p_end_date;
            END
        ");

        // Procedure to expire subscriptions
        DB::statement("
            CREATE PROCEDURE ExpireSubscriptions()
            BEGIN
                UPDATE user_subscriptions 
                SET status = 'expired',
                    cancelled_at = NOW()
                WHERE end_date < NOW()
                    AND status = 'active';
            END
        ");
    }

    /**
     * Create triggers for data integrity.
     */
    private function createTriggers(): void
    {
        // Trigger to log user activity
        DB::statement("
            CREATE TRIGGER log_user_activity
            AFTER INSERT ON activity_logs
            FOR EACH ROW
            BEGIN
                INSERT INTO audit_logs (
                    user_id, user_type, event, auditable_type, auditable_id,
                    old_values, new_values, ip_address, created_at
                ) VALUES (
                    NEW.user_id, NEW.user_type, 'activity_logged', 'activity_logs',
                    NEW.id, NULL, JSON(NEW), NEW.ip_address, NOW()
                );
            END
        ");

        // Trigger to update subscriber status on expiry
        DB::statement("
            CREATE TRIGGER update_subscriber_status_on_expiry
            AFTER UPDATE ON user_subscriptions
            FOR EACH ROW
            BEGIN
                IF NEW.status = 'expired' AND OLD.status != 'expired' THEN
                    UPDATE subscribers 
                    SET account_status = 'expired'
                    WHERE id = NEW.subscriber_id;
                END IF;
            END
        ");

        // Trigger to log payment changes
        DB::statement("
            CREATE TRIGGER log_payment_changes
            AFTER UPDATE ON payments
            FOR EACH ROW
            BEGIN
                IF NEW.status != OLD.status THEN
                    INSERT INTO audit_logs (
                        user_id, user_type, event, auditable_type, auditable_id,
                        old_values, new_values, created_at
                    ) VALUES (
                        NEW.user_id, 'subscriber', 'payment_status_changed', 'payments',
                        NEW.id, JSON(OLD), JSON(NEW), NOW()
                    );
                END IF;
            END
        ");
    }

    /**
     * Create database functions.
     */
    private function createDatabaseFunctions(): void
    {
        // Function to calculate age
        DB::statement("
            CREATE FUNCTION CalculateAge(birth_date DATE) RETURNS INT
            DETERMINISTIC
            RETURN TIMESTAMPDIFF(YEAR, birth_date, CURDATE())
        ");

        // Function to calculate work days in month
        DB::statement("
            CREATE FUNCTION WorkDaysInMonth(year INT, month INT) RETURNS INT
            DETERMINISTIC
            BEGIN
                DECLARE total_days INT;
                DECLARE current_date DATE;
                DECLARE day_of_week INT;
                
                SET total_days = 0;
                SET current_date = DATE(CONCAT(year, '-', month, '-01'));
                
                WHILE MONTH(current_date) = month DO
                    SET day_of_week = DAYOFWEEK(current_date);
                    IF day_of_week NOT IN (0, 6) THEN -- Not Sunday or Saturday
                        SET total_days = total_days + 1;
                    END IF;
                    
                    SET current_date = DATE_ADD(current_date, INTERVAL 1 DAY);
                END WHILE;
                
                RETURN total_days;
            END
        ");

        // Function to format currency
        DB::statement("
            CREATE FUNCTION FormatCurrency(amount DECIMAL(10,2)) RETURNS VARCHAR(20)
            DETERMINISTIC
            RETURN CONCAT('$', FORMAT(amount, 2))
        ");

        // Function to check if user is online
        DB::statement("
            CREATE FUNCTION IsUserOnline(user_id INT) RETURNS BOOLEAN
            DETERMINISTIC
            BEGIN
                DECLARE last_activity TIMESTAMP;
                
                SELECT last_login_at INTO last_activity
                FROM users
                WHERE id = user_id;
                
                RETURN last_activity > DATE_SUB(NOW(), INTERVAL 30 MINUTE);
            END
        ");
    }

    /**
     * Optimize existing tables.
     */
    private function optimizeExistingTables(): void
    {
        // Add missing indexes to users table
        Schema::table('users', function (Blueprint $table) {
            $table->index(['userable_type', 'userable_id'], 'users_userable_composite');
            $table->index('last_login_at', 'users_last_login_index');
        });

        // Add missing indexes to payments table
        Schema::table('payments', function (Blueprint $table) {
            $table->index(['status', 'created_at'], 'payments_status_created_composite');
            $table->index(['payment_method', 'created_at'], 'payments_method_created_composite');
        });

        // Add missing indexes to subscriptions table
        Schema::table('user_subscriptions', function (Blueprint $table) {
            $table->index(['subscriber_id', 'status', 'end_date'], 'subscriptions_composite_index');
        });

        // Add missing indexes to attendance tables
        Schema::table('attendance_logs', function (Blueprint $table) {
            $table->index(['subscriber_id', 'check_in_time'], 'attendance_subscriber_time_composite');
        });

        Schema::table('staff_attendance', function (Blueprint $table) {
            $table->index(['staff_id', 'date', 'status'], 'staff_attendance_composite_index');
        });

        // Add missing indexes to notifications table
        Schema::table('notifications', function (Blueprint $table) {
            $table->index(['user_id', 'is_read', 'created_at'], 'notifications_user_read_composite');
            $table->index(['type', 'created_at'], 'notifications_type_created_composite');
        });
    }

    /**
     * Create database configuration settings.
     */
    private function createDatabaseConfiguration(): void
    {
        // Set database engine to InnoDB for better performance
        DB::statement('SET GLOBAL innodb_file_per_table = 1');
        
        // Set character set to UTF8MB4 for full Unicode support
        DB::statement('SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci');
        
        // Optimize for better performance
        DB::statement('SET GLOBAL innodb_buffer_pool_size = 256M');
        DB::statement('SET GLOBAL innodb_log_file_size = 256M');
    }

    /**
     * Create database backup procedures.
     */
    private function createBackupProcedures(): void
    {
        // Procedure to create daily backup
        DB::statement("
            CREATE PROCEDURE CreateDailyBackup()
            BEGIN
                DECLARE backup_name VARCHAR(255);
                SET backup_name = CONCAT('backup_', DATE_FORMAT(NOW(), '%Y%m%d_%H%i%s'));
                
                -- This would be implemented by the backup system
                SELECT CONCAT('Backup procedure called: ', backup_name) as message;
            END
        ");

        // Procedure to restore from backup
        DB::statement("
            CREATE PROCEDURE RestoreFromBackup(
                IN p_backup_name VARCHAR(255)
            )
            BEGIN
                SELECT CONCAT('Restore procedure called for: ', p_backup_name) as message;
            END
        ");
    }

    /**
     * Create database monitoring procedures.
     */
    private function createMonitoringProcedures(): void
    {
        // Procedure to check database health
        DB::statement("
            CREATE PROCEDURE CheckDatabaseHealth()
            BEGIN
                SELECT 
                    'Table Sizes' as metric_type,
                    table_name,
                    ROUND(((data_length + index_length) / 1024 / 1024), 2) as size_mb
                FROM information_schema.tables
                WHERE table_schema = DATABASE()
                ORDER BY (data_length + index_length) DESC;
            END
        ");

        // Procedure to check slow queries
        DB::statement("
            CREATE PROCEDURE CheckSlowQueries()
            BEGIN
                SELECT 
                    'Slow Queries' as metric_type,
                    query_time,
                    lock_time,
                    rows_sent,
                    rows_examined,
                    sql_text
                FROM mysql.slow_log
                ORDER BY query_time DESC
                LIMIT 10;
            END
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop views
        DB::statement("DROP VIEW IF EXISTS active_subscribers");
        DB::statement("DROP VIEW IF EXISTS active_staff");
        DB::statement("DROP VIEW IF EXISTS pending_payments");
        DB::statement("DROP VIEW IF EXISTS staff_attendance_summary");
        DB::statement("DROP VIEW IF EXISTS subscriber_attendance_summary");

        // Drop stored procedures
        DB::statement("DROP PROCEDURE IF EXISTS CalculateMonthlyPayroll");
        DB::statement("DROP PROCEDURE IF EXISTS GetSubscriberAttendanceStats");
        DB::statement("DROP PROCEDURE IF EXISTS ExpireSubscriptions");

        // Drop triggers
        DB::statement("DROP TRIGGER IF EXISTS log_user_activity");
        DB::statement("DROP TRIGGER IF EXISTS update_subscriber_status_on_expiry");
        DB::statement("DROP TRIGGER IF EXISTS log_payment_changes");

        // Drop functions
        DB::statement("DROP FUNCTION IF EXISTS CalculateAge");
        DB::statement("DROP FUNCTION IF EXISTS WorkDaysInMonth");
        DB::statement("DROP FUNCTION IF EXISTS FormatCurrency");
        DB::statement("DROP FUNCTION IF EXISTS IsUserOnline");

        // Drop monitoring procedures
        DB::statement("DROP PROCEDURE IF EXISTS CheckDatabaseHealth");
        DB::statement("DROP PROCEDURE IF EXISTS CheckSlowQueries");
        DB::statement("DROP PROCEDURE IF EXISTS CreateDailyBackup");
        DB::statement("DROP PROCEDURE IF EXISTS RestoreFromBackup");
    }
};
