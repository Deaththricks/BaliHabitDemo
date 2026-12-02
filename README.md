# BaliHabit

A Laravel web app where parents read Balinese stories with their children, answer reflection questions, do missions, and collect stars and badges. Admins manage stories, missions, reflections, badges and users.

- **Built with:** Laravel 13, PHP 8.3+, MySQL. The CSS is already built (`public/assets/css/output.css`), so Node isn't needed.
- **Set up on your computer:** see [SETUP.md](SETUP.md), part 1.
- **Real email (Lupa Sandi) and "Masuk dengan Google" on the real website:** see [SETUP.md](SETUP.md), parts 2 and 3.

## Quick start

```
composer install
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate
# make an empty MySQL database "bali_habit", then:
php artisan migrate
php artisan storage:link
php artisan serve
```

Open http://localhost:8000. To create the 2 admin accounts, see SETUP.md, part 1, step 8.
