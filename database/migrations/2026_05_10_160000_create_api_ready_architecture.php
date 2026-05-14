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
        // Create API-specific tables and optimizations
        $this->createApiTokensTable();
        $this->createApiRateLimitsTable();
        $this->createApiLogsTable();
        $this->createApiVersionsTable();
        $this->createWebhooksTable();
        $this->createApiKeysTable();
        
        // Add API-specific columns to existing tables
        $this->addApiColumnsToExistingTables();
        
        // Create API response caching
        $this->createApiResponseCacheTable();
        
        // Add performance monitoring
        $this->createPerformanceMetricsTable();
    }

    /**
     * Create API tokens table for enhanced token management.
     */
    private function createApiTokensTable(): void
    {
        Schema::create('api_tokens_enhanced', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('token', 64)->unique();
            $table->string('name'); // Token name for identification
            $table->text('abilities')->nullable(); // JSON array of abilities
            $table->string('ip_address')->nullable(); // IP restriction
            $table->text('user_agent')->nullable(); // User agent restriction
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_revoked')->default(false);
            $table->text('revocation_reason')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'expires_at']);
            $table->index(['token', 'is_revoked']);
            $table->index('last_used_at');
        });
    }

    /**
     * Create API rate limits table.
     */
    private function createApiRateLimitsTable(): void
    {
        Schema::create('api_rate_limits', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // Rate limit key
            $table->string('ip_address')->nullable();
            $table->string('endpoint')->nullable(); // API endpoint
            $table->integer('requests')->default(0);
            $table->integer('max_requests')->default(60);
            $table->integer('window_minutes')->default(1);
            $table->timestamp('reset_at');
            $table->timestamps();

            $table->index(['key', 'ip_address']);
            $table->index(['endpoint', 'reset_at']);
        });
    }

    /**
     * Create API logs table for comprehensive logging.
     */
    private function createApiLogsTable(): void
    {
        Schema::create('api_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('request_id')->unique(); // Unique request identifier
            $table->string('method'); // GET, POST, PUT, DELETE
            $table->string('endpoint'); // API endpoint
            $table->json('request_data')->nullable(); // Request payload
            $table->json('response_data')->nullable(); // Response data (truncated)
            $table->integer('response_code')->nullable();
            $table->integer('response_time_ms')->nullable(); // Response time in milliseconds
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->string('error_message')->nullable();
            $table->enum('status', ['success', 'error', 'timeout'])->default('success');
            $table->timestamp('created_at');

            $table->index(['user_id', 'created_at']);
            $table->index(['endpoint', 'created_at']);
            $table->index(['status', 'created_at']);
            $table->index('request_id');
        });
    }

    /**
     * Create API versions table for versioning.
     */
    private function createApiVersionsTable(): void
    {
        Schema::create('api_versions', function (Blueprint $table) {
            $table->id();
            $table->string('version')->unique(); // v1.0.0, v1.1.0, etc.
            $table->string('description')->nullable();
            $table->enum('status', ['development', 'stable', 'deprecated', 'unsupported'])->default('development');
            $table->date('release_date')->nullable();
            $table->date('deprecation_date')->nullable();
            $table->date('end_of_life_date')->nullable();
            $table->json('endpoints')->nullable(); // Available endpoints in this version
            $table->boolean('is_current')->default(false);
            $table->timestamps();

            $table->index(['status', 'is_current']);
            $table->index('release_date');
        });
    }

    /**
     * Create webhooks table for integrations.
     */
    private function createWebhooksTable(): void
    {
        Schema::create('webhooks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('url');
            $table->string('secret'); // Webhook secret
            $table->json('events'); // Events to trigger
            $table->boolean('is_active')->default(true);
            $table->integer('retry_count')->default(0);
            $table->timestamp('last_triggered_at')->nullable();
            $table->text('last_error')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'is_active']);
            $table->index('url');
        });
    }

    /**
     * Create API keys table for external integrations.
     */
    private function createApiKeysTable(): void
    {
        Schema::create('api_keys', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('key')->unique();
            $table->string('name');
            $table->json('permissions')->nullable(); // JSON array of permissions
            $table->string('description')->nullable();
            $table->json('allowed_ips')->nullable(); // IP whitelist
            $table->json('allowed_endpoints')->nullable(); // Endpoint restrictions
            $table->integer('rate_limit_per_hour')->default(1000);
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'is_active']);
            $table->index(['key', 'is_active']);
        });
    }

    /**
     * Add API-specific columns to existing tables.
     */
    private function addApiColumnsToExistingTables(): void
    {
        // Add API columns to users table
        Schema::table('users', function (Blueprint $table) {
            $table->string('api_token')->nullable()->unique();
            $table->timestamp('api_token_expires_at')->nullable();
            $table->json('api_permissions')->nullable();
            $table->boolean('api_enabled')->default(false);
            $table->string('api_version_preference')->default('v1');
        });

        // Add API columns to subscribers table
        Schema::table('subscribers', function (Blueprint $table) {
            $table->string('api_access_key')->nullable()->unique();
            $table->boolean('api_access_enabled')->default(false);
            $table->json('api_permissions')->nullable();
        });

        // Add API columns to staff table
        Schema::table('staff', function (Blueprint $table) {
            $table->string('api_access_key')->nullable()->unique();
            $table->boolean('api_access_enabled')->default(false);
            $table->json('api_permissions')->nullable();
        });

        // Add API columns to admins table
        Schema::table('admins', function (Blueprint $table) {
            $table->string('api_access_key')->nullable()->unique();
            $table->boolean('api_access_enabled')->default(false);
            $table->json('api_permissions')->nullable();
        });

        // Add API columns to payments table
        Schema::table('payments', function (Blueprint $table) {
            $table->string('api_transaction_id')->nullable()->unique();
            $table->string('payment_gateway')->nullable(); // stripe, paypal, etc.
            $table->json('gateway_response')->nullable();
            $table->string('webhook_id')->nullable();
        });

        // Add API columns to subscriptions table
        Schema::table('user_subscriptions', function (Blueprint $table) {
            $table->string('api_subscription_id')->nullable()->unique();
            $table->string('external_plan_id')->nullable();
            $table->json('api_metadata')->nullable();
        });
    }

    /**
     * Create API response cache table.
     */
    private function createApiResponseCacheTable(): void
    {
        Schema::create('api_response_cache', function (Blueprint $table) {
            $table->id();
            $table->string('cache_key')->unique();
            $table->json('response_data');
            $table->integer('response_size_bytes');
            $table->integer('hit_count')->default(0);
            $table->timestamp('expires_at');
            $table->timestamps();

            $table->index(['cache_key', 'expires_at']);
        });
    }

    /**
     * Create performance metrics table.
     */
    private function createPerformanceMetricsTable(): void
    {
        Schema::create('performance_metrics', function (Blueprint $table) {
            $table->id();
            $table->string('metric_name');
            $table->string('metric_type'); // counter, gauge, histogram
            $table->decimal('value', 15, 4);
            $table->json('tags')->nullable(); // Additional metadata
            $table->string('endpoint')->nullable();
            $table->string('method')->nullable();
            $table->integer('response_time_ms')->nullable();
            $table->timestamp('recorded_at');

            $table->index(['metric_name', 'recorded_at']);
            $table->index(['endpoint', 'recorded_at']);
        });
    }

    /**
     * Create API documentation cache.
     */
    private function createApiDocumentationCache(): void
    {
        Schema::create('api_documentation_cache', function (Blueprint $table) {
            $table->id();
            $table->string('version');
            $table->string('endpoint');
            $table->string('method');
            $table->json('documentation');
            $table->json('examples')->nullable();
            $table->timestamp('generated_at');
            $table->timestamp('expires_at');

            $table->unique(['version', 'endpoint', 'method']);
            $table->index(['version', 'expires_at']);
        });
    }

    /**
     * Add API-specific indexes for performance.
     */
    private function addApiIndexes(): void
    {
        Schema::table('api_logs', function (Blueprint $table) {
            $table->index(['response_code', 'created_at']);
            $table->index(['response_time_ms', 'created_at']);
            $table->index(['method', 'endpoint', 'created_at']);
        });

        Schema::table('api_response_cache', function (Blueprint $table) {
            $table->index('hit_count');
            $table->index('expires_at');
        });

        Schema::table('performance_metrics', function (Blueprint $table) {
            $table->index(['metric_type', 'recorded_at']);
            $table->index(['tags', 'recorded_at']);
        });
    }

    /**
     * Create API rate limiting configuration.
     */
    private function createApiRateLimitingConfig(): void
    {
        Schema::create('api_rate_limit_config', function (Blueprint $table) {
            $table->id();
            $table->string('endpoint_pattern');
            $table->string('user_type'); // admin, staff, subscriber, guest
            $table->integer('requests_per_minute')->default(60);
            $table->integer('requests_per_hour')->default(1000);
            $table->integer('requests_per_day')->default(10000);
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();

            $table->unique(['endpoint_pattern', 'user_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop tables in reverse order
        Schema::dropIfExists('api_rate_limit_config');
        Schema::dropIfExists('performance_metrics');
        Schema::dropIfExists('api_documentation_cache');
        Schema::dropIfExists('api_response_cache');
        Schema::dropIfExists('api_keys');
        Schema::dropIfExists('webhooks');
        Schema::dropIfExists('api_versions');
        Schema::dropIfExists('api_logs');
        Schema::dropIfExists('api_rate_limits');
        Schema::dropIfExists('api_tokens_enhanced');
    }
};
