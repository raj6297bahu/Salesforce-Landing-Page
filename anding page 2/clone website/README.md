# SGPA & Associates - Professional Services Website

A modern, responsive website for professional services firm built with PHP, MySQL, and vanilla CSS.

## 🚀 Quick Start

### Option 1: Using the Startup Script (Recommended)
```bash
./start-server.sh
```

### Option 2: Manual Start
```bash
# Start MySQL (if not running)
brew services start mysql

# Start PHP Development Server
php -S 127.0.0.1:8000 -t public
```

## 🌐 Access the Website

Once the server is running, open your browser and visit:

- **Homepage**: http://127.0.0.1:8000
- **About**: http://127.0.0.1:8000/about
- **Services**: http://127.0.0.1:8000/services
- **Gallery**: http://127.0.0.1:8000/gallery
- **Contact**: http://127.0.0.1:8000/contact
- **Career**: http://127.0.0.1:8000/career

## 🔐 Admin Panel

- **URL**: http://127.0.0.1:8000/admin/login
- **Email**: admin@example.com
- **Password**: admin123

**⚠️ Important**: Change the admin password in production!

## 📋 Features

- ✅ Modern, responsive design
- ✅ Smooth animations and transitions
- ✅ Professional UI/UX
- ✅ Contact form functionality
- ✅ Career application form
- ✅ Service management
- ✅ Admin dashboard
- ✅ Database-driven content

## 🛠️ Requirements

- PHP 8.0 or higher
- MySQL 5.7 or higher
- Apache/Nginx (for production) or PHP built-in server (for development)

## 📁 Project Structure

```
├── app/
│   ├── config/          # Configuration files
│   ├── controllers/     # MVC Controllers
│   ├── core/           # Core framework classes
│   ├── models/         # Database models
│   └── views/          # View templates
├── database/           # Database schema
├── public/             # Public assets and entry point
│   └── assets/        # CSS, JS, images
├── storage/            # File uploads
└── start-server.sh     # Server startup script
```

## 🗄️ Database Setup

The database is automatically created when you run the server. If you need to reset it:

```bash
mysql -u root -e "DROP DATABASE IF EXISTS sgpa_clone;"
mysql -u root -e "CREATE DATABASE sgpa_clone CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root sgpa_clone < database/schema.sql
```

## 🎨 Customization

### Update Contact Information
Edit `app/config/config.php` or use the admin panel at `/admin/settings`

### Add Services
1. Login to admin panel
2. Navigate to Services
3. Add new services

### Change Colors/Design
Edit `public/assets/styles.css` - CSS variables are defined at the top for easy customization.

## 🚀 Production Deployment

For production deployment:

1. **Use a proper web server** (Apache/Nginx)
2. **Update database credentials** in `app/config/config.php`
3. **Set proper file permissions**:
   ```bash
   chmod -R 755 public/
   chmod -R 775 storage/
   ```
4. **Change admin password**
5. **Enable HTTPS**
6. **Configure environment variables** for sensitive data

## 📝 Notes

- The PHP built-in server is for development only
- For production, use Apache or Nginx with PHP-FPM
- Ensure MySQL is running before starting the server
- All file uploads are stored in `storage/uploads/`

## 🆘 Troubleshooting

**Port 8000 already in use?**
```bash
lsof -ti:8000 | xargs kill -9
```

**Database connection error?**
- Ensure MySQL is running: `brew services start mysql`
- Check credentials in `app/config/config.php`

**Permission errors?**
```bash
chmod -R 775 storage/uploads
```

## 📞 Support

For issues or questions, please contact the development team.

---

**Built with ❤️ for SGPA & Associates**

