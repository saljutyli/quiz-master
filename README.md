# Quiz Master

An online testing system for training scenarios, built with PHP and MySQL.
Coaches manage scenarios and questions and follow trainees' results; trainees log in, take scenarios and see their scores.

نظام اختبارات إلكتروني: المدرب يدير السيناريوهات والأسئلة ويتابع النتائج، والمتدرب يسجّل دخوله ويحل السيناريوهات ويشوف نتيجته.

**Live demo:** <https://saljutyli.github.io/quiz-master/>

The live demo runs entirely in the browser (GitHub Pages cannot run PHP), with the same pages, design and demo data.
Its data is saved in your own browser, so you can try everything, including the coach dashboard, without affecting anyone else.

## Screenshots

| Sign in | Training scenarios |
| --- | --- |
| ![Sign-in page](docs/screenshots/login.png) | ![Scenarios page](docs/screenshots/scenarios.png) |

![Coach dashboard](docs/screenshots/coach-dashboard.png)

## Features

- Login with two roles: **coach** and **trainee**
- Scenarios by difficulty (easy, medium, hard) with points, and live search
- Multiple-choice questions, automatic grading, and a result page
- Every attempt is saved; trainees see their history, coaches see everyone's results
- Coach dashboard with live counts of users, scenarios, questions and results
- Add, edit and delete scenarios and questions (with their answer choices)
- Arabic, right-to-left interface that works on phones

## Tech

PHP 8 · MySQL / MariaDB (PDO) · HTML · CSS · JavaScript · Bootstrap 5 · Font Awesome

## Run it locally

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.
2. Copy this folder into `C:\xampp\htdocs\quiz-master`.
3. Open phpMyAdmin, create a database named `quiz_master`, and import `database.sql`.
4. Open <http://localhost/quiz-master>.

The default connection is `root` with no password on `localhost:3306`.
To change it (another port, or your hosting database), copy `config.example.php` to `config.local.php` and edit the values.
`config.local.php` is ignored by Git, so passwords never reach GitHub.

### Demo accounts

| Role    | Email            | Password |
| ------- | ---------------- | -------- |
| Coach   | `test@gmail.com` | `Aa123`  |
| Trainee | `tst@gmail.com`  | `Aa123`  |

## Project structure

```
auth.php              Session helpers (login checks, roles, HTML escaping)
config_db.php         Database connection (reads config.local.php if present)
head.php              Shared <head> (styles, icons)
header.php            Top bar and navigation
footer.php            Footer and main script
login.php             Login page
home.php              Home page
scenarios.php         Scenario list with search
questions.php         Take a scenario
result.php            Grade, save and show results, plus result history
admin.php             Coach dashboard
manage_scenarios.php  Add, edit and delete scenarios
manage_questions.php  Add, edit and delete questions and their choices
database.sql          Tables and demo data
css/style.css         Styles
js/main.js            Password toggle, dashboard tabs, search, delete confirmation
demo/                 Browser-only version published to GitHub Pages
```

## About

This was my first programming project, built together with my college teammates.
I contributed to its development, managed the project, tracked its phases and coordinated the development tasks.
Looking back, it is an important milestone in my learning journey, and I later went back to fix its bugs and clean up the code.
