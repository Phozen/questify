<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
</p>

<h1 align="center">Questify 🎮⚔️</h1>

<p align="center">
  <strong>A Gamified Task Management System</strong><br>
  Transform your productivity into an RPG adventure!
</p>

<p align="center">
<a href="https://laravel.com"><img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=flat&logo=laravel&logoColor=white" alt="Laravel"></a>
<a href="https://www.php.net"><img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat&logo=php&logoColor=white" alt="PHP"></a>
<a href="https://tailwindcss.com"><img src="https://img.shields.io/badge/Tailwind_CSS-3-38B2AC?style=flat&logo=tailwind-css&logoColor=white" alt="Tailwind CSS"></a>
<a href="https://www.mysql.com"><img src="https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat&logo=mysql&logoColor=white" alt="MySQL"></a>
</p>

-----

## About Questify

Questify is a web-based task management application that combines productivity tools with RPG game mechanics. Users create characters, complete tasks to earn experience points and coins, level up their avatars, purchase items from a virtual shop, and engage with a community forum.

This project was developed as a **Final Year Project** for a Bachelor’s Degree in Software Engineering, demonstrating full-stack web development skills using Laravel and modern web technologies.

### Key Features

- **🧙 Character System** - Create and customize your RPG character with unique sprites
- **📋 Quest Management** - Organize tasks by difficulty (Easy, Medium, Hard)
- **⭐ Gamification** - Earn XP, level up, and collect coins for completing tasks
- **🏪 Virtual Shop** - Purchase items and cosmetics with earned coins
- **🎒 Inventory System** - Manage and use collected items
- **💀 Penalty System** - HP loss for failed or overdue tasks
- **👑 Admin Panel** - Task review system, user management, shop administration
- **💬 Community Forum** - Create posts, comment, and interact with other users
- **🏆 Leaderboard** - Compete with other users based on level and experience

-----

## Technology Stack

### Backend

