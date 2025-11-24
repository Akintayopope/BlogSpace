# SecureBlog CMS

SecureBlog CMS is a custom-built PHP Content Management System featuring secure authentication, encrypted login logic, brute-force protection, and full blog publishing capabilities. This project demonstrates practical backend development with PHP, MySQL, PDO, and real-world security practices.

---

## Key Features

### **Authentication & Security**

- Secure login using `password_hash()` and `password_verify()`
- Encrypted login workflow (`encrypted_check_login.php`, `encrypted_main_login.php`)
- Brute-force protection (account locked after repeated failed logins)
- SQL injection protection with PDO prepared statements
- Secure session handling
- Optional Role-Based Access Control (RBAC) through the `PhpRbac/` module

### **Blog Management**

- Create new blog posts (`create.php`)
- Save and process posts via `process_post.php`
- Posts stored in MySQL using schema `posts.sql`
- Admin-only features via dedicated `admin/` folder

### **User Management**

- User registration (`register.php`)
- Form validation and secure processing (`process_register.php`)
- Login success dashboard (`login_success.php`)
- Logout functionality (`logout.php`)
- First-time admin setup workflow (`create_admin_run_only_once.php`)

### **Frontend / UI**

- Modular layout using `header.php` and `footer.php`
- Dynamic navigation bar (`menu.php`)
- Custom styles with `style.css`
- Responsive HTML templates
- Privacy Policy page (`privacy.php`)

### **Setup & Configuration**

- Database configuration in `databaseconnection.php` and `config.php`
- Initial setup logic via `setup.php`
- Example encryption utilities inside `encryption_examples.php`

---

## 📁 Project Structure

SecureBlog-CMS/
│
├── PhpRbac/ # Role-Based Access Control module (optional)
├── admin/ # Admin dashboard features
│
├── checklogin.php # Login validation backend
├── encrypted_check_login.php # Encrypted login handler
├── encrypted_main_login.php # Encrypted login UI
├── encryption_examples.php # Encryption tests
│
├── config.php # Global configuration
├── databaseconnection.php # Secure PDO database connection
│
├── create.php # Create new blog post (form)
├── process_post.php # Saves blog posts
│
├── register.php # Registration form
├── process_register.php # Registration handler
│
├── index.php # Homepage
├── login_success.php # After login dashboard
├── logout.php # Logout logic
├── main_login.php # Login form
├── menu.php # Dynamic navigation bar
│
├── posts.sql # Database schema for blog posts
│
├── privacy.php # Privacy policy page
├── setup.php # First-time system setup
│
└── style.css # Global stylesheet

---

## Technology Stack

- **PHP 8+**
- **MySQL / MariaDB**
- **PDO** (database access)
- **HTML5 / CSS3**
- **Apache (XAMPP) or PHP Built-in Development Server**

---

## How to Run the Project

### **Option 1 — Using PHP Development Server**

Inside the project folder:

```bash
php -S localhost:8000
```
