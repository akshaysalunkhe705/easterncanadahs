# Eastern Canada School Website

A comprehensive Laravel-based school website with public-facing pages and a full admin panel for content management.

## Project Overview

This project implements a school website based on the Business Requirements Document (BRD) with the following features:

### Public Features
- **Home Page**: Slider/hero section, school overview, highlights, quick links, FAQ, and contact form
- **About Us**: School information, vision, and mission (can be expanded with admin content)
- **Programs**: Dynamic program listing with detailed descriptions
  - Middle School
  - High School
  - Mature Adult Student
  - Out-of-Province Student
  - International Student
- **Courses**: Dynamic course listing by program with details
  - Course name, description, duration, course type
  - Prerequisites and cover images
  - Course-specific inquiry form
- **Contact Form**: General contact inquiries with email notifications

### Admin Features
- **Authentication**: Admin login with role-based access control
- **Dashboard**: Overview of statistics and recent inquiries
- **Program Management**: Create, read, update, delete programs
- **Course Management**: Create, read, update, delete courses with program associations
- **Inquiry Management**: 
  - View contact form submissions
  - View course inquiry submissions
  - Delete inquiries

## Tech Stack

- **Framework**: Laravel 12
- **Frontend**: Blade Templates + Tailwind CSS
- **Database**: SQLite (default) or MySQL/PostgreSQL
- **Authentication**: Laravel's built-in authentication
- **Mail**: Configurable (uses .env settings)

## Installation & Setup

### Prerequisites
- PHP 8.2+
- Composer
- Node.js & npm (for frontend build tools)
- Git

### Step 1: Clone/Setup Repository
```bash
cd d:\laragon\www\easterncanada.edu
```

### Step 2: Install Dependencies
```bash
composer install
npm install
```

### Step 3: Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` file to configure:
- Database connection
- Mail driver (SMTP recommended)
- App name and URL
- Admin email address

Example `.env` entries:
```
APP_NAME="Eastern Canada School"
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
# OR for MySQL:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=eastern_canada
# DB_USERNAME=root
# DB_PASSWORD=

MAIL_MAILER=log
MAIL_FROM_ADDRESS="admin@example.com"
MAIL_FROM_NAME="${APP_NAME}"

# For production SMTP
# MAIL_MAILER=smtp
# MAIL_HOST=smtp.mailtrap.io
# MAIL_PORT=2525
# MAIL_USERNAME=your_username
# MAIL_PASSWORD=your_password
```

### Step 4: Database Migration & Seeding
```bash
php artisan migrate
php artisan db:seed
```

This will:
- Create all database tables
- Seed default admin user (admin@example.com / password)
- Create sample programs and courses

### Step 5: Build Frontend Assets
```bash
npm run build
# Or for development with watch:
npm run dev
```

### Step 6: Start the Application
```bash
php artisan serve
```

Visit `http://localhost:8000`

## Login Credentials

After seeding, use these credentials to access the admin panel:

**Admin Login:**
- Email: `admin@example.com`
- Password: `password`
- URL: `http://localhost:8000/admin/login`

## Directory Structure

```
.
├── app/
│   ├── Http/
│   │   ├── Controllers/          # All application controllers
│   │   │   └── Admin/            # Admin panel controllers
│   │   └── Middleware/           # Custom middleware (AdminOnly)
│   ├── Mail/                     # Mailable classes for emails
│   └── Models/                   # Eloquent models
├── database/
│   ├── migrations/               # Database migrations
│   └── seeders/                  # Database seeders
├── resources/
│   ├── views/
│   │   ├── admin/                # Admin panel views
│   │   ├── layouts/              # Layout templates
│   │   ├── programs/             # Program pages
│   │   ├── courses/              # Course pages
│   │   └── emails/               # Email templates
│   ├── css/
│   └── js/
├── routes/
│   └── web.php                   # All web routes
├── storage/                      # File uploads, logs
└── public/                       # Public assets
```

## Routes Overview

### Public Routes
```
GET  /                            Home page
GET  /programs                    Programs listing
GET  /programs/{program}          Program detail
GET  /courses/{course}            Course detail
POST /contact                     Submit contact form
POST /courses/{course}/inquiries  Submit course inquiry
```

### Admin Routes (Protected by AdminOnly middleware)
```
GET    /admin/login               Admin login page
POST   /admin/login               Submit login
POST   /admin/logout              Logout

GET    /admin/dashboard           Admin dashboard
GET    /admin/programs            Programs list
GET    /admin/programs/create     Create program form
POST   /admin/programs            Store program
GET    /admin/programs/{id}/edit  Edit program form
PUT    /admin/programs/{id}       Update program
DELETE /admin/programs/{id}       Delete program

GET    /admin/courses             Courses list
GET    /admin/courses/create      Create course form
POST   /admin/courses             Store course
GET    /admin/courses/{id}/edit   Edit course form
PUT    /admin/courses/{id}        Update course
DELETE /admin/courses/{id}        Delete course

GET    /admin/inquiries/contact   Contact inquiries list
GET    /admin/inquiries/contact/{id}  View inquiry
DELETE /admin/inquiries/contact/{id}  Delete inquiry

GET    /admin/inquiries/course    Course inquiries list
GET    /admin/inquiries/course/{id}   View inquiry
DELETE /admin/inquiries/course/{id}   Delete inquiry
```

