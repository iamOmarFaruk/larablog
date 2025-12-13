# 📝 LaraBlog - Simple Category-wise Blog with Admin Panel

<p align="center">
  <img src="public/favicon.png" alt="LaraBlog Logo" width="120" height="120">
</p>

<p align="center">
  <strong>A modern, feature-rich blog application built with Laravel & Blade</strong>
</p>

<p align="center">
  <a href="#features">Features</a> •
  <a href="#tech-stack">Tech Stack</a> •
  <a href="#installation">Installation</a> •
  <a href="#file-structure">File Structure</a> •
  <a href="#screenshots">Screenshots</a> •
  <a href="#author">Author</a>
</p>

---

## 📋 Project Overview

**LaraBlog** is a complete blog application where:
- ✅ Visitors can browse blogs by category
- ✅ Home page features a hero slider with recent posts
- ✅ Users can view detailed blog posts with comments
- ✅ Admin panel for managing categories and posts
- ✅ Custom authentication (no Laravel Breeze/Jetstream)
- ✅ Protected admin routes using middleware
- ✅ Full form validation using Laravel validation rules
- ✅ Eloquent ORM for all database operations

---

## ✨ Features

### 🏠 Frontend (Public Site)

| Page | Features |
|------|----------|
| **Home Page** (`/`) | Hero slider with featured posts, category list, recent posts section |
| **Categories Page** (`/categories`) | Grid display of all categories with images |
| **Category Posts** (`/category/{slug}`) | All posts under a specific category |
| **Blog Details** (`/blog/{slug}`) | Full post content, author info, comments, likes |

### 🔐 Admin Panel

| Page | Features |
|------|----------|
| **Dashboard** (`/admin/dashboard`) | Statistics overview (total categories, posts, drafts) |
| **Categories** (`/admin/categories`) | CRUD operations with image upload |
| **Posts** (`/admin/posts`) | CRUD with category selection, status (draft/published) |

### 🛡️ Security Features

- Custom authentication controllers (no starter kits)
- Admin middleware protection
- CSRF protection on all forms
- Form validation with error messages
- Policy-based authorization

---

## 🛠️ Tech Stack

| Technology | Purpose |
|------------|---------|
| **Laravel 12** | PHP Framework |
| **Blade** | Templating Engine |
| **Tailwind CSS** | Styling Framework |
| **Alpine.js** | JavaScript Interactivity |
| **MySQL** | Database |
| **Eloquent ORM** | Database Operations |
| **Vite** | Asset Bundling |
| **Swiper.js** | Hero Slider |

---

## 📁 File Structure

```
larablog/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   ├── CategoryController.php    # Category CRUD
│   │   │   │   ├── DashboardController.php   # Admin dashboard
│   │   │   │   └── PostController.php        # Post CRUD
│   │   │   ├── AuthController.php            # Custom authentication
│   │   │   ├── CommentController.php         # Comment handling
│   │   │   ├── HomeController.php            # Public pages
│   │   │   └── LikeController.php            # Like functionality
│   │   └── Middleware/
│   │       └── AdminMiddleware.php           # Admin route protection
│   ├── Models/
│   │   ├── Category.php                      # Category model with relationships
│   │   ├── Comment.php                       # Comment model
│   │   ├── Like.php                          # Like model
│   │   ├── Post.php                          # Post model with relationships
│   │   └── User.php                          # User model with relationships
│   └── Policies/
│       ├── CategoryPolicy.php                # Category authorization
│       └── PostPolicy.php                    # Post authorization
│
├── database/
│   └── migrations/
│       ├── create_users_table.php            # Users table
│       ├── create_categories_table.php       # Categories table
│       ├── create_posts_table.php            # Posts table
│       ├── create_comments_table.php         # Comments table
│       └── create_likes_table.php            # Likes table
│
├── resources/
│   ├── views/
│   │   ├── admin/
│   │   │   ├── categories/                   # Category management views
│   │   │   │   ├── index.blade.php
│   │   │   │   ├── create.blade.php
│   │   │   │   └── edit.blade.php
│   │   │   ├── posts/                        # Post management views
│   │   │   │   ├── index.blade.php
│   │   │   │   ├── create.blade.php
│   │   │   │   └── edit.blade.php
│   │   │   └── dashboard.blade.php           # Admin dashboard
│   │   ├── auth/
│   │   │   ├── login.blade.php               # Login page
│   │   │   └── register.blade.php            # Registration page
│   │   ├── categories/
│   │   │   ├── index.blade.php               # Categories listing
│   │   │   └── show.blade.php                # Category posts
│   │   ├── posts/
│   │   │   └── show.blade.php                # Blog detail page
│   │   ├── layouts/
│   │   │   ├── app.blade.php                 # Main layout (navbar + footer)
│   │   │   └── admin.blade.php               # Admin layout
│   │   ├── components/
│   │   │   ├── toast.blade.php               # Toast notifications
│   │   │   └── confirm-dialog.blade.php      # Delete confirmation
│   │   └── home.blade.php                    # Home page
│   └── css/
│       └── app.css                           # Custom styles
│
├── routes/
│   └── web.php                               # All application routes
│
├── docker/                                   # Docker configuration
│   ├── nginx.conf
│   ├── php.ini
│   ├── supervisord.conf
│   └── entrypoint.sh
│
├── Dockerfile                                # Docker build file
├── docker-compose.yml                        # Docker orchestration
└── README.md                                 # This file
```

