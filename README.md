# LADOREE E-commerce Platform

Dự án **Laravel 12** full-stack với kiến trúc **MVC + Service Layer**, bao gồm:

- 🌐 **Frontend** - Public pages, product catalog (Blade template)
- 🔐 **Admin Panel** - Management dashboard (Blade + Bootstrap)
- 🔌 **REST API** - Backend API (Laravel Sanctum token auth)

---

## 🛠️ Tech Stack

| Layer         | Technology                             |
| ------------- | -------------------------------------- |
| **Framework** | Laravel 12                             |
| **PHP**       | >= 8.2                                 |
| **Database**  | MySQL / MariaDB                        |
| **Auth**      | Laravel Breeze (Admin) + Sanctum (API) |
| **Frontend**  | Blade templates + Bootstrap            |
| **Assets**    | Vite + Tailwind CSS                    |
| **ORM**       | Eloquent                               |

---

## 📋 Yêu cầu hệ thống

- **PHP** >= 8.2
- **Composer** (dependency manager)
- **MySQL/MariaDB** (database)
- **Node.js & NPM** (tùy chọn, cho asset compilation)

---

## 🚀 Quick Start

### 1️⃣ Clone & Install

```bash
git clone <repository-url>
cd base-source-laravel
composer install
```

### 2️⃣ Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

Sau đó cập nhật `.env` với database config của bạn:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ladoree
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 3️⃣ Database Setup

```bash
php artisan migrate:fresh --seed
```

### 4️⃣ Create Storage Symlink

```bash
php artisan storage:link
```

### 5️⃣ Run Development Server

```bash
php artisan serve
```

Truy cập: **http://localhost:8000**

---

## 📁 Cấu trúc dự án

```
├── app/                          # Application code
│   ├── Http/
│   │   ├── Controllers/          # Controllers (Admin, API, Frontend)
│   │   ├── Middleware/           # Custom middleware
│   │   └── Requests/             # Form request validation
│   ├── Models/                   # Eloquent models
│   ├── Services/                 # Business logic layer
│   └── Helpers/                  # Helper functions & utilities
├── database/
│   ├── migrations/               # Database schema
│   └── seeders/                  # Test data
├── resources/
│   ├── views/                    # Blade templates
│   ├── css/                      # Stylesheets
│   └── js/                       # JavaScript
├── routes/
│   ├── web.php                   # Frontend routes
│   ├── admin.php                 # Admin routes
│   └── api.php                   # API routes
├── storage/                      # Uploads & logs
├── public/                       # Public assets
└── config/                       # Configuration files
```

---

## 🌐 Application Sections

### 👥 Frontend (Public)

- Homepage, About, Contact
- Product catalog & details
- Blog & articles
- SEO-optimized pages

**Routes:** `/` → Frontend pages

### 🔐 Admin Panel

- Dashboard & analytics
- Product, Post, Category management
- User & settings management
- Requires authentication + admin role

**Routes:** `/admin/*` → Protected admin routes

### 🔌 REST API

- Public product/post endpoints
- Authentication endpoints (login/logout)
- Protected user endpoints
- File upload endpoint

**Routes:** `/api/*` → API endpoints

---

## 🔐 Authentication

### Admin Panel

- Email + Password login
- Session-based (Laravel Breeze)

### API

- Email + Password → JWT token
- Bearer token for protected requests
- Using Laravel Sanctum

**Tài khoản dev:** Xem [SETUP_PRIVATE.md](SETUP_PRIVATE.md) (dev team only)

---

## 📚 Documentation

| File                                     | Mục đích                                          |
| ---------------------------------------- | ------------------------------------------------- |
| [DEVELOPER_GUIDE.md](DEVELOPER_GUIDE.md) | API endpoints, code examples, models, services    |
| [SETUP_PRIVATE.md](SETUP_PRIVATE.md)     | Dev accounts, detailed config, security checklist |
| [.gitignore](.gitignore)                 | Git ignore patterns (security)                    |

---

## 📌 Key Features

✅ **Clean Architecture** - MVC + Service Layer separation  
✅ **Role-based Access** - Admin middleware protection  
✅ **API Authentication** - Sanctum token-based auth  
✅ **SEO Optimized** - Meta tags, sitemap generation  
✅ **Image Uploads** - ImageService for product images  
✅ **Database Seeders** - Test data auto-generation  
✅ **Form Validation** - FormRequest validation rules  
✅ **Helper Functions** - Reusable utilities for views

---

## 🔒 Security Notes

1. ✅ Environment files (`.env`, `.env.prod`) in `.gitignore`
2. ✅ API keys stored in `.env` only
3. ✅ Password hashing with bcrypt
4. ✅ CSRF protection on forms
5. ✅ Rate limiting on API endpoints

**Never commit secrets or credentials!**

---

## 📞 Support

- **Framework docs:** [Laravel Documentation](https://laravel.com/docs)
- **Auth:** [Laravel Sanctum](https://laravel.com/docs/sanctum) + [Breeze](https://laravel.com/docs/breeze)
- **Database:** [Eloquent ORM](https://laravel.com/docs/eloquent)

---

## 📄 License

MIT License. See [LICENSE](LICENSE) file for details.

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
