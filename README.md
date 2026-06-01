# Pravallika Kundum - Personal Portfolio

A modern, premium, fully responsive personal portfolio website designed with a glassmorphism UI, interactive animations, and a PHP/MySQL backend for the contact form.

## Features

- **Luxurious Glassmorphism Design:** Modern aesthetic with a dark/light mode toggle.
- **Interactive UI:** Typing animations, animated counters, scroll reveals, and a custom cursor.
- **Particle Background:** Beautiful canvas-based particle network effect.
- **Project Filtering:** Easily filter projects by category (AI, Web, Automation).
- **Responsive:** Mobile-first design, works flawlessly on all devices.
- **Functional Contact Form:** PHP backend that sanitizes input and saves messages securely to a MySQL database.
- **Admin Dashboard:** Simple backend view (`view_messages.php`) to see submitted contact requests.

## Setup Instructions

### 1. Requirements
- XAMPP, WAMP, or any local Apache/MySQL server.
- A modern web browser.

### 2. Deployment
1. Move the `portfolio` folder to your server's web root directory (e.g., `C:\xampp\htdocs\`).
2. Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
3. Open your browser and go to [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/).

### 3. Database Configuration
1. In phpMyAdmin, click on the **Import** tab.
2. Select the `backend/create_table.sql` file and click **Import** to create the `pravallika_portfolio` database and the `contact_messages` table.
3. Alternatively, you can run the SQL script manually:
   ```sql
   CREATE DATABASE pravallika_portfolio;
   USE pravallika_portfolio;
   CREATE TABLE contact_messages (
       id INT AUTO_INCREMENT PRIMARY KEY,
       name VARCHAR(100) NOT NULL,
       email VARCHAR(100) NOT NULL,
       subject VARCHAR(200) NOT NULL,
       message TEXT NOT NULL,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );
   ```
4. If your MySQL root user has a password, update the credentials in `backend/config.php`.

### 4. Viewing the Website
- **Frontend:** Go to `http://localhost/portfolio/` to view the website.
- **Admin Dashboard:** Go to `http://localhost/portfolio/backend/view_messages.php` to view submitted messages.

## Technologies Used
- HTML5, CSS3 (Custom Variables, Flexbox, Grid)
- Vanilla JavaScript (Canvas API, DOM Manipulation, Fetch API)
- PHP (Backend form processing)
- MySQL (Database)

## Credits
Designed & Developed by Pravallika Kundum (2026).
