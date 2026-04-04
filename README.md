# 🎓 Student Registration System

A simple beginner-friendly web application to manage student records using PHP and MySQL. This project demonstrates CRUD operations (Create, Read, Update, Delete) with basic form validation.

---

## 🚀 Features

- ➕ Add new students
- 📋 View student list
- ✏️ Edit student details
- ❌ Delete students
- ✅ Form validation (required fields, email format)
- 🛢️ MySQL database integration

---

## 🛠️ Tech Stack

- **Frontend:** HTML, CSS
- **Backend:** PHP
- **Database:** MySQL

---

## 📁 Project Structure
```
student-system/
│── db.php # Database connection
│── index.php # Display students
│── add.php # Add student
│── edit.php # Edit student
│── delete.php # Delete student
```

---

## ⚙️ Setup Instructions

### 1️⃣ Clone or Download Project
```bash
git clone https://github.com/yogeshkumarsaini/student-system.git
```
### 2️⃣ Move to Server Directory
```
For XAMPP → htdocs/
For WAMP → www/
```
### 3️⃣ Create Database
Open phpMyAdmin and run:
```Sql
CREATE DATABASE student_db;

USE student_db;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    course VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```
### 4️⃣ Configure Database

Edit db.php:

```
$conn = new mysqli("localhost", "root", "", "student_db");
```
### 5️⃣ Run Project

Open browser:

```
http://localhost/student-system/
```
---
## 📸 Screenshots (Optional)

- Add Student Form
- Student List Table
- Edit Page
