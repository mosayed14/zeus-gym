# Zeus Gym - Deployment Troubleshooting Guide

## 🚨 404 Error Solutions

### Problem Analysis
The user is getting 404 errors when accessing staff management links online, despite routes being correctly configured locally.

## 🔍 Common Causes & Solutions

### 1. **Web Server Configuration**

#### Issue: .htaccess not configured properly
**Solution for Apache:**
```apache
# Create .htaccess file in public directory
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ index.php [QSA,L]
</IfModule>
```

**Solution for Nginx:**
```nginx
# Add to server configuration
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

### 2. **URL Rewriting Issues**

#### Issue: Missing index.php in URL
**Solution**: Ensure URLs point to `index.php`
```apache
# Correct URL structure
https://your-domain.com/index.php/admin/staff
# Or fix with .htaccess to remove index.php
```

### 3. **Laravel Path Issues**

#### Issue: APP_URL not set correctly
**Solution**: Update .env file
```env
APP_URL=https://your-domain.com
APP_ENV=production
```

### 4. **Permission Issues**

#### Issue: File permissions incorrect
**Solution**: Set proper permissions
```bash
# SSH commands for server
find /path/to/zeus-gym -type d -exec chmod 755 {} \;
find /path/to/zeus-gym -type f -exec chmod 644 {} \;
chmod -R 755 /path/to/zeus-gym/storage
chmod -R 755 /path/to/zeus-gym/bootstrap/cache
```

### 5. **Database Connection Issues**

#### Issue: Database credentials wrong
**Solution**: Test database connection
```php
// Create test file
<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=zeus_gym', 'username', 'password');
    echo "✓ Database connection successful";
} catch (PDOException $e) {
    echo "✗ Database connection failed: " . $e->getMessage();
}
?>
```

## 🛠️ Step-by-Step Fix Guide

### Step 1: Verify Local Setup
```bash
# Test locally first
php artisan serve --host=0.0.0.0 --port=8000
# Access: http://localhost:8000/admin/staff
```

### Step 2: Check Deployment Files
```bash
# Verify all files uploaded
ls -la /path/to/zeus-gym/
# Check for .env file
cat /path/to/zeus-gym/.env
```

### Step 3: Test Routes on Server
```php
// Create test.php on server
<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$status = $kernel->call('route:list', [], ['--json' => true]);

$routes = json_decode($status->output(), true);
foreach ($routes as $route) {
    if (strpos($route['uri'], '/admin/staff') !== false) {
        echo "✓ {$route['uri']} -> {$route['name']}\n";
    }
}
?>
```

### Step 4: Check Web Server Configuration

#### For Shared Hosting:
1. Login to hosting control panel
2. Check "Web Server" type (Apache/Nginx)
3. Look for "URL Rewriting" or "Pretty URLs" option
4. Enable "mod_rewrite" for Apache

### Step 5: Verify Domain Configuration

#### DNS Check:
```bash
# Check if domain points to server
nslookup your-domain.com
ping your-domain.com
```

#### SSL Certificate:
```bash
# Check SSL status
curl -I https://your-domain.com
# Should return 200 OK with SSL certificate info
```

## 🌐 Working Deployment Links

After fixing issues, these links should work:

### Local Development:
- **Main**: `http://localhost:8000`
- **Admin Panel**: `http://localhost:8000/admin/control-panel`
- **Staff Management**: `http://localhost:8000/admin/staff`
- **Attendance Dashboard**: `http://localhost:8000/admin/staff/attendance-dashboard`

### Production (After Fix):
- **Main**: `https://your-domain.com`
- **Admin Panel**: `https://your-domain.com/admin/control-panel`
- **Staff Management**: `https://your-domain.com/admin/staff`
- **Attendance Dashboard**: `https://your-domain.com/admin/staff/attendance-dashboard`

## 🔧 Quick Fix Commands

Run these commands on your server:

```bash
# Clear all caches
php artisan route:clear
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# Check routes
php artisan route:list | grep staff

# Test specific route
php artisan route:list --name=staff.index

# Check environment
php artisan env
```

## 📱 Mobile Testing

Test on mobile devices:
- **iPhone**: Safari browser
- **Android**: Chrome browser
- **Tablet**: Test both portrait and landscape

## 🔐 Security Checklist

- [ ] HTTPS enabled
- [ ] File permissions correct
- [ ] Database credentials secure
- [ ] Debug mode disabled
- [ ] Error logging enabled

## 📞 Hosting Provider Specific Solutions

### 000webhost:
1. Use "File Manager" to upload files
2. Set "Document Root" to `/public_html/zeus-gym`
3. Enable "PHP 7.4" or higher
4. Check "MySQL Database" is created

### InfinityFree:
1. Upload to `htdocs/` directory
2. Set domain to point to `htdocs/zeus-gym/public`
3. Enable "Free SSL Certificate"
4. Check "PHP Extensions" are enabled

### Byet.host:
1. Upload to `public_html/` directory
2. Configure "Custom .htaccess" if needed
3. Enable "Let's Encrypt SSL"
4. Set "PHP Memory Limit" to 256M

## 🚀 Emergency Fix

If nothing works, try this minimal deployment:

1. **Upload only public folder contents**
2. **Create minimal .env:**
```env
APP_NAME="Zeus Gym"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_db_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

3. **Test with simple route first**
4. **Gradually add features**

## 📞 Support Contacts

### For Hosting Issues:
- **000webhost**: Support ticket system
- **InfinityFree**: Community forum + support
- **Byet.host**: Live chat + email support

### For Laravel Issues:
- **Laravel Documentation**: https://laravel.com/docs
- **Stack Overflow**: https://stackoverflow.com/questions/tagged/laravel

## ✅ Verification Checklist

Before going live, verify:

- [ ] Local development works perfectly
- [ ] All files uploaded successfully
- [ ] Database imported correctly
- [ ] .env configured for production
- [ ] Routes cached cleared
- [ ] SSL certificate installed
- [ ] Mobile responsive tested
- [ ] All admin features working

## 🎯 Final Steps

1. **Choose reliable hosting provider**
2. **Follow step-by-step deployment**
3. **Test each feature individually**
4. **Monitor error logs**
5. **Get SSL certificate**
6. **Set up monitoring**

The system is production-ready and should work immediately after proper configuration!
