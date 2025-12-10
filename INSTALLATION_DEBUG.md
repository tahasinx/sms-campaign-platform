# Installation Debugging Guide

## What Was Fixed

### 1. **Enhanced Logging**
- Added detailed logging at each step
- Logs saved to `storage/logs/laravel.log`
- Each step logs: "Step X: Description..."

### 2. **Better Error Handling**
- Improved error messages with file/line numbers
- Better error display in UI
- Console logging for debugging

### 3. **Progress Updates**
- Visual progress indicators
- Step-by-step progress messages
- Timeout handling (5 minutes)

### 4. **Database Handling**
- Auto-creates database if it doesn't exist
- Better connection handling
- Proper configuration updates

## How to Debug Installation Issues

### Step 1: Check Browser Console
1. Open Developer Tools (F12)
2. Go to **Console** tab
3. Look for:
   - "Starting installation..."
   - "Response received: 200 OK"
   - Any red error messages

### Step 2: Check Network Tab
1. In Developer Tools, go to **Network** tab
2. Look for POST request to `/install`
3. Check:
   - Status code (200 = success, 400/500 = error)
   - Response preview
   - Request payload

### Step 3: Check Laravel Logs
```bash
cd D:\laragon\www\bulk-sms-platform
tail -f storage/logs/laravel.log
```

Look for:
- "Installation started"
- "Step X: ..."
- Any ERROR messages

### Step 4: Test Database Connection Manually
```bash
php artisan tinker
```
Then:
```php
DB::connection('mysql')->getPdo();
```

### Step 5: Test Migrations Manually
```bash
php artisan migrate --force
```

## Common Issues & Solutions

### Issue: "Request timed out"
**Solution:**
- Check if migrations are running
- Check Laravel logs for errors
- Try manual installation (see below)

### Issue: "Database connection failed"
**Solution:**
- Verify MySQL is running
- Check credentials
- Ensure database exists
- Check user permissions

### Issue: "Migration failed"
**Solution:**
- Check specific error in logs
- Verify all migration files are valid
- Try running migrations manually

## Manual Installation (If Automatic Fails)

1. **Update .env manually:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=bulk_sms
   DB_USERNAME=root
   DB_PASSWORD=
   ```

2. **Create database:**
   ```sql
   CREATE DATABASE bulk_sms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. **Run migrations:**
   ```bash
   php artisan migrate --force
   ```

4. **Create admin user:**
   ```bash
   php artisan tinker
   ```
   ```php
   use App\Models\User;
   use Illuminate\Support\Facades\Hash;
   
   User::create([
       'name' => 'Admin',
       'email' => 'admin@example.com',
       'password' => Hash::make('password123'),
   ]);
   ```

5. **Create installation lock:**
   ```bash
   echo "installed" > storage/app/installed
   ```

6. **Login:**
   - Visit `/login`
   - Use admin credentials

## Testing Installation Endpoint

You can test if the endpoint is working:

```bash
curl -X POST http://localhost:8000/install \
  -H "Content-Type: application/json" \
  -H "X-CSRF-TOKEN: YOUR_TOKEN" \
  -d '{
    "db_host": "127.0.0.1",
    "db_database": "bulk_sms",
    "db_username": "root",
    "db_password": "",
    "admin_name": "Admin",
    "admin_email": "admin@test.com",
    "admin_password": "password123",
    "admin_password_confirmation": "password123",
    "app_name": "Bulk SMS",
    "app_url": "http://localhost:8000"
  }'
```

## Next Steps

If installation still fails:
1. Check all logs (browser console + Laravel logs)
2. Verify database is accessible
3. Check PHP error logs
4. Try manual installation
5. Report specific error message

---

*Last Updated: December 9, 2024*

