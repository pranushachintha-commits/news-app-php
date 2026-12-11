# news-app-php
# News App (PHP & MySQL)

**Name:** C Pranusha
**Reg No:** 24UG00445
**Course:** Web Technology, Chanakya University
**Submitted to:** Ganesh Sir (ganesh.vf@chanakyauniversity.edu.in)

## About the project
A simple news website built with PHP, MySQL, HTML and Bootstrap.
Visitors can read and search news. Registered users can log in to add,
edit and delete news.

## Features
- Sign up and login (passwords stored as hashes)
- Add, edit and delete news (login required)
- Image upload with type and size checks
- Search news by title or content
- News categories
- Server-side validation
- Secure database queries (PDO prepared statements)
- Responsive layout with Bootstrap

## Technologies used
PHP, MySQL, HTML, Bootstrap 5, XAMPP

## How to run
1. Copy the project folder to `C:\xampp\htdocs\`.
2. Start Apache and MySQL in XAMPP.
3. In phpMyAdmin, go to Import and import `schema.sql`.
4. Open http://localhost/news_php/
5. Sign up, log in, and use Add / Edit / Delete.

If your MySQL has a password, change it in `includes/db.php`.

## Project structure
- `index.php`: home page with latest news
- `login.php`, `signup.php`, `logout.php`: user accounts
- `add-news.php`, `edit-news.php`, `delete.php`: news management
- `search.php`: search news
- `includes/`: database connection, header, footer, article list
- `schema.sql`: database structure and sample data
