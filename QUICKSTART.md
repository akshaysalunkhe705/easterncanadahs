# Quick Start Guide

## Get Started in 5 Minutes

### 1. Install Dependencies
```bash
composer install && npm install
```

### 2. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Setup
```bash
php artisan migrate
php artisan db:seed
```

### 4. Build Frontend
```bash
npm run build
```

### 5. Start Server
```bash
php artisan serve
```

## Access the Application

- **Website**: http://localhost:8000
- **Admin Panel**: http://localhost:8000/admin/login
- **Admin Email**: `admin@example.com`
- **Admin Password**: `password`

## What's Included

✅ Complete school website with:
- Home page with hero section
- 4 sample programs (Middle School, High School, Adult, International)
- 6 sample courses
- Contact forms with email notifications
- Admin dashboard with full CRUD

## Next Steps

1. **Customize Content**: Log in to admin panel and update programs/courses
2. **Configure Email**: Edit `.env` with your email settings
3. **Update Website Info**: Edit footer and contact sections
4. **Add Course Images**: Upload course thumbnails and covers
5. **Deploy**: Follow SETUP.md for production deployment

## Key Files to Customize

- `.env` - Application configuration
- `resources/views/layouts/app.blade.php` - Main layout
- `resources/views/home.blade.php` - Home page content
- `database/seeders/DatabaseSeeder.php` - Initial data

## Need Help?

See [SETUP.md](SETUP.md) for detailed setup instructions and troubleshooting.

---

Happy building! 🚀