## Database Schema

### Programs Table
- id, name, slug, summary, description, hero_image, thumbnail, display_order, is_active, timestamps

### Courses Table
- id, program_id, name, slug, course_code, duration, course_type, description, prerequisite, cover_image, thumbnail, display_order, is_active, timestamps

### Contact Inquiries Table
- id, name, email, phone, subject, message, timestamps

### Course Inquiries Table
- id, course_id, name, email, phone, message, timestamps

### Users Table
- id, name, email, password, is_admin, email_verified_at, remember_token, timestamps

## Features Implemented

### ✅ Public Website
- [x] Responsive home page with hero section
- [x] Programs listing and detail pages
- [x] Courses listing with search/filtering by program
- [x] Course detail page with inquiry form
- [x] Contact form with validation
- [x] FAQ section
- [x] Mobile-responsive design with Tailwind CSS
- [x] SEO-friendly URLs using slugs

### ✅ Admin Panel
- [x] Secure authentication
- [x] Admin-only middleware protection
- [x] Dashboard with statistics
- [x] CRUD operations for Programs
- [x] CRUD operations for Courses
- [x] View and manage contact inquiries
- [x] View and manage course inquiries
- [x] Responsive admin UI

### ✅ Email Notifications
- [x] Contact form submission emails
- [x] Course inquiry submission emails
- [x] Professional HTML email templates

### ✅ Data Management
- [x] Database migrations with relationships
- [x] Eloquent models with scopes and relationships
- [x] Database seeding with sample data
- [x] Soft deletes ready (can be implemented)

## Configuration Options

### School Information
Edit `.env` or create a `config/school.php` file:
```php
'school' => [
    'email' => env('SCHOOL_EMAIL', 'info@school.com'),
    'phone' => env('SCHOOL_PHONE', '(555) 123-4567'),
    'address' => env('SCHOOL_ADDRESS', '123 Education Lane'),
    'city' => env('SCHOOL_CITY', 'Canada'),
]
```

### Email Configuration
Configure in `.env` for different environments:
- Development: Use `log` driver to see emails in logs
- Production: Use SMTP with proper credentials

## Development Tips

### Running Tests
```bash
php artisan test
```

### Database Management
```bash
# Reset database
php artisan migrate:refresh --seed

# Create new migration
php artisan make:migration create_table_name

# Create new model with migration
php artisan make:model ModelName -m

# Tinker (interactive shell)
php artisan tinker
```

### Creating New Migrations After Setup
```bash
php artisan make:migration migration_name
php artisan migrate
```

## Troubleshooting

### Database Connection Issues
- Ensure SQLite file exists: `touch database/database.sqlite`
- Check DB_DATABASE in .env points to correct path
- For MySQL: verify credentials and database exists

### Admin Login Issues
- Run seeding again: `php artisan db:seed`
- Reset password: `php artisan tinker` then `User::find(1)->update(['password' => Hash::make('newpassword')])`

### Email Not Sending
- Check MAIL_DRIVER in .env
- For development, use `MAIL_MAILER=log` to see emails in logs
- For production, configure SMTP properly

### Assets Not Loading
- Run: `npm run build`
- Clear cache: `php artisan cache:clear`

## Production Deployment

### Pre-deployment Checklist
1. Set `APP_DEBUG=false` in `.env`
2. Set `APP_ENV=production`
3. Run `php artisan config:cache`
4. Run `php artisan route:cache`
5. Configure proper SMTP for emails
6. Set up HTTPS/SSL
7. Configure backups for database and uploads
8. Set proper file permissions on `storage/` and `bootstrap/cache/`

### Deployment Steps
```bash
git clone <repo> /var/www/school
cd /var/www/school
composer install --no-dev
cp .env.production .env
php artisan key:generate
php artisan migrate --force
npm run build
php artisan optimize
```

## Support & Maintenance

### Regular Tasks
- Monitor logs in `storage/logs/`
- Review contact/course inquiries regularly
- Update programs and courses as needed
- Check email delivery logs

### Backup Strategy
- Regular database backups
- Backup uploaded files in `storage/app/public/`
- Use Laravel backup packages for automation

## License

This project is provided as-is for educational purposes.

## Future Enhancements

- [ ] Student registration system
- [ ] Course enrollment management
- [ ] Student portal with grades
- [ ] News/blog section
- [ ] Event calendar
- [ ] Document downloads
- [ ] Multi-language support
- [ ] Advanced search/filtering
- [ ] Student reviews/testimonials
- [ ] Online payment integration

---

**Created**: December 23, 2025
**Version**: 1.0.0
