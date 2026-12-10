# Clinic Appointment Booking - SENG 362

A small dynamic web application for booking and managing clinic appointments. Built with plain PHP, MySQL, HTML, CSS and JavaScript. No framework and no Composer.

Student name: Osamah Abdulaziz Al-Anzi
Student ID: s202102130
Student email: s202102130@uoh.edu.sa
Course: SENG 362 - Web Engineering
Instructor: Dr. Mohammad Abrar
GitHub: osamah3uoh

## Features

- Register, log in and log out with PHP sessions.
- Passwords stored with `password_hash()`.
- Dashboard and appointment pages are protected from guests.
- Full CRUD on appointments: list, add, edit and delete.
- A second table `doctors` used as a dropdown in the forms.
- JavaScript validation on every form and validation again on the server.
- Prepared statements for all database queries.
- Responsive layout with flexbox and one media query.

## Folder structure

```
seng362_clinic/
  config/     db.php (XAMPP defaults) and app.php (session and helpers)
  models/     User.php, Doctor.php, Appointment.php
  views/      header.php, footer.php, home.php, login.php, register.php,
              dashboard.php, 404.php, appointments/list.php, add.php,
              edit.php, delete.php
  controllers/ AuthController.php, AppointmentController.php, PageController.php
  public/     index.php (router), css/style.css, js/validation.js
  tests/      run_tests.php, audit.php, edge_cases.php
  docs/       plan, wireframes (SVG, PNG and Figma board), test reports,
              lighthouse, teamwork files, demo
  database.sql
  README.md
```

## Setup on XAMPP

1. Install XAMPP with Apache, PHP 8 and MySQL (MariaDB).
2. Copy this folder to `C:\xampp\htdocs\seng362_clinic`.
3. Start Apache and MySQL in the XAMPP Control Panel.
4. Open `http://localhost/phpmyadmin`.
5. Click Import, choose `database.sql` from this folder and click Go.
6. Open `http://localhost/seng362_clinic/public/index.php`.

Importing `database.sql` drops and recreates the `clinic_booking` database. This gives a clean setup every time. Any existing data in that database is replaced.

Database settings are in `config/db.php`: host `localhost`, user `root`, password empty, database `clinic_booking`. These are the default XAMPP values.

## Test account

Email: `test@clinic.test`
Password: `test123`

The SQL file also creates four doctors and two sample appointments.

## Setup used while building the project

PHP 8.3 and MySQL 8.4 were installed on Windows, and the app was served with the PHP built-in server from the project folder:

```
php -S 127.0.0.1:8000 -t public
```

Then open `http://127.0.0.1:8000/index.php`.

## Running the tests

With the PHP server running on port 8000:

```
php tests/run_tests.php
```

The script sends real HTTP requests with cookies and writes the result to `docs/test_report.md`. The first real run is kept in `docs/test_report_first_run.md`.

For the deeper audit with 28 extra checks (static files, 404, XSS, SQL injection, access control, stale forms and error messages):

```
php tests/audit.php
```

It writes `docs/audit_report.md`. The first real audit run is kept in `docs/audit_report_first_run.md`.

For edge cases (invalid dates, invalid times, overlong text and Arabic text):

```
php tests/edge_cases.php
```

It writes `docs/edge_cases_report.md`.

## Wireframes

The wireframes are in `docs/wireframes/`. PNG previews are in `docs/wireframes/png/`, editable SVG files are in `docs/wireframes/svg/`, and `docs/wireframes/svg/figma-board.svg` is a single board with all nine frames. To use them in Figma, create a new file and drag the SVG files onto the canvas.

## Lighthouse

Before and after JSON reports are in `docs/lighthouse/`. See `docs/lighthouse.md` for the scores, the changes made and the steps to run Lighthouse in Chrome yourself.

## Team

This project was done by one student. The teamwork files in `docs/` are templates with empty meeting log and peer rating rows. No teammate names, meetings or contributions were invented.
