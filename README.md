# Student Form Management System

A simple Student Form Management System built using HTML, CSS, JavaScript, PHP, and MySQL.

This project allows users to enter student details through a form and store the data in a MySQL database using PHP backend.

---

## 🚀 Features

- Student Registration Form
- Collect Student Information
- Store Data in MySQL Database
- JavaScript Form Handling
- PHP Backend Integration
- MySQL Database Connectivity
- Simple and User-Friendly Interface
- Form Data Validation
- Dynamic Data Submission

---

## 🛠️ Technologies Used

### Frontend
- HTML5
- CSS3
- JavaScript (ES6)

### Backend
- PHP

### Database
- MySQL

### Development Tools
- XAMPP
- VS Code
- Git & GitHub

---

# 📂 Project Structure

```
student-form/

│
├── index.html          # Student Registration Form
│
├── style.css           # Website Styling
│
├── script.js           # JavaScript Form Handling
│
├── insert.php          # Insert Data into Database
│
└── README.md           # Project Documentation
```

---

# ⚙️ Installation & Setup

## Step 1: Install XAMPP

Download and install XAMPP.

Start these services:

```
Apache
MySQL
```

---

## Step 2: Clone Repository

```bash
git clone https://github.com/your-username/student-form.git
```

Move the project folder into:

```
C:\xampp\htdocs\
```

Example:

```
C:\xampp\htdocs\student-form
```

---

# Step 3: Create Database

Open phpMyAdmin:

```
http://localhost/phpmyadmin
```

Create a new database:

```
student_db
```

---

## Create Student Table

Run this SQL query:

```sql
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(20)
);
```

---

# Step 4: Database Connection

Open `insert.php` and update your database details:

```php
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "student_db"
);
```

---

# ▶️ How To Run Project

1. Open XAMPP Control Panel.

2. Start:

```
Apache
MySQL
```

3. Open browser.

4. Enter:

```
http://localhost/student-form/
```

5. Fill the form and submit.

6. Data will be stored in MySQL Database.

---

# 🔄 Project Workflow

```
User
 |
 |
Student Form (HTML)
 |
 |
JavaScript
 |
 |
Fetch API
 |
 |
PHP Backend
 |
 |
MySQL Database
 |
 |
Data Stored Successfully
```

---

# 📌 How It Works

1. User enters student information.
2. JavaScript captures form values.
3. JavaScript sends data to PHP using Fetch API.
4. PHP receives the data.
5. PHP connects with MySQL database.
6. Data is inserted into the students table.
7. Success response is returned to the user.

---

# 🗄️ Database Structure

Database Name:

```
student_db
```

Table Name:

```
students
```

Columns:

| Column | Data Type |
|--------|-----------|
| id | INT |
| name | VARCHAR(100) |
| email | VARCHAR(100) |
| phone | VARCHAR(20) |

---

# 🔮 Future Improvements

- Add User Registration System
- Add Login Authentication
- Add Update Student Details
- Add Delete Student Feature
- Add Search Student Feature
- Add Pagination
- Add Admin Dashboard
- Add Image Upload
- Deploy Project Online

---

# 📸 Screenshots

Add screenshots of:

- Student Form Page
- Database Records
- Successful Data Submission

---

# 👨‍💻 Author

Prince Raj

GitHub:

```
https://github.com/princeraj3377
```

---

# 📄 License

This project is created for learning and educational purposes.
