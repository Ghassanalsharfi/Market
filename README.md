# 🛒 Market – E-Commerce Web Application

Market is a full-featured e-commerce web application developed using **PHP** and **MySQL**.  
The project provides a complete online shopping experience, including product browsing, shopping cart functionality, user authentication, and an admin dashboard for managing the store.

This project focuses on delivering a clear business flow, clean project organization, and a functional admin system similar to real-world online stores.

---

## 🚀 Features

### 🛍️ Customer Side
- Browse products and stores
- View product details with images
- Add products to the shopping cart
- Update cart quantities
- Remove items from the cart
- Checkout process
- User registration and login
- User profile page

---

### 🧑‍💼 Admin Dashboard
- Admin authentication
- Product management (add, update, delete)
- User management
- Orders overview
- Dashboard with store statistics

---

### ⚙️ System Features
- Session-based authentication
- Middleware for access control (auth / admin)
- Centralized configuration files
- Activity logging for admin actions
- Secure database interaction
- Organized folder structure

---

## 🗂️ Project Structure

Market/
├── app/
│ ├── controllers/
│ ├── models/
│ ├── config/
│ ├── helpers/
│ └── middleware/
│
├── public/
│ ├── api/
│ ├── css/
│ ├── uploads/
│ └── index.php
│
├── views/
│ ├── admin/
│ └── layouts/
│
├── database/
│ └── market.sql
│
├── README.md
└── .gitignore

---

## 🛠️ Technologies Used
- PHP
- MySQL
- HTML
- CSS
- JavaScript
- PDO (Database Access)
- Apache (XAMPP)

---

## ⚡ How to Run the Project

1. Install **XAMPP**
2. Copy the project folder into:


3. Start **Apache** and **MySQL**
4. Import the database file:
5. Configure database credentials in:

6. Open the project in your browser:

---

## 🔐 Admin Access (Demo)

This project includes an admin dashboard for managing products and users.

To access the admin panel for testing purposes:
- Import the provided database file.
- Create an admin user directly in the database.
- Admin access is protected by middleware.

> **Note:** For security reasons, admin credentials are not publicly shared.

---

## ⚙️ Configuration

Before running the project, create the following file:


Use your local database credentials to configure the database connection.

---

## 📝 Notes
- Uploaded product images are stored in:
- Sensitive configuration files are excluded from version control.
- Admin access is protected using middleware.

---

## 👤 Author

**Ghassan Alsharafi**  
PHP Web Developer