- **[Laravel 12](https://laravel.com)** - PHP framework for backend logic and routing
- **[PHP 8.2+](https://www.php.net)** - Server-side programming language
- **[MySQL](https://www.mysql.com)** - Relational database management system
- **[Eloquent ORM](https://laravel.com/docs/eloquent)** - Database abstraction and relationship handling
- **[Laravel Breeze](https://laravel.com/docs/starter-kits#laravel-breeze)** - Authentication scaffolding

### Frontend

- **[Blade](https://laravel.com/docs/blade)** - Laravel’s templating engine with template inheritance
- **[Tailwind CSS](https://tailwindcss.com)** - Utility-first CSS framework with custom pixel art theme
- **[Alpine.js](https://alpinejs.dev)** - Lightweight JavaScript framework for interactivity
- **[Vite](https://vitejs.dev)** - Modern frontend build tool with hot module replacement

-----

## Getting Started

Follow these steps to set up the project locally.

### Prerequisites

Ensure you have the following installed:

- PHP 8.2 or higher
- Composer
- Node.js and NPM
- MySQL 8.0 or higher
- XAMPP (or any Apache + MySQL environment)

### Installation

1. **Clone the repository**
   
   ```bash
   git clone https://github.com/Phozen/questify.git
   cd questify
   ```
1. **Install PHP dependencies**
   
   ```bash
   composer install
   ```
1. **Install JavaScript dependencies**
   
   ```bash
   npm install
   ```
1. **Create environment file**
   
   ```bash
   cp .env.example .env
   ```
1. **Generate application key**
   
   ```bash
   php artisan key:generate
   ```
1. **Configure database**
   
   Open the `.env` file and update the database credentials:
   
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=test-app
   DB_USERNAME=root
   DB_PASSWORD=
   ```
1. **Create the database**
   
   Create a new database in phpMyAdmin or MySQL:
   
   ```sql
   CREATE DATABASE `test-app`;
   ```
1. **Run database migrations**
   
   ```bash
   php artisan migrate
   ```
1. **Seed the database (optional)**
   
   ```bash
   php artisan db:seed
   ```
1. **Build frontend assets**
   
   ```bash
   npm run build
   ```
1. **Start the development server**
   
   Open two terminal windows:
   
   Terminal 1 (Laravel):
   
   ```bash
   php artisan serve
   ```
   
   Terminal 2 (Vite - for hot reload):
   
   ```bash
   npm run dev
   ```
1. **Access the application**
   
   Open your browser and navigate to:
   
   ```
   http://127.0.0.1:8000
   ```

-----

## Usage Guide

### Creating Your Account

1. Navigate to the application homepage
1. Click on “Register”
1. Fill in your name, email, and password
1. Submit the registration form

### Setting Up Your Character

1. After registration, you’ll be prompted to create a character
1. Enter your character’s name
1. Select a sprite emoji (🧙, 🧝, 🧛, etc.)
1. Your character starts at Level 1 with 100 HP and 0 coins

### Managing Tasks (Quests)

**Creating a Task:**

1. Navigate to the “Quests” page
1. Click “Create New Quest”
1. Fill in the task details:
- Title
- Description (optional)
- Difficulty (Easy, Medium, Hard)
- Category (Work, Personal, Academic, etc.)
- Due Date (optional)
1. Click “Create Quest”

**Completing Tasks:**

- **Easy/Medium Tasks:** Click the “Complete” button to instantly complete the task and receive rewards
- **Hard Tasks:** Click “Submit Proof” to upload evidence (image or PDF), then wait for admin approval

**Rewards by Difficulty:**

- 🗡️ **Easy:** 10 XP, 5 Coins
- ⚔️ **Medium:** 25 XP, 10 Coins
- 💀 **Hard:** 50 XP, 20 Coins (requires admin review)

### Leveling Up

- Complete tasks to earn experience points (XP)
- Each level requires: `current level × 100 XP`
  - Level 1 → 2: 100 XP
  - Level 2 → 3: 200 XP
  - Level 3 → 4: 300 XP
- Leveling up increases max HP and partially heals your character

### Shopping System

1. Navigate to the “Shop” page
1. Browse available items
1. Click “Buy” to purchase items using your coins
1. Purchased items are added to your inventory

### Inventory & Items

1. Go to the “Bag” (Inventory) page
1. View all your owned items
1. **Use Items:** Click “Use” on consumable items (healing potions restore HP)
1. **Equip Cosmetics:** Click “Equip” to display cosmetic items on your character

### Admin Features

If you’re an admin (`is_admin = true` in the database), you can access:

- **Admin Dashboard:** View statistics and manage the system
- **Task Review:** Approve or reject hard task submissions
- **User Management:** View, edit, or delete user accounts
- **Shop Management:** Add, edit, or remove shop items
- **Item Management:** Create new items with different effects
- **Category Management:** Manage task categories
- **Activity Logs:** View all rewards and penalties

-----

## Architecture Overview

### MVC Pattern

Questify follows the Model-View-Controller (MVC) architectural pattern:

```
Request → Route → Middleware → Controller → Model → Database
                                    ↓
                                  View → Response
```

- **Models:** Represent database tables (User, Task, Character, etc.)
- **Views:** Blade templates that render HTML
- **Controllers:** Handle business logic and coordinate between models and views

### Database Schema

**Core Tables:**

- `users` - User authentication and account information
- `characters` - User game characters (one-to-one with users)
- `tasks` - Task/quest management
- `categories` - Task organization (Work, Personal, etc.)
- `items` - In-game items (consumables and cosmetics)
- `inventories` - User item ownership (many-to-many bridge)
- `shop_items` - Shop inventory and pricing
- `reward_logs` - Audit trail of earned rewards
- `penalty_logs` - Audit trail of HP losses
- `forum_posts`, `forum_comments`, `forum_likes` - Community features

### Relationships

- User **has one** Character
- User **has many** Tasks
- User **has many** Inventories
- Task **belongs to** User
- Task **belongs to** Category
- Inventory **belongs to** User and Item (many-to-many)

-----

## Security Features

Questify implements multiple layers of security:

- ✅ **Password Hashing** - Bcrypt algorithm with cost factor 12
- ✅ **CSRF Protection** - Token validation on all state-changing requests
- ✅ **SQL Injection Prevention** - Parameterized queries via Eloquent ORM
- ✅ **Rate Limiting** - Maximum 5 failed login attempts before lockout
- ✅ **Session Security** - HTTP-only cookies and session regeneration
- ✅ **Authorization Checks** - Middleware and controller-level verification
- ✅ **File Upload Validation** - Type and size restrictions on task proofs
- ✅ **Mass Assignment Protection** - Fillable arrays in models

-----

## Development Commands

### Database

```bash
# Run migrations
php artisan migrate

# Rollback last migration
php artisan migrate:rollback

# Fresh migration (drop all tables and re-migrate)
php artisan migrate:fresh

# Seed database
php artisan db:seed
```

### Cache Management

```bash
# Clear application cache
php artisan cache:clear

# Clear configuration cache
php artisan config:clear

# Clear view cache
php artisan view:clear

# Clear all caches
php artisan optimize:clear
```

### Frontend

```bash
# Development mode with hot reload
npm run dev

# Production build
npm run build
```

### Testing

```bash
# Run tests
php artisan test

# Run tests with coverage
php artisan test --coverage
```

-----

## Project Structure

```
questify/
├── app/
│   ├── Http/
│   │   ├── Controllers/          # Request handlers
│   │   │   ├── Admin/            # Admin controllers
│   │   │   ├── Auth/             # Authentication controllers
│   │   │   └── ...               # Feature controllers
│   │   ├── Middleware/           # Custom middleware
│   │   └── Requests/             # Form request validation
│   ├── Models/                   # Eloquent models
│   └── Providers/                # Service providers
├── config/                       # Configuration files
├── database/
│   ├── migrations/               # Database schema definitions
│   └── seeders/                  # Database seeders
├── public/                       # Public assets
├── resources/
│   ├── css/                      # Stylesheets
│   ├── js/                       # JavaScript files
│   └── views/                    # Blade templates
│       ├── admin/                # Admin views
│       ├── auth/                 # Authentication views
│       ├── layouts/              # Layout templates
│       └── questify/             # Main application views
├── routes/
│   ├── web.php                   # Web routes
│   └── auth.php                  # Authentication routes
└── storage/                      # File storage and logs
```

-----

## Roadmap

Future enhancements planned for Questify:

- [ ] Real-time notifications using Laravel Echo and Pusher
- [ ] RESTful API for mobile application integration
- [ ] Advanced analytics dashboard with charts
- [ ] Social features (friend system, guilds, team challenges)
- [ ] Achievement and badge system
- [ ] Daily login streak rewards
- [ ] Background job processing with queues
- [ ] Redis caching layer for improved performance
- [ ] Automated deployment pipeline (CI/CD)

-----

## Troubleshooting

### Database Connection Error

**Problem:** Cannot connect to database

**Solution:**

1. Ensure XAMPP MySQL is running
1. Verify database credentials in `.env` file
1. Confirm database `test-app` exists in phpMyAdmin

### Assets Not Loading

**Problem:** CSS/JavaScript not working

**Solution:**

1. Run `npm run build` to compile assets
1. Clear browser cache (Ctrl+F5 or Cmd+Shift+R)
1. Run `php artisan config:clear`
1. Check if Vite dev server is running (`npm run dev`)

### Session Errors

**Problem:** Session-related errors or login issues

**Solution:**

1. Run `php artisan session:table`
1. Run `php artisan migrate`
1. Clear sessions: `php artisan cache:clear`
1. Verify `SESSION_DRIVER=database` in `.env`

### Permission Errors (Linux/Mac)

**Problem:** Permission denied errors

**Solution:**

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

-----

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks. Here are some resources:

- [Laravel Documentation](https://laravel.com/docs) - Official documentation
- [Laravel Learn](https://laravel.com/learn) - Guided learning path
- [Laracasts](https://laracasts.com) - Video tutorials
- [Laravel News](https://laravel-news.com) - Community news and packages

-----

## Project Statistics

- **Total Files:** 100+
- **PHP Controllers:** 15+
- **Eloquent Models:** 12
- **Database Tables:** 12
- **Routes:** 50+
- **Blade Templates:** 30+
- **Migrations:** 20+
- **Approximate Lines of Code:** 6,000+

-----

## Learning Outcomes

This project demonstrates proficiency in:

- Full-stack web development with Laravel framework
- Database design and normalization (3NF)
- MVC architectural pattern implementation
- RESTful routing and HTTP request handling
- Authentication and authorization systems
- Frontend frameworks (Tailwind CSS, Alpine.js)
- Modern build tools (Vite, Composer, NPM)
- Security best practices in web applications
- Git version control and project management

-----

## License

This project is developed for educational purposes as a Final Year Project. The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

-----

## Author

**Angelo Sugali Eddie**

- GitHub: [@Phozen](https://github.com/Phozen)
- Project Repository: <https://github.com/Phozen/questify>

-----

## Acknowledgments

- [Laravel](https://laravel.com) - The PHP framework for web artisans
- [Tailwind CSS](https://tailwindcss.com) - Utility-first CSS framework
- [Alpine.js](https://alpinejs.dev) - Lightweight JavaScript framework
- [Press Start 2P](https://fonts.google.com/specimen/Press+Start+2P) - Retro pixel font for game aesthetic
- [XAMPP](https://www.apachefriends.org) - Local development environment

-----

<div align="center">

**Made with ❤️ for productivity and gaming**

⭐ Star this repository if you find it helpful!

</div>
