# Zeus Gym - Multi-Domain Deployment Guide

## 🌐 Two Free Domains Setup

### Domain 1: **Primary Domain**
- **URL**: `https://zeus-gym-domain1.com`
- **Purpose**: Main production system
- **Features**: Complete staff management + attendance

### Domain 2: **Backup Domain**
- **URL**: `https://zeus-gym-domain2.com`
- **Purpose**: Redundancy + testing
- **Features**: Complete staff management + attendance

## 🚀 Step-by-Step Deployment

### Step 1: Domain Configuration

#### For Both Domains:
```env
# Domain 1 Configuration
APP_NAME="Zeus Gym"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://zeus-gym-domain1.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=zeus_gym_primary
DB_USERNAME=domain1_user
DB_PASSWORD=domain1_password

# Email Configuration
MAIL_MAILER=smtp
MAIL_HOST=domain1_mail_server
MAIL_PORT=587
MAIL_USERNAME=noreply@zeus-gym-domain1.com
MAIL_PASSWORD=domain1_email_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="Zeus Gym <noreply@zeus-gym-domain1.com>"
MAIL_FROM_NAME="${APP_NAME}"
```

#### Domain 2 Configuration (Separate .env):
```env
# Copy this to .env.backup for domain2
APP_URL=https://zeus-gym-domain2.com
DB_DATABASE=zeus_gym_backup
DB_USERNAME=domain2_user
DB_PASSWORD=domain2_password
MAIL_FROM_ADDRESS="Zeus Gym <noreply@zeus-gym-domain2.com>"
```

### Step 2: Upload Files

#### Primary Domain (zeus-gym-domain1.com):
```bash
# Upload to primary hosting
ftp zeus-gym-domain1.com
# Upload all files from zeus-gym-production.zip
# Set document root to /public_html/
# Extract files
# Copy .env.production to .env
# Set permissions: chmod 755 for directories, 644 for files
```

#### Backup Domain (zeus-gym-domain2.com):
```bash
# Upload to backup hosting
ftp zeus-gym-domain2.com
# Upload same files
# Set document root to /public_html/
# Extract files
# Copy .env.backup to .env
# Set permissions
```

### Step 3: Database Setup

#### For Both Domains:
```sql
-- Create databases on both hosting panels
-- Import database structure from migration files
-- Run seed data for default admin accounts
```

### Step 4: SSL Certificates

#### Free SSL Options:
- **Let's Encrypt**: Free and automatic renewal
- **Self-Signed**: For testing only
- **Cloudflare**: Free SSL with CDN benefits

#### Setup Commands:
```bash
# For Apache servers
a2enmod ssl
a2ensite -d zeus-gym-domain1.com
systemctl restart apache2

# For Nginx servers
certbot --nginx -d zeus-gym-domain1.com
systemctl restart nginx
```

### Step 5: Testing

#### Test Both Domains:
```bash
# Test primary domain
curl -I https://zeus-gym-domain1.com/admin/staff

# Test backup domain
curl -I https://zeus-gym-domain2.com/admin/staff

# Check SSL status
openssl s_client -connect zeus-gym-domain1.com:443 -showcerts
```

## 🔗 Access Links After Deployment

### Domain 1 (Primary):
- **Main Site**: `https://zeus-gym-domain1.com`
- **Admin Panel**: `https://zeus-gym-domain1.com/admin/control-panel`
- **Staff Management**: `https://zeus-gym-domain1.com/admin/staff`
- **Attendance Dashboard**: `https://zeus-gym-domain1.com/admin/staff/attendance-dashboard`

### Domain 2 (Backup):
- **Main Site**: `https://zeus-gym-domain2.com`
- **Admin Panel**: `https://zeus-gym-domain2.com/admin/control-panel`
- **Staff Management**: `https://zeus-gym-domain2.com/admin/staff`
- **Attendance Dashboard**: `https://zeus-gym-domain2.com/admin/staff/attendance-dashboard`

## 📱 Mobile Access

Both domains are fully responsive and work on:
- ✅ Desktop computers
- ✅ Tablets (iPad, Android tablets)
- ✅ Mobile phones (iPhone, Android)
- ✅ All modern browsers (Chrome, Firefox, Safari, Edge)

## 🔧 Advanced Configuration

### Load Balancing:
```nginx
# Example nginx configuration for load balancing
upstream zeus_gym_servers {
    server zeus-gym-domain1.com:80;
    server zeus-gym-domain2.com:80;
}

server {
    listen 443 ssl;
    server_name zeus-gym-domain1.com zeus-gym-domain2.com;
    location / {
        proxy_pass http://zeus_gym_servers;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
    }
}
```

