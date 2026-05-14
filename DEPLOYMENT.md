# Zeus Gym Staff Management System - Deployment Guide

## 🚀 Free Hosting Options

### 1. **000webhost** (Recommended)
- **Free Plan**: 300MB Storage, 1GB Bandwidth
- **PHP**: 7.4+ Supported
- **MySQL**: Free Database
- **SSL**: Free SSL Certificate
- **Link**: https://www.000webhost.com/

### 2. **InfinityFree**
- **Free Plan**: 5GB Storage, Unlimited Bandwidth
- **PHP**: 7.4+ Supported
- **MySQL**: Free Database
- **SSL**: Free SSL Certificate
- **Link**: https://infinityfree.net/

### 3. **FreeHostingNoAds**
- **Free Plan**: 20GB Storage, Unlimited Bandwidth
- **PHP**: 7.4+ Supported
- **MySQL**: Free Database
- **SSL**: Free SSL Certificate
- **Link**: https://www.freehostingnoads.com/

### 4. **Byet.host**
- **Free Plan**: 5GB Storage, 100GB Bandwidth
- **PHP**: 7.4+ Supported
- **MySQL**: Free Database
- **SSL**: Free SSL Certificate
- **Link**: https://byet.host/

## 📋 Deployment Steps

### Step 1: Prepare Files
```bash
# Create production zip file
zip -r zeus-gym-production.zip zeus-gym/ -x "*.git" -x "node_modules" -x "vendor" -x ".env" -x "storage/app/*"

# Upload to hosting
# Extract files on hosting server
# Set permissions to 755 for directories, 644 for files
```

### Step 2: Database Setup
```sql
-- Create database on hosting panel
-- Import the database structure
-- Update .env with database credentials
```

### Step 3: Environment Configuration
Create `.env` file for production:
```env
APP_NAME="Zeus Gym"
APP_ENV=production
APP_KEY=base64:YOUR_GENERATED_KEY
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### Step 4: Install Dependencies
```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan config:cache
php artisan route:cache
```

### Step 5: Run Migrations
```bash
php artisan migrate --force
php artisan db:seed
```

## 🔗 Domain Setup

### After Deployment:
1. **Update APP_URL** in `.env` to your domain
2. **Configure SSL** through hosting panel
3. **Set up cron jobs** for automated tasks:
   ```bash
   # Add to crontab every minute
   * * * * * * cd /path/to/zeus-gym && php artisan schedule:run >> /dev/null 2>&1
   ```

## 🌐 Access Links

Once deployed, you can access the system at:

- **Main Site**: `https://your-domain.com`
- **Admin Panel**: `https://your-domain.com/admin/control-panel`
- **Staff Management**: `https://your-domain.com/admin/staff`
- **Attendance Dashboard**: `https://your-domain.com/admin/staff/attendance-dashboard`

## 🔐 Default Admin Access

**Super Admin Account:**
- Email: `superadmin@zeusgym.com`
- Password: (Set during first login)

**Admin Account:**
- Email: `admin@zeusgym.com` 
- Password: (Set during first login)

## 📱 Mobile Access

The system is fully responsive and will work on:
- ✅ Desktop computers
- ✅ Tablets
- ✅ Mobile phones
- ✅ All modern browsers

## 🔧 API Access

For fingerprint/face ID devices:
```
POST https://your-domain.com/api/staff/attendance
Content-Type: application/json
X-CSRF-TOKEN: [Get from page]

Body:
{
    "identifier": "card_id_or_fingerprint_or_face_id",
    "type": "check_in" // or "check_out"
}
```

## 🛠️ Troubleshooting

### Common Issues:
1. **500 Internal Server Error**: Check `.env` file permissions
2. **Database Connection**: Verify database credentials
3. **404 Not Found**: Check web server configuration
4. **Permission Denied**: Set correct file permissions

### Log Files:
- Laravel Logs: `storage/logs/laravel.log`
- Web Server Logs: Check hosting control panel
- PHP Errors: Check hosting error logs

## 📞 Support

For deployment issues:
1. Check hosting provider documentation
2. Verify PHP version (7.4+ required)
3. Ensure MySQL extension is enabled
4. Check file permissions

## 🔄 Updates

To update the system after deployment:
```bash
git pull origin main
composer install --no-dev
php artisan config:cache
php artisan route:cache
php artisan migrate
```

---

## 🎯 Quick Start Guide

1. **Choose Hosting Provider** from the list above
2. **Upload Files** using FTP or File Manager
3. **Create Database** and import structure
4. **Configure .env** with your domain and database
5. **Access Admin Panel** and create staff accounts
6. **Test All Features** before going live

The system is production-ready and will work immediately after proper deployment!