---

## 🗄️ Database Schema

### Tables & Relationships

```
┌─────────────┐       ┌─────────────┐       ┌─────────────┐
│   users     │       │  categories │       │    posts    │
├─────────────┤       ├─────────────┤       ├─────────────┤
│ id (PK)     │       │ id (PK)     │       │ id (PK)     │
│ name        │       │ name        │       │ title       │
│ email       │◄──────│ slug        │──────►│ slug        │
│ password    │       │ description │       │ content     │
│ role        │       │ image       │       │ image       │
│ timestamps  │       │ user_id(FK) │       │ status      │
└─────────────┘       │ timestamps  │       │ published_at│
      │               └─────────────┘       │ user_id(FK) │
      │                     │               │ category_id │
      │                     │               │ timestamps  │
      │                     │               └─────────────┘
      │                     │                     │
      │    One-to-Many      │    One-to-Many      │
      ▼                     ▼                     ▼
┌──────────────────────────────────────────────────────────┐
│                    Relationships                          │
├──────────────────────────────────────────────────────────┤
│ • User hasMany Posts                                      │
│ • Post belongsTo User                                     │
│ • Category hasMany Posts                                  │
│ • Post belongsTo Category                                 │
│ • Post hasMany Comments                                   │
│ • Post hasMany Likes                                      │
└──────────────────────────────────────────────────────────┘
```

### Model Relationships

```php
// User Model
public function posts() {
    return $this->hasMany(Post::class);
}

// Category Model
public function posts() {
    return $this->hasMany(Post::class);
}

// Post Model
public function user() {
    return $this->belongsTo(User::class);
}

public function category() {
    return $this->belongsTo(Category::class);
}
```

---

## 🚦 Routes Summary

### Public Routes
| Method | URI | Controller | Description |
|--------|-----|------------|-------------|
| GET | `/` | HomeController@index | Home page |
| GET | `/categories` | HomeController@categoriesEncoded | All categories |
| GET | `/category/{slug}` | HomeController@category | Category posts |
| GET | `/blog/{slug}` | HomeController@show | Blog details |

### Authentication Routes
| Method | URI | Controller | Description |
|--------|-----|------------|-------------|
| GET | `/login` | AuthController@showLogin | Login form |
| POST | `/login` | AuthController@login | Process login |
| GET | `/register` | AuthController@showRegister | Register form |
| POST | `/register` | AuthController@register | Process registration |
| POST | `/logout` | AuthController@logout | Logout user |

### Admin Routes (Protected by `auth` + `admin` middleware)
| Method | URI | Controller | Description |
|--------|-----|------------|-------------|
| GET | `/admin/dashboard` | DashboardController@index | Admin dashboard |
| GET | `/admin/categories` | CategoryController@index | List categories |
| GET | `/admin/categories/create` | CategoryController@create | Create form |
| POST | `/admin/categories` | CategoryController@store | Store category |
| GET | `/admin/categories/{id}/edit` | CategoryController@edit | Edit form |
| PUT | `/admin/categories/{id}` | CategoryController@update | Update category |
| DELETE | `/admin/categories/{id}` | CategoryController@destroy | Delete category |
| GET | `/admin/posts` | PostController@index | List posts |
| GET | `/admin/posts/create` | PostController@create | Create form |
| POST | `/admin/posts` | PostController@store | Store post |
| GET | `/admin/posts/{id}/edit` | PostController@edit | Edit form |
| PUT | `/admin/posts/{id}` | PostController@update | Update post |
| DELETE | `/admin/posts/{id}` | PostController@destroy | Delete post |