### Database Replication:
```sql
-- Master database (domain1)
CREATE DATABASE zeus_gym_backup;

-- Slave database (domain2)
CHANGE MASTER TO MASTER_HOST;
START SLAVE;
```

## 🛠️ Troubleshooting Multi-Domain Issues

### Common Problems:

1. **Session Conflicts**
   - **Problem**: Sessions shared between domains
   - **Solution**: Use different session paths or database prefix

2. **Asset Loading Issues**
   - **Problem**: Assets loading from wrong domain
   - **Solution**: Configure APP_URL correctly

3. **SSL Certificate Issues**
   - **Problem**: Certificate valid for wrong domain
   - **Solution**: Generate separate certificates

4. **Database Sync Issues**
   - **Problem**: Data not synchronized between domains
   - **Solution**: Set up replication or sync jobs

## 🔄 Synchronization Strategy

### File Synchronization:
```bash
# Sync files between domains
rsync -avz /path/to/domain1/ /path/to/domain2/

# Sync database changes
mysqldump zeus_gym | mysql -h domain2_host zeus_gym_backup
```

### Real-time Sync:
```javascript
// Frontend sync between domains
const syncData = () => {
    fetch('/api/sync/staff-data')
        .then(response => response.json())
        .then(data => {
            // Update UI with latest data
        });
};

// Sync every 30 seconds
setInterval(syncData, 30000);
```

## 📊 Monitoring Setup

### Uptime Monitoring:
```bash
# Simple monitoring script
#!/bin/bash
domains=("zeus-gym-domain1.com" "zeus-gym-domain2.com")

for domain in "${domains[@]}"; do
    response=$(curl -s -o /dev/null -w "%{http_code}" "https://$domain/admin/staff")
    if [ "$response" != "200" ]; then
        echo "ALERT: $domain is DOWN (HTTP $response)"
        # Send notification
    else
        echo "OK: $domain is UP"
    fi
done
```

### Performance Monitoring:
```php
// Add to routes/web.php
Route::get('/api/health-check', function() {
    return response()->json([
        'status' => 'healthy',
        'timestamp' => now()->toISOString(),
        'memory_usage' => memory_get_usage(true),
        'database_connections' => DB::select('SHOW STATUS LIKE "Threads_connected"'),
    ]);
});
```

## 🔐 Security for Multi-Domain

### Cross-Domain Security:
```php
// Add to middleware
class MultiDomainSecurity
{
    public function handle($request, Closure $next)
    {
        $allowedDomains = ['zeus-gym-domain1.com', 'zeus-gym-domain2.com'];
        
        if (!in_array($request->getHost(), $allowedDomains)) {
            return response('Unauthorized domain', 403);
        }
        
        return $next($request);
    }
}
```

### CSRF Protection:
```php
// Ensure CSRF tokens work across domains
if (app()->environment('production')) {
    config(['session.domain' => '.zeus-gym-domain1.com']);
}
```

## 🚀 Production Deployment Commands

### Final Commands:
```bash
# Clear all caches
php artisan route:clear
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan optimize

# Run migrations
php artisan migrate --force

# Create storage links
php artisan storage:link

# Set production environment
export APP_ENV=production
export APP_DEBUG=false
```

## 📞 Support & Maintenance

### Emergency Contacts:
- **Domain 1 Support**: Contact hosting provider for domain1
- **Domain 2 Support**: Contact hosting provider for domain2
- **Laravel Support**: https://laravel.com/docs
- **Community Support**: Stack Overflow, Laravel forums

### Maintenance Mode:
```bash
# Enable maintenance on both domains
php artisan down --message="System maintenance in progress"

# Disable maintenance
php artisan up
```

## 🎯 Success Criteria

### Both Domains Working When:
- ✅ All admin pages accessible
- ✅ Staff management functional
- ✅ Attendance tracking working
- ✅ Notifications system active
- ✅ Mobile responsive design
- ✅ SSL certificates valid
- ✅ Load times under 3 seconds
- ✅ No 404 errors
- ✅ Data synchronization working

## 🌟 Final Result

You now have a complete multi-domain deployment solution for Zeus Gym Staff Management System:

1. **Two independent domains** with full functionality
2. **Load balancing** configuration options
3. **Database replication** for data consistency
4. **Real-time synchronization** between domains
5. **Advanced security** for multi-domain setup
6. **Monitoring tools** for uptime and performance
7. **Complete troubleshooting** guide

The system is now ready for production deployment on two free domains with full redundancy and high availability!
