# BaliHabit setup guide

Three parts:

1. **Run the project on your own computer** (every teammate who clones it).
2. **Real email from a Gmail account** (for Lupa Sandi), on the real website.
3. **"Masuk dengan Google"** on the real website.

Never put passwords, App passwords or Google secrets in git, in chat or in this file. They only go in `.env`, which git ignores.

---

## 1. Run the project on your own computer

### What you need installed
- **PHP 8.3 or newer**, with these extensions on: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `curl`, `gd`. Laragon or XAMPP include them.
- **Composer 2** (https://getcomposer.org)
- **MySQL 8** (or MariaDB), from Laragon/XAMPP or installed on its own
- **Git**

You don't need Node or npm: the CSS is already built (`public/assets/css/output.css`).

### Steps
1. **Get the code** (the repository address is on its GitHub page, under the green **Code** button):
   ```
   git clone <the team's repository address>
   cd bali_habit
   ```
2. **Install the PHP packages** (the `vendor` folder isn't in git):
   ```
   composer install
   ```
3. **Make your own `.env`** from the example:
   - Windows: `copy .env.example .env`
   - Mac/Linux: `cp .env.example .env`
   ```
   php artisan key:generate
   ```
4. **Make an empty database** called `bali_habit`, in phpMyAdmin or with this SQL:
   ```
   CREATE DATABASE bali_habit CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
5. **Check the database lines in `.env`.** They are already set for a local MySQL:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=bali_habit
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   If your MySQL user has a password, type it after `DB_PASSWORD=`.
6. **Create the tables:**
   ```
   php artisan migrate
   ```
7. **Make uploaded pictures visible** (only once):
   ```
   php artisan storage:link
   ```
8. **Admin accounts.** In `.env`, list exactly 2 real email inboxes:
   ```
   ADMIN_EMAILS=first.admin@gmail.com,second.admin@gmail.com
   ```
   Then run the command below. It asks for each admin's name and a password of at least 12 characters (typed hidden, twice).
   ```
   php artisan balihabit:provision-admins
   ```
9. **Start the site:**
   ```
   php artisan serve
   ```
   Open **http://localhost:8000** (use `localhost`, not `127.0.0.1`). Parents log in at `/login`, admins at `/admin/login`.

### Stories and demo data
A new database has no stories, missions, questions or badges. Pick one:
- **Make them in the admin pages:**
  - Story Management (a story needs at least 5 pages before it can be published)
  - Mission Management
  - Refleksi Management
  - Lencana Management
- **Or copy the team's data:** ask the person with the main database for:
  - a database export (`.sql`), which you import into your empty `bali_habit` database in phpMyAdmin, then run `php artisan migrate`
  - their `storage/app/public` folder (pictures and audio; not in git), which you copy into your `storage/app/public`

Optional demo data:
- `php artisan db:seed --class=DemoFamiliesSeeder` adds 100 demo parents (password `demo12345`) with kids and activity.
  - It only works if the 4 demo stories exist: `kedis-puuh`, `lutung-kekua`, `lelipi-selem`, `lutung-pecalang`. They come with the team's database export.
  - Remove it again with `php artisan db:seed --class=RemoveDemoFamiliesSeeder`.
- `php artisan db:seed --class=DemoStoryPagesSeeder` adds demo Baca pages to those 4 stories, if they have no pages yet.
  - Remove it again with `php artisan db:seed --class=RemoveDemoStoryPagesSeeder`.

### Email and Google on your own computer (optional)
- **Email:** with `MAIL_MAILER=log` (the default), no email is sent. Lupa Sandi codes are written into `storage/logs/laravel.log`; search for "Kode OTP". For real emails, follow part 2 with your own Gmail.
- **Google sign-in:** with the `GOOGLE_…` lines empty, the button says "Masuk dengan Google belum diatur". To try it, use one of these:
  - Ask a teammate with access to the team's Google project to send you the Client ID and secret privately. The client must list `http://localhost:8000/auth/google/callback` (part 3, step 8). Put them in your `.env` as in part 3, step 12, but keep `APP_URL=http://localhost:8000`.
  - Or make your own Google project, following part 3 with `http://localhost:8000/auth/google/callback` as the only address. Skip steps 6 (links and domain), 10 and 11, and add your Gmail as a test user under **Audience**.

### After every `git pull`
```
composer install
php artisan migrate
php artisan config:clear
```

---

## 2. Real email from Gmail (real website)

**What sends email:** only **Lupa Sandi**, for both parents and admins. It sends a 6-digit code.

Bantuan messages are **not** emailed. They are saved in the database, and admins read them in the bell on the admin pages.

1. **Pick the Gmail that sends** the emails. Best is a team account, for example a new "BaliHabit" Gmail, not someone's personal one. Decide who keeps its password.
2. **Turn on 2-Step Verification:** https://myaccount.google.com → **Security** → **2-Step Verification** → turn it on (Gmail needs this for App passwords).
3. **Make an App password:**
   - Open https://myaccount.google.com/apppasswords.
   - Name it `BaliHabit`, then click **Create**.
   - Google shows 16 letters in 4 groups. Copy them **without the spaces**. Google shows this only once.
4. **In the server's `.env`:**
   ```
   MAIL_MAILER=smtp
   MAIL_SCHEME=null
   MAIL_HOST=smtp.gmail.com
   MAIL_PORT=587
   MAIL_USERNAME=the-team-gmail@gmail.com
   MAIL_PASSWORD=the16lettersnospaces
   MAIL_FROM_ADDRESS=the-team-gmail@gmail.com
   MAIL_FROM_NAME="BaliHabit"
   ```
5. **Reload the settings:**
   ```
   php artisan config:clear
   ```
6. **Test:** on Masuk, type a parent account's real email, then tap **Lupa Sandi?**. The code should arrive within a minute (check Spam the first time).

Good to know:
- A normal Gmail can send about **500 emails a day**.
- Every sent code also stays in that Gmail's **Sent** folder, so only trusted people should have its password.
- If the App password is deleted or the Gmail password changes, Lupa Sandi shows "Kode gagal dikirim". Make a new App password and put it in `.env`.

---

## 3. "Masuk dengan Google" (real website), from the start

This is for parents only; admins always use Masuk Admin. You start from nothing, in a **new Google project that belongs to the team**, not to anyone's personal account.

Before you start:
- The website runs on **https** with its real domain. Below, `balihabit.id` stands for your real domain; replace it everywhere.
- The **Kebijakan Privasi** and **Ketentuan Layanan** pages have real text. Google asks for links to them, and they are still blank ("sedang disiapkan").

### A. The team's Google account
1. Pick the Google account that will own the project. The team Gmail from part 2 is a good choice: one account for email and Google sign-in. Only trusted people should have its password.
2. Turn on 2-Step Verification for it: https://myaccount.google.com → **Security** → **2-Step Verification**.

### B. Make the project
3. Open https://console.cloud.google.com, signed in with **that** account. Check the account picture at the top right.
   - The first time, accept the Terms of Service. It's free, and no card is needed for sign-in.
4. Click the project dropdown at the top left → **New project**.
   - Name: `BaliHabit`
   - Organization/Location: leave as it is ("No organization")
   - Click **Create**, then pick **BaliHabit** in the dropdown at the top. Every step below happens inside this project.

### C. The sign-in screen
5. In the search bar at the top, type **Google Auth Platform** and open it. Click **Get started** and fill in:
   - **App information:** App name `BaliHabit`, User support email = the team Gmail. Click **Next**.
   - **Audience:** **External**. Click **Next**.
   - **Contact information:** the team Gmail. Click **Next**.
   - **Finish:** tick the agreement, then **Continue** and **Create**.
6. Left menu → **Branding**. Fill in, then click **Save**:
   - **App logo:** leave it empty. A logo makes Google ask for a brand review, which can take days.
   - **Application home page:** `https://balihabit.id`
   - **Application privacy policy link:** `https://balihabit.id/kebijakan-privasi`
   - **Application terms of service link:** `https://balihabit.id/ketentuan-layanan`
   - **Authorized domains:** `balihabit.id`
   - **Developer contact information:** the team Gmail
   - If Google asks you to prove you own the domain, it sends you to **Google Search Console**. There you add the domain, copy the TXT record it gives you, and add that record in your domain seller's DNS settings. It can take up to a day to be checked.
7. Left menu → **Data Access**: change nothing. The site only asks for name, email and profile picture, which Google allows without any review.

### D. The key (Client ID and secret)
8. Left menu → **Clients** → **+ Create client**.
   - Application type: **Web application**
   - Name: `BaliHabit website`
   - **Authorized JavaScript origins:** leave empty.
   - **Authorized redirect URIs** → **+ Add URI** → `https://balihabit.id/auth/google/callback`
     - It must be exactly this: https, no `/` at the end, and with `www.` only if the site really uses `www.`.
   - Optional, for testing on a laptop: add a second URI, `http://localhost:8000/auth/google/callback`.
   - Click **Create**.
9. A box shows the **Client ID** (ends with `.apps.googleusercontent.com`) and the **Client secret** (starts with `GOCSPX-`).
   - **Copy both now** and keep them somewhere safe, for example the team's password manager. Google may not show the secret again.
   - If it's lost, open the client and **Add secret** to make a new one.

### E. Open it to everyone
10. Left menu → **Audience** → **Publish app** → **Confirm**. The status changes from "Testing" to "In production".
    - Before this step, only the Gmails listed under **Test users** can sign in.
    - You can test first: add a few Gmails as test users, try them, then publish.

### F. Share the project with the team
11. Left menu (☰) → **IAM & Admin** → **IAM** → **Grant access**. Type each teammate's Gmail, pick role **Owner**, then click **Save**. Now the project doesn't depend on one person.

### G. Put the key on the server
12. In the server's `.env`:
    ```
    APP_URL=https://balihabit.id
    GOOGLE_CLIENT_ID=the-client-id
    GOOGLE_CLIENT_SECRET=the-client-secret
    GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
    ```
    Copy the last line exactly as it is; `${APP_URL}` is filled in automatically. `APP_URL` must be the same address as in step 8, without the `/auth/…` part.
13. Reload the settings:
    ```
    php artisan config:clear
    ```

### H. Test
14. Open the real site → **Masuk** → **Google** → pick a Gmail that was **not** a test user. You should be logged in.
15. A Gmail with no BaliHabit account lands on **Edit Profil**, asked to pick Ayah or Ibu.

### I. The old test project (in a personal account)
16. Laptops that used the old project's key must switch:
    - Use the new key (with the `localhost` address from step 8) in their own `.env`.
    - Run `php artisan config:clear`.
17. Then the old project can be shut down: in the old account, **IAM & Admin** → **Settings** → **Shut down**.

### If something goes wrong
- **"Error 400: redirect_uri_mismatch":** the address in step 8 isn't exactly `APP_URL` + `/auth/google/callback`. Check https, `www.`, and the `/` at the end.
- **"Access blocked: app is in testing":** step 10 wasn't done, or that Gmail isn't a test user yet.
- **The button says "Masuk dengan Google belum diatur":** the `GOOGLE_…` lines are empty or misspelled, or `php artisan config:clear` wasn't run.
- **"Masuk dengan Google dibatalkan atau gagal":** the person pressed Cancel, or the secret is wrong. Check the secret, or make a new one (step 9).

---

## Before the real website goes live (short list)
- In the server's `.env`:
  - `APP_ENV=production`
  - `APP_DEBUG=false`
  - `APP_URL=https://…`
  - `SESSION_SECURE_COOKIE=true`
- HTTPS on, with the web server only answering for the real domain.
- The upload limit at least 5 MB (story audio), and `storage/` and `bootstrap/cache/` writable.
- `php artisan storage:link` and `php artisan migrate` run.
- Remove the demo data:
  ```
  php artisan db:seed --class=RemoveDemoFamiliesSeeder
  php artisan db:seed --class=RemoveDemoStoryPagesSeeder
  ```
- Parts 2 and 3 above done.
