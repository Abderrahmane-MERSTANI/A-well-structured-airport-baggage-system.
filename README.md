🛫 Airport Badge Management System

A well-structured airport baggage system

📘 Project Overview

The Airport Badge Management System is a web-based application designed to streamline and secure the management of airport access badges for staff, contractors, and visitors.
It provides a centralized platform to register, verify, and manage access permissions while ensuring compliance with airport safety regulations.

👉 This project is implemented using the MVC (Model–View–Controller) architecture, which improves code organization, maintainability, and scalability.

🧱 MVC Architecture

Model: Handles database access and business logic

View: Manages user interfaces and presentation

Controller: Processes user actions and coordinates between Model and View

⚙️ Features

🔐 User Authentication: Secure login and logout system

🧾 Badge Management: Register, edit, and delete access badges

👨‍💼 Professional Management: Manage airport staff and professionals

🧩 Form Handling: Dynamic forms for badge requests and contact

📄 Homepage & Navigation: User-friendly interface with structured navigation

🎨 Frontend Design: Styled pages with CSS and interactive JavaScript

🖼️ Media Management: Centralized image storage

🏗️ Project Structure (MVC)
├── controller/
│   ├── contact.js
│   ├── formulaire.js
│   ├── logout.php
│   ├── modeles.js
│   ├── stage.js
│   └── verifier_connexion.php
│
├── modele/
│   ├── config.php
│   └── enregistrer_badge.php
│
├── vue/
│   ├── accueil.php
│   ├── connexion.php
│   ├── contact.php
│   ├── formulaire.php
│   ├── modeles.php
│   ├── professionnels.php
│   ├── stage.php
│   ├── success.php
│   ├── tarif.php
│   └── *.css   # A CSS file for each PHP view
│
├── images/
│   └── (All images used in the project)

🧰 Technologies Used

Frontend: HTML5, CSS3, JavaScript

Backend: PHP

Database: MySQL (recommended)

Architecture: MVC (Model–View–Controller)

Version Control: Git & GitHub

🚀 Installation & Setup

Clone the repository:

git clone https://github.com/<your-username>/airport-badge-management.git


Place the project in your local server directory (e.g., htdocs for XAMPP).

Create a MySQL database and import the provided SQL file (if available).

Configure your database credentials in:

modele/config.php


Start your local server and open:

http://localhost/airport-badge-management/vue/accueil.php

🧑‍💻 Author

Abderrahmane Merstani
All files were developed as part of this project.

📜 License

This project is licensed under the MIT License — free to use, modify, and distribute.
