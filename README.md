# NewsHub (`news_app`)

**Author:** Buchi Reddy Gari Gnana Vishnu Suhas Reddy  
**Registration No:** 24UG00347  

---

## Project Overview

**NewsHub** is a web-based news portal and content management application designed to run on a local **XAMPP** (Apache, MySQL, PHP) stack. The project combines a responsive **Bootstrap 5** frontend for browsing, categorizing, and searching news articles with a **PHP & MySQL** backend for admin authentication, session management, and news article management.

---

## Tech Stack

- **Frontend:** HTML5, CSS3, Bootstrap 5.3.8 (CDN), Vanilla JavaScript
- **Backend:** PHP 8+ (`mysqli` and `PDO`)
- **Database:** MySQL / MariaDB (`news_app`)
- **Local Server Environment:** XAMPP (Apache + MySQL)

---

## Project Structure

```text
news_app/
├── index.html             # Public homepage with Featured News and Latest News cards
├── article.html           # Article details page with breadcrumb, content layout, and related news
├── category.html          # Category directory (Technology, Education, Health, Politics, Sports, Business, Entertainment, Science)
├── search.html            # Client-side interactive article search using sample JS data
├── login.html             # Static Bootstrap mockup of the Admin Login page
├── admin-articles.html    # Static Bootstrap mockup of the Admin Articles management table
├── db.php                 # MySQLi database connection script (used by auth & news CRUD pages)
├── database.php           # Strict-typed PDO MySQL database connection script
├── register.php           # Admin registration page with password hashing & duplicate email check
├── login.php              # Admin login page with PHP session initialization
├── dashboard.php          # Session-protected Admin Dashboard displaying user details and navigation
├── manage_news.php        # Session-protected CRUD page to add, view, and delete news articles
├── search.php             # Dynamic PDO search page querying published articles in MySQL
├── .gitignore             # Git ignore rules for logs, env files, IDE configs, and OS artifacts
└── README.md              # Project documentation
```

---

## Features

### 1. Public News Portal (Frontend)
- **Home Page (`index.html`):** Responsive Bootstrap navigation bar, Featured News highlight banner, and a multi-column Latest News card grid.
- **Category Browsing (`category.html`):** Quick-jump navigation across 8 news categories:
  - Technology
  - Education
  - Health
  - Politics
  - Sports
  - Business
  - Entertainment
  - Science
- **Article View (`article.html`):** Clean reading layout with breadcrumb navigation, author/date/category metadata, main article body, and a 4-column Related News section.
- **Client-Side Search (`search.html`):** Instant JavaScript keyword filtering across article titles, categories, and summaries using in-memory sample articles.

### 2. Dynamic Backend & Admin Portal (PHP + MySQL)
- **Admin Registration (`register.php`):** Validates password confirmation, checks for existing email addresses, hashes passwords securely with `password_hash(..., PASSWORD_DEFAULT)`, and inserts new users using `mysqli` prepared statements.
- **Admin Authentication (`login.php`):** Verifies user credentials against hashed passwords using `password_verify()`, starts a PHP session (`$_SESSION['username']`, `$_SESSION['email']`), and redirects authenticated admins to `dashboard.php`.
- **Admin Dashboard (`dashboard.php`):** Protected by session verification; displays the signed-in admin's username and email and links to `manage_news.php` and `logout.php`.
- **News Management (`manage_news.php`):** Protected by session verification; allows admins to:
  - Publish new articles with a title, category (`Politics`, `Sports`, `Technology`, `Entertainment`, `Business`, `Education`), and description via `mysqli` prepared statements.
  - View all published articles ordered from newest to oldest (`ORDER BY id DESC`).
  - Delete articles by ID using `mysqli` prepared statements.
- **Database Search (`search.php`):** Accepts a `q` query parameter (`GET`) and searches published records in the `articles` table using `PDO` prepared statements (`title LIKE :title OR summary LIKE :summary`).

---

## Database Setup

Both `db.php` and `database.php` connect to a MySQL database named `news_app` on localhost (`root` user, empty password by default in XAMPP).

### 1. Create the Database
Open **phpMyAdmin** (`http://localhost/phpmyadmin`) or MySQL CLI and create the database:

```sql
CREATE DATABASE IF NOT EXISTS news_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE news_app;
```

### 2. Required Tables (Derived from Application Queries)

```sql
-- Used by register.php and login.php
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Used by manage_news.php
CREATE TABLE IF NOT EXISTS news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Used by search.php
CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    summary TEXT,
    image VARCHAR(255) DEFAULT NULL,
    category_id INT DEFAULT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'published',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## Getting Started (XAMPP)

1. **Install / Launch XAMPP:**
   - Start **Apache** and **MySQL** from the XAMPP Control Panel.
2. **Place Project in `htdocs`:**
   - Ensure the project folder is located at `c:\xampp\htdocs\news_app`.
3. **Configure Database:**
   - Import or execute the SQL statements above in **phpMyAdmin** to create the `news_app` database and tables.
   - If your MySQL credentials differ from XAMPP defaults (`root` / `""`), update `db.php` and `database.php`.
4. **Access the Application in Browser:**
   - **Public Home Page:** `http://localhost/news_app/index.html`
   - **Admin Registration:** `http://localhost/news_app/register.php`
   - **Admin Login:** `http://localhost/news_app/login.php`
   - **Admin Dashboard:** `http://localhost/news_app/dashboard.php`
   - **Manage News:** `http://localhost/news_app/manage_news.php`

---

## Implementation Notes

- **Dual Connection Files:** `db.php` provides a procedural `mysqli` connection (`$conn`) used by `register.php`, `login.php`, and `manage_news.php`, while `database.php` provides a `PDO` connection (`$pdo`).
- **Pending / Linked Pages:**
  - `search.php` currently references `__DIR__ . '/config/database.php'` and links to `index.php`, `category.php`, and `article.php` (currently `database.php` is in the project root, and the public pages are `.html` files).
  - `dashboard.php` and `manage_news.php` link to `logout.php`, and `admin-articles.html` links to `article-form.html`; these target files are not yet added to the repository.
