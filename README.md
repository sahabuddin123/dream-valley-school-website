# Green Future - School Management System

A comprehensive Laravel 10-based school management system with role-based access control (RBAC), mobile-responsive dashboard, and modern UI built with Bootstrap 5 and Vali-Admin theme.

## 🚀 Features

### Authentication & Authorization
- **Role-Based Authentication**: 5 predefined roles (Superadmin, Admin, Teacher, Student, Parent)
- **Permission System**: 25+ granular permissions grouped by module
- **Custom Middleware**: Role and Permission-based route protection
- **Secure Login**: Role-specific login pages with form validation

### Admin Dashboard
- **Mobile-Responsive Design**: Fully responsive on all devices (mobile, tablet, desktop)
- **Interactive Statistics**: Real-time stats cards with charts and visualizations
- **User Management**: CRUD operations for user accounts with role assignment
- **Role Management**: Create, read, update, delete roles with user count tracking
- **Permission Management**: Define and assign permissions to roles
- **Notice System**: Post school notices with file attachment support

### Notice Management Module
- **Create/Edit/Delete Notices**: Full CRUD operations for school announcements
- **File Attachments**: Upload and download attachments (PDF, DOC, Excel, Images, ZIP)
- **Draft/Publish Status**: Save as draft or publish immediately
- **Published Date Tracking**: Schedule publication dates
- **File Size Display**: Formatted file size information
- **Mobile-Optimized**: Responsive cards and buttons for all screen sizes

### User Interface
- **Vali-Admin Theme**: Modern gradient sidebar with smooth animations
- **Mobile-First Responsive**: Bootstrap 5.3.0 with custom breakpoints
- **Hamburger Menu**: Collapsible sidebar for mobile devices
- **Font Awesome Icons**: 200+ icons for visual enhancements
- **Accessible Design**: WCAG 2.1 compliant color contrasts and keyboard navigation

## 📋 Test Credentials

All test users have the password: **`password`**

| Role | Email | Username |
|------|-------|----------|
| Superadmin | admin@example.com | Superadmin User |
| Admin | admin2@example.com | Admin User |
| Teacher | teacher@example.com | Teacher User |
| Student | student@example.com | Student User |
| Parent | parent@example.com | Parent User |

## 🛠️ Installation & Setup

### Prerequisites
- PHP 8.2+
- Composer
- MySQL/MariaDB
- WAMP/LAMP/LEMP Stack

### Installation Steps

1. **Clone/Extract the Project**
```bash
cd C:\wamp64\www\green-future
```

2. **Install Dependencies**
```bash
composer install
```

3. **Create Environment File**
```bash
cp .env.example .env
```

4. **Generate Application Key**
```bash
php artisan key:generate
```

5. **Configure Database**
Edit `.env` file with your database credentials:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=green_future
DB_USERNAME=root
DB_PASSWORD=
```

6. **Run Migrations & Seeders**
```bash
php artisan migrate:fresh --seed
```

7. **Create Storage Link**
```bash
php artisan storage:link
```

8. **Start Development Server**
```bash
php artisan serve
```

Access the application at: `http://127.0.0.1:8000`

## 📁 Project Structure

```
green-future/
├── app/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Role.php
│   │   ├── Permission.php
│   │   └── Notice.php
│   └── Http/
│       ├── Controllers/Admin/
│       │   ├── NoticeController.php
│       │   ├── UserController.php
│       │   ├── RoleController.php
│       │   └── PermissionController.php
│       └── Middleware/
│           ├── RoleMiddleware.php
│           └── PermissionMiddleware.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/views/
│   └── admin/
│       ├── layouts/vali.blade.php
│       └── notices/
│           ├── index.blade.php
│           └── form.blade.php
└── storage/
    └── app/
        └── public/notices/
```

## 📱 Responsive Design

### Mobile Features
- **Hamburger Menu**: Click the menu icon to toggle sidebar on mobile
- **Responsive Grid**: 12-column layout adapts to screen size
- **Touch-Friendly**: Large buttons and inputs for mobile usability
- **Optimized Typography**: Font sizes adjust for readability

### Breakpoints
- **Mobile (XS)**: < 576px
- **Small (SM)**: ≥ 576px  
- **Medium (MD)**: ≥ 768px
- **Large (LG)**: ≥ 992px
- **Extra Large (XL)**: ≥ 1200px

## 🔐 Security

- SQL Injection Prevention (Eloquent ORM)
- CSRF Token Protection
- XSS Prevention (Blade Escaping)
- Password Hashing (Bcrypt)
- File Type Validation
- File Size Limits (10MB max)

## 📊 API Routes

### Notices
- `GET /admin/notices` - List notices
- `POST /admin/notices` - Create notice
- `PUT /admin/notices/{id}` - Update notice
- `DELETE /admin/notices/{id}` - Delete notice
- `GET /admin/notices/{id}/download` - Download attachment

### Users, Roles, Permissions
- Full CRUD operations available for admin users

## 🎯 Recent Updates (v1.1.0)

- ✅ Mobile-responsive sidebar with hamburger menu
- ✅ File upload for notice attachments
- ✅ Fully responsive notice views (mobile, tablet, desktop)
- ✅ Download file support
- ✅ Storage link setup
- ✅ Improved Vali-Admin UI integration

## 📝 Database Schema Highlights

### Notices Table
```sql
CREATE TABLE notices (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255),
    content LONGTEXT,
    author_id BIGINT UNSIGNED,
    attachment_path VARCHAR(255) NULL,
    attachment_original_name VARCHAR(255) NULL,
    attachment_size BIGINT UNSIGNED NULL,
    published_at TIMESTAMP NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id)
);
```

## 🐛 Troubleshooting

### File Upload Not Working
```bash
php artisan storage:link
chmod -R 755 storage/app/public
```

### Sidebar Not Toggling
- Clear browser cache (Ctrl+Shift+Delete)
- Check JavaScript console for errors

### Database Errors
```bash
php artisan migrate:fresh --seed
```

## 📞 Support & Documentation

- [Laravel 10 Documentation](https://laravel.com/docs/10.x)
- [Bootstrap 5 Documentation](https://getbootstrap.com/docs/5.3)

## 📄 License

MIT License
