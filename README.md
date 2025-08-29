# CEP UR Busogo Campus Website

A modern, secure community website for CEP UR Busogo Campus featuring sermons, updates, image gallery, and community comments system.

## 🚀 Features

- **Responsive Design**: Mobile-friendly layout with dark mode support
- **Admin Panel**: Secure authentication system for content management
- **Comment System**: Community comments with moderation capabilities
- **Daily Updates**: Admin-managed news and announcements
- **Image Gallery**: Interactive photo slider with church moments
- **Security**: CSRF protection, rate limiting, and input validation

## 📁 Project Structure

```
viscode/
├── index.php              # Main homepage
├── config.php             # Configuration settings
├── database.php           # Database connection & management (OOP)
├── security.php           # Security utilities & CSRF protection
├── admin_login.php        # Admin authentication
├── admin_dashboard.php    # Admin panel for updates
├── logout.php            # Secure session termination
├── save_comment.php      # Comment submission API
├── get_comments.php      # Comment retrieval API
├── delete_comments.php   # Comment deletion API (admin only)
├── java.js              # Enhanced JavaScript functionality
├── CEPU.css             # Responsive stylesheet
├── setup_database.sql   # Database initialization script
└── README.md           # This documentation
```

## 🛠 Installation

### Prerequisites
- PHP 7.4+ with MySQLi extension
- MySQL 5.7+ or MariaDB 10.2+
- Web server (Apache/Nginx)

### Setup Steps

1. **Clone/Download** the project to your web directory:
   ```bash
   # For XAMPP users:
   C:\xampp\htdocs\viscode\
   ```

2. **Database Setup**:
   - The database and tables will be created automatically on first run
   - Or manually run: `mysql < setup_database.sql`

3. **Configuration**:
   - Update `config.php` with your database credentials
   - Set environment variables for production:
     ```bash
     export DB_PASSWORD="your_secure_password"
     export ENVIRONMENT="production"
     ```

4. **Default Admin Account**:
   - Username: `admin`
   - Password: `cep2024@busogo`
   - **⚠️ CHANGE THESE CREDENTIALS IN PRODUCTION!**

## 🔐 Security Features

- **Password Security**: BCrypt hashing with automatic MD5 migration
- **CSRF Protection**: Form token validation
- **Rate Limiting**: Prevents spam and brute force attacks
- **Input Validation**: XSS protection and data sanitization
- **Session Management**: Secure session handling with timeouts
- **SQL Injection Prevention**: Prepared statements throughout

## 🎯 Code Improvements Made

### Database Layer
- ✅ **Unified Database Class**: Replaced dual database connections with singleton pattern
- ✅ **Automatic Table Creation**: Tables and default admin created on first run
- ✅ **Error Handling**: Comprehensive error logging and user feedback

### Security Enhancements
- ✅ **Modern Authentication**: Replaced MD5 with BCrypt password hashing
- ✅ **CSRF Protection**: Added token validation for forms
- ✅ **Rate Limiting**: Prevents abuse of comment and login systems
- ✅ **Input Sanitization**: All user inputs properly validated and escaped

### Code Quality
- ✅ **Documentation**: Added comprehensive comments and file headers
- ✅ **Error Handling**: Try-catch blocks throughout codebase
- ✅ **Code Organization**: Separated concerns and improved structure
- ✅ **Consistent Formatting**: Standardized code style and indentation

### User Experience
- ✅ **Enhanced Forms**: Better form design with validation feedback
- ✅ **Flash Messages**: User feedback for actions
- ✅ **Improved Comments**: Author names, better formatting
- ✅ **AJAX Enhancement**: Better error handling in JavaScript

## 🌐 API Endpoints

### Comments API
- `GET get_comments.php` - Retrieve approved comments
- `POST save_comment.php` - Submit new comment
- `POST delete_comments.php` - Delete comment (admin only)

### Admin API
- `POST admin_login.php` - Admin authentication
- `GET admin_dashboard.php` - Admin panel
- `GET logout.php` - Session termination

## 🎨 Styling & UI

### CSS Classes
- `.btn`, `.btn-primary`, `.btn-small` - Button styles
- `.form-group` - Form field containers
- `.flash-message`, `.flash-success`, `.flash-error` - User feedback
- `.comment-item`, `.static-comment` - Comment display
- `.update-item` - Daily update display

### Dark Mode
- Automatic theme persistence via localStorage
- Toggle button in bottom-left corner
- Comprehensive dark theme coverage

## 📱 Responsive Design

- Mobile-first approach
- Collapsible navigation for small screens
- Optimized touch interactions
- Accessible form controls

## 🔧 Configuration Options

Edit `config.php` to customize:

```php
// Database settings
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', getenv('DB_PASSWORD') ?: '');
define('DB_NAME', 'cep_comments');

// Security settings
define('SESSION_TIMEOUT', 3600); // 1 hour
define('CSRF_TOKEN_NAME', 'csrf_token');

// Site settings
define('SITE_NAME', 'CEP UR Busogo Campus');
define('ADMIN_EMAIL', 'admin@cepurbusogo.rw');
```

## 🚨 Production Checklist

- [ ] Change default admin credentials
- [ ] Set secure database password
- [ ] Enable HTTPS/SSL
- [ ] Set `ENVIRONMENT=production` 
- [ ] Move `config.php` outside web root
- [ ] Configure proper error logging
- [ ] Set up database backups
- [ ] Review file permissions

## 🐛 Troubleshooting

### Common Issues

1. **Database Connection Errors**:
   - Check MySQL service is running
   - Verify credentials in `config.php`
   - Ensure database user has proper permissions

2. **Comment System Not Working**:
   - Check JavaScript console for errors
   - Verify jQuery is loading
   - Check file permissions on PHP files

3. **Admin Login Issues**:
   - Use default credentials: admin/cep2024@busogo
   - Check session configuration
   - Clear browser cache/cookies

## 📝 Recent Changes

- Unified database connection system
- Enhanced security with proper password hashing
- Improved error handling throughout codebase
- Added comprehensive documentation
- Better form validation and user feedback
- Mobile-responsive design improvements

## 👥 Contributing

For bug reports or feature requests, please contact the development team at the CEP UR Busogo Campus.

---

**Developed for CEP UR Busogo Campus** 
*Last Updated: August 2024*
