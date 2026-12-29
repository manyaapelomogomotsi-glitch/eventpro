# EventPro

EventPro is a PHP and MySQL event management application. Users can create and manage events, search for people and events, edit profiles, and exchange private messages.

## Run with Docker (recommended)

Install Docker Desktop (or Docker Engine with the Compose plugin), clone this repository, and run:

```sh
docker compose up --build
```

Open [http://localhost:8080](http://localhost:8080) and create an account. Docker starts PHP with the required `pdo_mysql` extension and MySQL, creates the schema from `database.sql`, and stores database data and profile uploads in Docker volumes.

The default credentials are for local development only. To change the MySQL passwords, set `MYSQL_PASSWORD` and `MYSQL_ROOT_PASSWORD` in the environment before starting the containers. The app database user only receives the privileges created by the MySQL image for the `eventpro` database.

To stop the app, press `Ctrl+C` or run `docker compose down`. To also delete the database and uploaded files, run `docker compose down -v` (this permanently removes local data).

## Run with XAMPP

1. Install PHP 7.4+ with the PDO MySQL extension and MySQL 5.7+ or MariaDB 10.3+.
2. Copy the repository into XAMPP's `htdocs` directory and start Apache and MySQL.
3. Import `database.sql` using phpMyAdmin.
4. Update the connection values in `includes/db.php` if your local database credentials differ from the defaults (`localhost`, database `eventpro`, user `root`, and an empty password).
5. Open `http://localhost/eventpro/register.php` (adjust the folder name if needed).

The app creates `uploads/profiles/` when needed. The web server must be able to write to that directory to save profile pictures.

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
├── Dockerfile
└── docker-compose.yml
```
