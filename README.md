# 🌈✨ Digital Student Tracker: From Classes to Clubs, Hostels to Workshops 🚀  

> **A modern PHP + MySQL web app** that helps students keep track of attendance, activities, and campus life — all in one stylish dashboard.  
> Made by Gen Z, for Gen Z. 💻🌟  

---

## 💡 Problem Statement  
Students today juggle too much — attendance, hostel records, club events, workshops, and academic schedules are scattered across platforms or paper.  
**Digital Student Tracker** unifies it all in one clean, digital space that’s accessible locally and easy to expand later.  

---

## 🎯 Features  
✅ Add, view, update, and delete student details  
✅ Track attendance and hostel records  
✅ Manage workshops, events, and club participation  
✅ Built-in responsive design (looks clean on desktop and mobile)  
✅ Simple UI — built for fast access and clarity  

---

## 🧠 Technologies Used  
| Tech | Purpose |
|------|----------|
| **HTML5 + CSS3** | Structure and styling — clean, Gen Z aesthetic |
| **PHP (XAMPP)** | Handles backend logic and dynamic content |
| **MySQL (phpMyAdmin)** | Database for storing student details |
| **VS Code** | Development environment |
| **GitHub** | Version control and project sharing |

---

## ⚙️ How to Run Locally  
1. **Install XAMPP** and start **Apache** + **MySQL**.  
2. Copy the project folder `genz_site` into:  
3. Open phpMyAdmin → Create a database named `genz_site`.  
4. Import the SQL file included: `genz_site.sql`.  
5. Open the file:
and make sure your credentials are correct:  
```php
$servername = "localhost";
$username = "root";
$password = ""; // or your MySQL password
$dbname = "genz_site";

Run the app in your browser:
👉 http://localhost/genz_site/

genz_site/
│
├── index.php          # Homepage / Dashboard
├── add.php            # Add new student
├── view.php           # View student data
├── update.php         # Edit existing record
├── delete.php         # Remove student record
├── db_connect.php     # Database connection file
└── genz_site.sql      # MySQL database export
