# Laravel Short url Application

A Laravel 12 application that allows multiple companies to manage and generate short URLs with role-based access control.

## Features

- Laravel Breeze Authentication
- Multiple Companies
- Role Based Access (SuperAdmin, Admin, Member)
- Company Invitations
- URL Shortening
- Public URL Redirection
- Visit Counter
- MySQL Database

---

## Tech Stack

- PHP 8.2+
- Laravel 12
- MySQL
- Laravel Breeze
- Blade
- Tailwind CSS

---

# Clone the Project

Clone the repository:

```bash
git clone https://github.com/manoharporthi89/laravel_short_urls.git
```

Go inside the project:

```bash
cd <repository-name>
```

---

# Install Dependencies

Install PHP dependencies:

```bash
composer install
```

Install Node dependencies:

```bash
npm install
```

---

# Configure Environment

Copy the example environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

---

# Configure Database

Create a MySQL database.

Example:

```
Database Name: url_shortener
```

Update the `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=url_shortener
DB_USERNAME=root
DB_PASSWORD=
```

---

# Run Database Migrations & Seeders

```bash
php artisan migrate:fresh --seed
```

This command will create:

- 1 SuperAdmin
- 5 Companies
- 5 Admin Users
- 15 Member Users

---

# Build Frontend Assets

For development:

```bash
npm run dev
```

OR build production assets:

```bash
npm run build
```

---

# Run the Application

```bash
php artisan serve
```

Open:

```
http://127.0.0.1:8000
```

---

# Default Login Credentials

## SuperAdmin

Email

```
superadmin@test.com
```

Password

```
password
```

---

## Admin Accounts

| Company | Email | Password |
|----------|-------|----------|
| Sembark Technologies | sembarktechnologiesadmin@test.com | password |
| Google Solutions | googlesolutionsadmin@test.com | password |
| Amazon Services | amazonservicesadmin@test.com | password |
| Microsoft Systems | microsoftsystemsadmin@test.com | password |
| OpenAI Labs | openailabsadmin@test.com | password |

---

## Member Accounts

Each company contains three Member accounts.

Example:

```
sembarktechnologiesmember1@test.com
password

sembarktechnologiesmember2@test.com
password

googlesolutionsmember1@test.com
password
```

---

# Running Tests

Run the feature tests:

```bash
php artisan test
```

---

# Application Roles

## SuperAdmin

- View all companies
- View all short URLs
- Invite an Admin to a company
- Cannot create short URLs

## Admin

- Create short URLs
- View company short URLs
- Invite another Admin or Member in their own company

## Member

- Create short URLs
- View only their own short URLs

---

# Public URL Redirect

Generated short URLs are publicly accessible.

Example:

```
http://127.0.0.1:8000/s/abc123
```

The application redirects the user to the original URL and increments the visit count.

---

# AI Usage

AI tools (ChatGPT) were used for:

- Laravel documentation reference
- Code debugging assistance
- README preparation

All implementation, testing, integration, and business logic verification were completed manually.

---

# Author
Manohar Porthi