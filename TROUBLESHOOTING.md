# Installation Troubleshooting Guide

## If Installation Gets Stuck on Last Step

### Quick Checks:

1. **Check Browser Console (F12)**
   - Open Developer Tools
   - Go to Console tab
   - Look for JavaScript errors
   - Go to Network tab and check if request is pending or failed

2. **Check Laravel Logs**
   ```bash
   tail -f storage/logs/laravel.log
   ```
   Look for errors during installation

3. **Check Database**
   - Make sure MySQL is running
   - Verify database exists: `SHOW DATABASES;`
   - Check user permissions

4. **Check PHP Settings**
   ```bash
   php -i | grep max_execution_time
   php -i | grep memory_limit
   ```
   Should be at least 300 seconds and 256M

### Common Issues:

#### Issue 1: Request Timeout
**Symptoms:** Request hangs, no response
**Solution:**
- Check PHP `max_execution_time` setting
- Check web server timeout (Apache/Nginx)
- Check if migrations are taking too long

#### Issue 2: Database Connection Fails
**Symptoms:** Error about database connection
**Solution:**
- Verify MySQL is running
- Check credentials in installation form
- Ensure database exists or can be created
- Check user has CREATE DATABASE permission

#### Issue 3: Migration Fails
**Symptoms:** Error about migrations
**Solution:**
- Check Laravel logs for specific migration error
- Verify all migration files are valid
- Try running manually: `php artisan migrate --force`

#### Issue 4: User Creation Fails
**Symptoms:** Error creating admin user
**Solution:**
- Check if users table exists after migration
- Verify email format
- Check password requirements (min 8 chars)

### Manual Installation Steps:

If automatic installation fails, you can install manually:

1. **Update .env file:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_DATABASE=bulk_sms
   DB_USERNAME=root
   DB_PASSWORD=
   ```

2. **Run migrations:**
   ```bash
   php artisan migrate --force
   ```

3. **Create admin user:**
   ```bash
   php artisan tinker
   ```
   Then:
   ```php
   $user = App\Models\User::create([
       'name' => 'Admin',
       'email' => 'admin@example.com',
       'password' => Hash::make('password123'),
   ]);
   ```

4. **Create installation lock:**
   ```bash
   echo "installed" > storage/app/installed
   ```

### Debug Mode:

Enable debug mode in `.env`:
```env
APP_DEBUG=true
```

This will show detailed error messages.

### Check Installation Status:

```bash
# Check if installed
cat storage/app/installed

# Remove installation lock to reinstall
rm storage/app/installed
```

---

*Last Updated: December 9, 2024*

