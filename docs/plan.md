# One-Page Project Plan

Project: Clinic appointment booking (SENG 362, 2.5 marks). Student: Osamah Abdulaziz Al-Anzi (s202102130). Work done alone.

## Requirements

Functional:
- Register a new account with name, email and password.
- Log in and log out using a PHP session.
- Protect the dashboard and all appointment pages from guests.
- List appointments of the logged-in user.
- Create, edit and delete an appointment.
- Choose a doctor from a second table (doctors).
- Show validation errors on every form in JavaScript and again on the server.
- Store passwords as hashes, not plain text.

Non-functional:
- Runs on XAMPP with PHP 8 and MySQL; default settings localhost / root / empty password.
- MVC folders: config, models, views, controllers, public.
- Plain PHP, plain JavaScript and simple CSS. No framework and no Composer.
- Prepared statements for every database query.
- Responsive layout with flexbox and one media query.
- README with setup steps and a database.sql script.

## Architecture

```
[ Browser: HTML + CSS + JavaScript validation ]
                    |
              public/index.php  (router)
                    |
        +-----------+-----------+
        |                       |
  controllers/              config/app.php
  AuthController            (session, helpers)
  AppointmentController
  PageController
        |                       |
     views/                models/
  header, footer,         User, Doctor,
  login, register,        Appointment
  dashboard, list,
  add, edit, delete
                    |
              config/db.php
                    |
                 MySQL
          users / doctors / appointments
```

Justification: the browser only talks to `index.php`. The router picks a controller. The controller reads POST data, checks it and calls a model. The model runs one prepared SQL statement and returns rows. The controller then includes a view. Views only show data and never query the database. This keeps the code small and easy to follow.

## Task split (one student)

| Area | Owner | Output |
| --- | --- | --- |
| Requirements and plan | Me | This plan |
| Database and config | Me | database.sql, config/db.php |
| Auth | Me | login, register, logout, sessions |
| CRUD | Me | appointment controller, models, forms |
| Design | Me | CSS, responsive layout, wireframe descriptions |
| Testing | Me | 17 real cURL test cases, Lighthouse runs |
| Documentation | Me | README, report PDF, demo script |

## Weekly schedule up to week 10

| Week | Work |
| --- | --- |
| 1 | Choose topic, write requirements, draw MVC diagram |
| 2 | Install XAMPP, create database.sql and config files |
| 3 | Build User model, login, register and sessions |
| 4 | Build Doctor and Appointment models, list page |
| 5 | Add create, edit and delete with prepared statements |
| 6 | Add JavaScript and server validation, responsive CSS |
| 7 | Write wireframe descriptions and README |
| 8 | Write and run the test cases, fix failures |
| 9 | Run Lighthouse before and after improvements |
| 10 | Build the report PDF, prepare the 10-minute demo |
