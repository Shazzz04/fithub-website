# 💪 FitHub Website

FitHub is a responsive fitness website designed to motivate users toward healthier lifestyles. It features personalized workout programs, supplement ordering, BMI tracking, and admin management—all built with PHP, JavaScript, and CSS.

## 🧰 Tech Stack
- **Front-end**: HTML5, CSS3, JavaScript
- **Back-end**: PHP
- **Design**: Figma (UI/UX wireframes)
- **Database**: MySQL (`db.php` integration)

## 🚀 Key Features
- 🏋️‍♀️ **Program Categories**: Strength, Fat Loss, Weight Gain
- 🧮 **BMI Calculator**:  Health tool
- 🛒 **Supplement Store**: Browse and order products
- 👤 **User Authentication**: Registration and login system
- 🧑‍💼 **Admin Dashboard**: Manage classes and products
- 💬 **Testimonials & Class Info**: Build trust and engagement

## 📁 File Highlights
| File                | Purpose                              |
|---------------------|--------------------------------------|
| `main.php`          | Homepage logic                       |
| `supplements.php`   | Product listing                      |
| `checkout.php`      | Order processing                     |
| `register.php`      | User registration                    |
| `admin_dashboard.php`| Admin controls                      |
| `db.php`            | Database connection setup            |

## 🔒 Security
- Admin pages and every product or class change need an admin login
- Forms that change data carry a token, so other websites can't trigger them
- Database queries use prepared statements, and text is escaped before it is shown
- Checkout takes prices from the database, not from the browser
- Passwords are stored as hashes

## 🛠 How to Run Locally
1. Clone the repository:
   git clone https://github.com/Shazzz04/fithub-website.git
2. Start your local server (XAMPP/WAMP/MAMP):
   - Enable Apache
   - Enable MySQL
3. Import the database:
   - Open http://localhost/phpmyadmin
   - Create a new database named `membership_system`
   - Go to the Import tab
   - Upload the database.sql file included in the project
   - Click Go
4. Set the admin login:
   - Copy `config.example.php` to `config.php`
   - Add your admin username and a password hash (the command is in the file)
5. Move the project into your server directory:
   xampp/htdocs/
6. Run the project in your browser:
   http://localhost/ASSIG/main.php
   or
   http://localhost/ASSIG

## 📸 Screenshots

### 🏠 Home Page
![Home Page 1](screenshots/homepage1.png)
![Home Page 2](screenshots/homepage2.png)
![Home Page 3](screenshots/hompage3.png)
![Home Page 4](screenshots/homepage4.png)
![Home Page 5](screenshots/homepage5.png)
![Home Page 6](screenshots/homepage6.png)

### 🔐 Login Page
![Login Page](screenshots/loginuser.png)

### 📝 Register Page
![Register Page](screenshots/register.png)

### 💊 Supplement Page
![Supplement Page 1](screenshots/supplement1.png)
![Supplement Page 2](screenshots/supplement2.png)

### 🏋️ Class Page
![Class Page 1](screenshots/class1.png)
![Class Page 2](screenshots/class2.png)

### 🛒 Checkout Page
![Checkout Page](screenshots/checkout.png)

### 🧾 Admin Dashboard
![Dashboard 1](screenshots/admindashboard1.png)
![Dashboard 2](screenshots/admindashboard2.png)
![Dashboard 3](screenshots/admindashboard3.png)


## 👩‍💻 About the Developer

**Shaza Faizer** is a final-year Software Engineering student with hands-on experience in **PHP web development**, **UI/UX design**, and building **practical, user-friendly web solutions**. Passionate about creating responsive and dynamic web applications, Shaza focuses on combining **clean code, intuitive interfaces, and functional design** to deliver seamless user experiences.  

Actively pursuing opportunities in **full-stack web development, UI/UX projects, and practical software solutions**.

## 📬 Contact
- 📧 Email: `shazafaizer20@gmail.com`
- 🌐 [LinkedIn](linkedin.com/in/shaza-faizer-bb5abb2b4)

