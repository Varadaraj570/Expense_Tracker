💰 Expense Tracker
A simple web-based Expense Tracker built using HTML, CSS, JavaScript, PHP, and MySQL.
This project allows users to add expenses, view all expenses, calculate total spending dynamically, search by category, and delete entries.
It demonstrates full CRUD operations with a clean UI and real-time updates.

🚀 Features
Add expenses with date, category, description, and amount

View all expenses in a structured table

JavaScript dynamic total calculation

Search bar to filter by category

Delete unwanted expenses

Simple, responsive, and user-friendly design

🛠️ Technologies Used
HTML – User interface

CSS – Styling

JavaScript – Dynamic filtering & total calculation

PHP – Backend scripting

MySQL – Database storage

XAMPP – Local server environment

📂 Project Structure
expense_tracker/
│── index.php
│── add_expense.php
│── delete_expense.php
│── db.php
│── expense_tracker.sql
│── README.md
🗄️ Database Setup
Open phpMyAdmin

Create a database named:

expense_tracker
Run the following SQL to create the table:

CREATE TABLE expenses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  expense_date DATE NOT NULL,
  category VARCHAR(100) NOT NULL,
  description VARCHAR(255),
  amount DECIMAL(10,2) NOT NULL
);
▶️ How to Run the Project
Install and start XAMPP

Copy the project folder to:

C:\xampp\htdocs\
Start Apache and MySQL modules from XAMPP

Import the SQL file (expense_tracker.sql) into phpMyAdmin

Open your browser and visit:

http://localhost/expense_tracker/
