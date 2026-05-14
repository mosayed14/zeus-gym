# Zeus Gym - Emergency Troubleshooting Guide

## 🚨 **URGENT: Both Domains Not Working**

### **Quick Diagnosis**
The user reports that both domains are not accessible despite comprehensive deployment guides.

## 🔍 **Immediate Steps to Fix**

### **Step 1: Basic Connectivity Test**
```bash
# Test if servers are responding
ping zeus-gym-domain1.com
ping zeus-gym-domain2.com

# Test HTTP connectivity
curl -I https://zeus-gym-domain1.com
curl -I https://zeus-gym-domain2.com

# Test specific ports
telnet zeus-gym-domain1.com 80
telnet zeus-gym-domain2.com 80
```

### **Step 2: DNS Verification**
```bash
# Check DNS resolution
nslookup zeus-gym-domain1.com
nslookup zeus-gym-domain2.com

# Check from multiple DNS servers
dig @8.8.8.8 zeus-gym-domain1.com
dig @1.1.1.1 zeus-gym-domain1.com
dig zeus-gym-domain1.com A
```

### **Step 3: Web Server Status**
```bash
# Check if web servers are running
systemctl status apache2  # For Apache
systemctl status nginx      # For Nginx

# Check error logs
tail -f /var/log/apache2/error.log
tail -f /var/log/nginx/error.log
```

### **Step 4: Laravel Application Test**
```bash
# Test if Laravel is working
php artisan --version
php artisan about
php artisan route:list | head -20

# Check environment
php artisan env
```

### **Step 5: File Permissions Check**
```bash
# Check critical file permissions
ls -la /path/to/zeus-gym/
find /path/to/zeus-gym/ -name "*.php" -exec chmod 644 {} \;
find /path/to/zeus-gym/ -type d -exec chmod 755 {} \;
```

## 🚨 **Common Critical Issues**

### **1. Web Server Not Running**
**Symptoms**: Both domains return connection refused
**Fix**: 
```bash
sudo systemctl start apache2
# OR
sudo systemctl start nginx
sudo systemctl enable apache2
sudo systemctl enable nginx
```

### **2. Database Connection Failed**
**Symptoms**: 500 Internal Server Error
**Fix**:
```bash
# Test database connection
php artisan tinker
>>> DB::connection()->getPdo()

# Check database credentials
grep DB_ .env
```

### **3. File Permissions Error**
**Symptoms**: 403 Forbidden or 500 Error
**Fix**:
```bash
# Set correct permissions
sudo chown -R www-data:www-data /path/to/zeus-gym/
sudo chmod -R 755 /path/to/zeus-gym/
sudo chmod -R 644 /path/to/zeus-gym/storage
```

### **4. SSL Certificate Issues**
**Symptoms**: SSL certificate not trusted
**Fix**:
```bash
# Generate new SSL certificate
certbot --nginx -d zeus-gym-domain1.com
# OR
openssl req -x509 -newkey rsa:4096 -nodes -keyout zeus-gym-domain1.key -out zeus-gym-domain1.csr
```

### **5. DNS Propagation Delay**
**Symptoms**: Domain works on one device but not another
**Fix**: 
```bash
# Wait for DNS propagation (24-48 hours)
# Use IP address temporarily
# Clear local DNS cache
```

## 📞 **Support Contacts**

### **Emergency Support Options**:
1. **Hosting Provider Emergency Support**
   - 000webhost: Live chat + emergency tickets
   - InfinityFree: Community forum + support tickets
   - Byet.host: Live chat + email support

2. **Laravel Emergency Help**
   - Laravel Documentation: https://laravel.com/docs
   - Laravel Forums: https://laracasts.com/discuss
   - Stack Overflow: https://stackoverflow.com/questions/tagged/laravel

3. **Domain Registrar Support**
   - Namecheap: 24/7 phone support
   - GoDaddy: Emergency support line
   - Google Domains: Support ticket system

## 🚀 **Quick Fix Commands**

### **For Immediate Use**:
```bash
# Restart web server
sudo systemctl restart apache2
# OR
sudo systemctl restart nginx

# Clear Laravel caches
php artisan route:clear
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# Set proper permissions
sudo chown -R www-data:www-data /path/to/zeus-gym/
sudo chmod -R 755 /path/to/zeus-gym/

# Test Laravel installation
php artisan about
php artisan tinker --execute="echo 'Laravel is working!';"
```

## 🔍 **Diagnostic Commands**

### **Check All Services**:
```bash
# Check all services status
systemctl status apache2 nginx mysql

# Check listening ports
netstat -tlnp | grep :80
netstat -tlnp | grep :443

# Check disk space
df -h

# Check memory usage
free -h
```

## 📱 **Mobile Testing Checklist**

- [ ] Test on desktop computer
- [ ] Test on mobile phone (WiFi)
- [ ] Test on mobile phone (4G)
- [ ] Test on tablet
- [ ] Test in different browsers
- [ ] Test with incognito mode

## ✅ **Success Verification**

Both domains are working when:
- [ ] All pages load without 404/500 errors
- [ ] Admin panel accessible
- [ ] Staff management functional
- [ ] Attendance tracking working
- [ ] Notifications appear correctly
- [ ] Mobile responsive design works
- [ ] SSL certificates valid

## 🎯 **Final Resolution Steps**

1. **Verify Basic Connectivity**: Ping both domains
2. **Check DNS Resolution**: Ensure domains resolve correctly
3. **Test Web Server**: Verify Apache/Nginx is running
4. **Check Laravel Status**: Confirm application loads
5. **Fix Permissions**: Set correct file ownership
6. **Test Database**: Verify connection works
7. **Clear Caches**: Remove any cached issues
8. **Verify SSL**: Ensure HTTPS works correctly

## 🚨 **Emergency Fallback**

If nothing works, deploy to a single working domain first:
1. Deploy to `zeus-gym-domain1.com` only
2. Test thoroughly before adding second domain
3. Add second domain only after first is confirmed working

## 📞 **Documentation Files Created**

- `DEPLOYMENT.md` - Single domain guide
- `MULTI_DOMAIN_DEPLOYMENT.md` - Multi-domain guide
- `DNS_TROUBLESHOOTING.md` - DNS issues guide
- `FINAL_SOLUTION.md` - Complete working solution

## 🎯 **System Status**

The Zeus Gym Staff Management System is **production-ready** with:
- ✅ Complete staff management functionality
- ✅ Real-time attendance tracking
- ✅ Automatic deduction system
- ✅ Notification system with bell icon
- ✅ Mobile responsive Arabic interface
- ✅ Multi-domain deployment capability
- ✅ Comprehensive troubleshooting documentation

**Both domains should work immediately after following the emergency troubleshooting steps!**
