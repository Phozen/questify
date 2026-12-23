# Questify

Questify turns everyday tasks into RPG quests. Finish a task to earn experience and coins, spend coins on items for your character, and see how you rank on the leaderboard. Failed quests cost health points (HP).

<p align="center">
<a href="https://laravel.com"><img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=flat&logo=laravel&logoColor=white" alt="Laravel"></a>
<a href="https://www.php.net"><img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat&logo=php&logoColor=white" alt="PHP"></a>
<a href="https://tailwindcss.com"><img src="https://img.shields.io/badge/Tailwind_CSS-3-38B2AC?style=flat&logo=tailwind-css&logoColor=white" alt="Tailwind CSS"></a>
<a href="https://www.mysql.com"><img src="https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat&logo=mysql&logoColor=white" alt="MySQL"></a>
</p>

**Final year project by Angelo Sugali Eddie** · Universiti Malaysia Sabah · Bachelor of Computer Science with Honours (Software Engineering)

## Screenshots

### Player view

![Adventure HQ dashboard showing an active gym quest, character health, experience and coins](docs/screenshots/dashboard.jpg)

| Create a quest | Buy a potion | Equip a cosmetic | View character stats |
| :---: | :---: | :---: | :---: |
| ![Quest Board form with difficulty, category and due date](docs/screenshots/quest-board.png) | ![Item Shop offering a small health potion for 10 coins](docs/screenshots/shop.jpg) | ![Bag showing the equipped Golden Crown and a Top Hat](docs/screenshots/inventory.png) | ![Level 20 hero wearing the Golden Crown](docs/screenshots/hero.jpg) |

### Admin panel

![Desktop Task Review Panel listing submitted quests, their completion status and approval decisions](docs/screenshots/admin-task-review.png)

| Dashboard | Manage items | Edit categories | Filter activity logs |
| :---: | :---: | :---: | :---: |
| ![Admin dashboard with links to task approval and management tools](docs/screenshots/admin-dashboard.png) | ![Item editor listing health and experience potions](docs/screenshots/admin-items.png) | ![Category controls for Habit, Daily and To-Do quests](docs/screenshots/admin-categories.png) | ![Reward history with filters for type, user, category and date range](docs/screenshots/admin-activity.png) |

## How a quest works

Suppose you want to finish a draft of your project report by Friday. Create a quest, choose a category, set Friday as the due date and pick a difficulty. Difficulty determines both the reward and how you claim it.

| Difficulty | XP earned | Coins earned | HP lost on failure | How to finish |
| --- | ---: | ---: | ---: | --- |
| Easy | 10 | 5 | 5 | Mark complete |
| Medium | 25 | 10 | 10 | Mark complete |
| Hard | 50 | 20 | 20 | Submit proof for an administrator to approve |

For a Hard quest, you can submit a JPG, PNG or PDF up to 5 MB. Approval grants the reward. Rejection costs 20 HP. Questify stores proof files on Laravel’s public disk, so use non-sensitive examples.

### Character progression

- **Level up** by earning XP. Level 1 takes 100 XP to complete, level 2 takes 200 XP, and the threshold increases by 100 XP per level.
- **Collect items** through random quest drops or by spending coins in the shop. Open your bag to use a healing potion or equip a cosmetic.
- **Compare progress** on the leaderboard, which ranks characters by level and breaks ties using XP. The forum supports posts, comments and likes.

Administrators review proof submissions, manage users and characters, maintain categories and shop items, and inspect reward and penalty logs.

## Project evaluation

The thesis *Questify: Gamification of Task Management for Daily Productivity* explored whether RPG mechanics could make routine tasks more engaging.

In a simulated session, **all five participants aged 18–25 completed all eight user tasks without assistance**. The tasks included creating and completing quests, failing a daily task, buying and using an item, and posting in the forum. The evaluator tested administrator workflows separately.

Participants highlighted clear navigation and the immediate feedback from XP and coins. They also suggested improving the layout on smaller screens. The study assessed usability during a short session. Long-term effects on productivity and habit formation remain open questions.

## Run locally

Use PHP 8.2 or later with the MySQL extension, Composer, MySQL 8, and Node.js with npm compatible with Vite 7.

### 1. Prepare the application

```bash
git clone https://github.com/Phozen/questify.git
cd questify
composer install
npm install
cp .env.example .env
php artisan key:generate
```

In PowerShell, use `Copy-Item .env.example .env` for the copy step.

### 2. Configure MySQL

Create an empty local database in MySQL.

```sql
CREATE DATABASE questify;
```

Set the following values in `.env` and supply your local MySQL username and password in `DB_USERNAME` and `DB_PASSWORD`. Keep `.env` out of version control.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=questify
```

### 3. Load the starting data and launch

Run these commands from the project directory. The [database seeder](database/seeders/DatabaseSeeder.php) populates the categories required for quest creation, along with items and shop listings.

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Open [Questify locally](http://127.0.0.1:8000), register and create a character. For live frontend updates, run `npm run dev` in a second terminal.

## Explore the implementation

Questify uses Laravel 12 and Eloquent with MySQL. Blade renders the pages, Tailwind CSS styles the pixel-art interface, and Alpine.js handles interactive elements. Vite bundles the frontend assets.

| Start here | What to look for |
| --- | --- |
| [Web routes](routes/web.php) | Dashboard queries, character requirements and admin routes |
| [Task controller](app/Http/Controllers/TaskController.php) | Quest creation, rewards, overdue penalties and proof uploads |
| [Admin review controller](app/Http/Controllers/Admin/AdminTaskReviewController.php) | Approval and rejection of Hard quests |
| [Leaderboard controller](app/Http/Controllers/LeaderboardController.php) | Character ranking by level and XP |
| [Models](app/Models) and [migrations](database/migrations) | Relationships and database schema |
| [Blade views](resources/views) | Player and administrator interfaces |

For automated tests, configure a separate testing database before running `php artisan test`.

## Future work

The thesis proposes better layouts for small screens, layered character customization, shared quests, seasonal leaderboards and progress summaries.

## License

This project is developed for educational purposes as a Final Year Project. The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

-----

## Acknowledgments

- [Laravel](https://laravel.com) - The PHP framework for web artisans
- [Tailwind CSS](https://tailwindcss.com) - Utility-first CSS framework
- [Alpine.js](https://alpinejs.dev) - Lightweight JavaScript framework
- [Press Start 2P](https://fonts.google.com/specimen/Press+Start+2P) - Retro pixel font for game aesthetic
- [XAMPP](https://www.apachefriends.org) - Local development environment
