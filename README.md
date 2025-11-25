# User Management System

A high-performance Laravel 11 application for managing over **1,000,000 users** with admin-only access, fast search, caching, and a modern Inertia + Vue.js interface.

## 🚀 Features
- Manage 1M+ users with related addresses  
- Admin authentication (separate `admins` table)  
- Fast pagination & search  
- Repository + Service Layer architecture  
- Redis caching for performance  
- Modern frontend: Inertia.js, Vue 3, Tailwind CSS  

## 🏗️ Architecture
- **Controllers** → call services only  
- **Services** → business logic  
- **Repositories** → database access  
- **Form Requests** → validation  
- **Redis** → cache paginated results  
- **Vue.js** pages** → Dashboard, Login  

## 🗄️ Database
- `users` (first_name, last_name, email…)  
- `addresses` (user_id, city, country…)  
- `admins` (name, email, password…)  

## 🔧 Installation
```bash
git clone <repository>
composer install
npm install
cp .env.example .env
php artisan key:generate
