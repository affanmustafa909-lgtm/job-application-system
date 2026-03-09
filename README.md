# Job Application Management System (PHP CRUD)

## Project Overview

This project is a **Job Application Management System** developed using **PHP and MySQL**.
It includes a **User Authentication system (Register & Login)** and a **CRUD system** for managing job applications.

Users must **register first** and then **login** to access the application management panel.

---

## Features

### 1. User Authentication

* User Registration
* User Login
* Secure access to the system

### 2. Job Application Form

After login, users can manage job applications with the following fields:

* ID
* Name
* Applied For
* Qualification
* Email
* Contact Number
* Image Upload
* Experience / Expression

### 3. CRUD Operations

Users can perform the following actions:

* Add new application
* View application records
* Update existing application
* Delete application

---

## Technologies Used

* PHP
* MySQL
* HTML
* CSS
* Bootstrap
* XAMPP

---

## Database Information

Database Name:
crud

Table Name:
job_registration

---

## Project Flow

1. User opens the system
2. If not registered → **Register first**
3. After registration → **Login to the system**
4. After login → **Job Application Form dashboard opens**
5. User can **Add, Update, View, and Delete applications**

---

## How to Run the Project

1. Install **XAMPP** or any local server.
2. Copy the project folder into the **htdocs** directory.

Example:
xampp/htdocs/job-application-system

3. Open **phpMyAdmin**.
4. Create a database named:

crud

5. Import the SQL file or create the table **job_registration**.
6. Run the project in your browser:

http://localhost/job-application-system

---

## Purpose of the Project

This project was created to practice and understand:

* PHP Authentication (Login & Register)
* Database connectivity with MySQL
* CRUD operations
* File upload in PHP
* Basic backend workflow

---

## Author

Affan Mustafa