---

## ✅ Form Validation Rules

### Category Validation
```php
// Create
'name' => 'required|string|max:100|unique:categories'
'description' => 'nullable|string'
'image' => 'nullable|image|max:2048'

// Update
'name' => 'required|string|max:100|unique:categories,name,' . $id
```

### Post Validation
```php
// Create & Update
'title' => 'required|string|max:255'
'category_id' => 'required|exists:categories,id'
'content' => 'required|string|min:50'
'status' => 'required|in:draft,published'
'image' => 'nullable|image|max:2048'
```

---

## 🚀 Installation

### Option 1: Local Installation

```bash
# 1. Clone the repository
git clone https://github.com/iamOmarFaruk/larablog.git
cd larablog

# 2. Install PHP dependencies
composer install

# 3. Install Node dependencies
npm install

# 4. Copy environment file
cp .env.example .env

# 5. Generate application key
php artisan key:generate

# 6. Configure database in .env file
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=larablog
# DB_USERNAME=root
# DB_PASSWORD=

# 7. Run migrations
php artisan migrate

# 8. Create storage link
php artisan storage:link

# 9. Build assets
npm run build

# 10. Start the server
php artisan serve
```

### Option 2: Docker Installation

```bash
# 1. Clone the repository
git clone https://github.com/iamOmarFaruk/larablog.git
cd larablog

# 2. Copy Docker environment file
cp .env.docker .env

# 3. Generate application key and add to .env
php artisan key:generate --show

# 4. Build and start containers
docker-compose up -d --build

# 5. Run migrations
docker-compose exec app php artisan migrate --force

# 6. Access the application
# App: http://localhost:8080
# phpMyAdmin: http://localhost:8081
```

---

## 🎨 Design Features

- **Modern UI**: Clean, professional design with Tailwind CSS
- **Responsive**: Fully responsive on all devices
- **Hero Slider**: Swiper.js powered featured posts slider
- **Smooth Animations**: Alpine.js transitions and CSS animations
- **Toast Notifications**: Elegant success/error messages
- **Custom Loader**: Three-dot page loading animation
- **Dark Admin Panel**: Professional admin interface

---

## 📸 Screenshots

### Home Page
- Hero slider with featured posts
- Category grid with images
- Recent posts cards

### Admin Dashboard
- Statistics cards
- Quick navigation
- Post management table

### Blog Detail Page
- Full content display
- Author information
- Comment section
- Like functionality

---

## 🐳 Docker Support

This project includes full Docker support for easy deployment:

- **Dockerfile**: Multi-stage build with PHP 8.3, Nginx, Node.js
- **docker-compose.yml**: App + MySQL + phpMyAdmin
- **Optimized for production**: OPcache, Gzip compression, caching

See [DOCKER.md](DOCKER.md) for detailed deployment instructions.

---

## 👨‍💻 Author

**Omar Faruk**

- 🐙 GitHub: [@iamOmarFaruk](https://github.com/iamOmarFaruk)
- 💼 LinkedIn: [omar-expert-webdeveloper](https://www.linkedin.com/in/omar-expert-webdeveloper/)

---

## 📄 Assignment Requirements Checklist

| Requirement | Status |
|-------------|--------|
| Laravel Framework (v11/12) | ✅ Laravel 12 |
| Blade Templates | ✅ Implemented |
| Home Page with Hero Section | ✅ Hero Slider |
| Category List | ✅ With Images |
| Recent Posts Section | ✅ Latest 10 Posts |
| Blog Details Page | ✅ With Author & Comments |
| Category-wise Blog Page | ✅ `/category/{slug}` |
| Admin Dashboard | ✅ `/admin/dashboard` |
| Category Management (CRUD) | ✅ With Image Upload |
| Post Management (CRUD) | ✅ With Status & Category |
| Custom Authentication | ✅ No Breeze/Jetstream |
| Admin Middleware Protection | ✅ `AdminMiddleware` |
| Form Validation | ✅ Laravel Validation Rules |
| Eloquent ORM Only | ✅ No Raw DB Queries |
| User-Post Relationship | ✅ `hasMany`/`belongsTo` |
| Category-Post Relationship | ✅ `hasMany`/`belongsTo` |

---

## 📜 License

This project is open-source and available under the [MIT License](LICENSE).

---

<p align="center">
  Made with ❤️ for Learning Laravel
</p>
