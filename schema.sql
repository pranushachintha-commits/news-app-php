-- Import in phpMyAdmin (Import tab) or: mysql -u root < schema.sql
CREATE DATABASE IF NOT EXISTS news_basic CHARACTER SET utf8mb4;
USE news_basic;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS articles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  title VARCHAR(150) NOT NULL,
  content TEXT NOT NULL,
  image VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id)
);

INSERT INTO categories (name) VALUES ('Politics'), ('Sports'), ('Technology'), ('Entertainment');

INSERT INTO articles (category_id, title, content) VALUES
(1, 'City council approves new budget', 'The council voted today to approve the annual budget with a focus on roads and schools.'),
(2, 'Local team wins district final', 'The home team won the final by two goals in front of a full crowd.'),
(3, 'New laptop with long battery life', 'A new laptop promises two days of battery life and a lighter body.');
