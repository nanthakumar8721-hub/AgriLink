# Email Setup Instructions for Password Reset

## Database Setup
1. Run the SQL migration file `migrate_password_reset.sql` in your MySQL database:
   ```sql
   ALTER TABLE users
   ADD COLUMN reset_token VARCHAR(255) NULL AFTER phone,
   ADD COLUMN reset_expires DATETIME NULL AFTER reset_token;

   CREATE INDEX idx_reset_token ON users(reset_token);
   CREATE INDEX idx_reset_expires ON users(reset_expires);
   ```

## Email Configuration
Update the email settings in `config/config.php`:

### For Gmail:
```php
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587); // Use 465 for SSL
define('SMTP_USERNAME', 'your-gmail@gmail.com');
define('SMTP_PASSWORD', 'your-app-password'); // Generate App Password
define('FROM_EMAIL', 'your-gmail@gmail.com');
define('FROM_NAME', 'AgriLink');
```

### Gmail App Password Setup:
1. Go to your Google Account settings
2. Enable 2-Factor Authentication
3. Go to Security > App passwords
4. Generate a new app password for "AgriLink"
5. Use this app password in the SMTP_PASSWORD setting

### For Other Email Providers:
- **Outlook/Hotmail**: `smtp-mail.outlook.com`, port 587
- **Yahoo**: `smtp.mail.yahoo.com`, port 587
- **Custom SMTP**: Update HOST, PORT, USERNAME, PASSWORD accordingly

## Testing
1. Start your XAMPP Apache and MySQL servers
2. Access your application at `http://localhost/agri`
3. Go to login page and click "Forgot Password?"
4. Enter a valid email address from your database
5. Check your email for the reset link
6. Click the link to reset your password

## Troubleshooting
- **Emails not sending**: Check your SMTP settings and credentials
- **"Mail not sent" error**: Verify PHP mail configuration in php.ini
- **Token expired**: Reset links expire after 1 hour
- **Invalid token**: Make sure the URL is complete when clicking the email link

## Security Notes
- Reset tokens expire after 1 hour
- Tokens are securely generated using `random_bytes()`
- Passwords are hashed using `password_hash()`
- CSRF protection is enabled on all forms