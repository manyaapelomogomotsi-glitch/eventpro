# EventPro

EventPro is a PHP and MySQL event management application. Users can create and manage events, search for people and events, edit profiles, and exchange private messages.

## Run with XAMPP

1. Install XAMPP with PHP 7.4+ and the PDO MySQL extension.
2. Copy or clone this repository into XAMPP's `htdocs` directory. The folder should be named `eventpro` for the URL below to work.
3. Start Apache and MySQL from the XAMPP control panel.
4. Open phpMyAdmin at [http://localhost/phpmyadmin](http://localhost/phpmyadmin), select **Import**, choose `database.sql`, and run it. The script creates the `eventpro` database and its tables.
5. Open [http://localhost/eventpro/register.php](http://localhost/eventpro/register.php) and create an account. If you used a different folder name, change `eventpro` in the URL.

The database connection defaults in `includes/db.php` are host `localhost`, database `eventpro`, user `root`, and an empty password. If your local MySQL credentials differ, update those values or set the `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` environment variables.

The app creates `uploads/profiles/` when needed. Apache must be able to write to that directory to save profile pictures.

## Features

- Account registration, login, logout, and password reset
- Create, edit, and delete owned events
- Search for users and events, including live search
- Public user profiles and private messaging
- CSRF protection, output escaping, prepared SQL statements, and password hashing

## Project layout

```text
├── api_search.php
├── database.sql
├── *.php                 # Application pages and actions
├── includes/             # Shared PHP helpers and layout
├── css/style.css
├── js/main.js
└── uploads/profiles/     # Uploaded profile pictures
```