# Auto Test Hub

An all-inclusive web platform for automated PHP code testing, built for university students and administrators.

> **Project timeline:** Developed as our Final Year Project in 2024. Selected for the **Punjab Innovation & Technology (PINTECH) Expo 2025**.

---

## Overview

Testing and evaluating PHP code by hand is slow and repetitive. **Auto Test Hub** automates this process. Students submit their code, the platform runs it against test cases, and results are returned instantly. Administrators get a full dashboard to manage the whole system.

The platform reduces the manual work of challenge and test-case handling, so users can focus on their main goals: developers on improving their code, and administrators on managing and optimizing the platform.

## Key Features

- **Code submission and management**: submit PHP solutions and track previous attempts
- **Automated testing**: submissions are checked against predefined test cases with instant feedback
- **Two user roles**: Admin and Non-Admin (developer/student)
- **Admin dashboard**: manage challenges, test cases, and user profiles
- **Analytics and performance insights**: summaries of activity and results
- **Simple interface**: low-level test handling is abstracted away to reduce cognitive load

## User Roles

| Role | Can do |
|------|--------|
| **Admin** | Create and manage challenges and test cases, manage user profiles, view analytics |
| **Developer / Student** | Browse challenges, submit code, get instant feedback, improve solutions |

## Tech Stack

- **Backend:** PHP
- **Database:** MySQL
- **Local server:** XAMPP
- **Frontend:** HTML, CSS, JavaScript

## Screenshots

<img width="1905" height="962" alt="image" src="https://github.com/user-attachments/assets/23ba3f11-979c-4467-b414-57e495cdcca1" />
<img width="1902" height="945" alt="image" src="https://github.com/user-attachments/assets/be567cb7-9207-4a38-962b-66da955b0962" />
<img width="1895" height="947" alt="image" src="https://github.com/user-attachments/assets/ef84ff13-a94b-4ba8-96b0-0b572fcffcb9" />
<img width="1905" height="957" alt="image" src="https://github.com/user-attachments/assets/b96d735c-519b-409c-b119-9ff6542c7eca" />

## How to Run Locally

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.
2. Copy this project folder into `xampp/htdocs/`.
3. Open **phpMyAdmin** and create a database named `autotesthub_db`.
4. Import `autotesthub_db.sql` into that database.
5. Check the database settings in the `includes` folder and update them for your local setup.
6. Open `http://localhost/auto-test-hub/index.php` in your browser (use the folder name you copied into `htdocs`).

## Recognition

- Selected for the **Punjab Innovation & Technology (PINTECH) Expo 2025**

## Authors

This project was developed by a group of three:

- **Meerab**
- **Rida**
- **Sidra**

