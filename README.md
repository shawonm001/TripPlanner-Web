# TripPlanner

## Project Overview
TripPlanner is a web application that allows users to create,
view, edit, and delete their travel plans. Users can register
and log in to manage their own trips.

## Course
CIS 340 - Web Development II

## Features
- User registration, login, and logout
- Create, view, update, and delete trips
- MySQL database integration
- JavaScript client-side validation
- PHP server-side validation
- Password hashing and session management
- Responsive web design
- User-specific trip management

## Technologies Used
- HTML
- CSS
- JavaScript
- PHP
- MySQL
- XAMPP

## Installation Instructions
1. Install XAMPP.
2. Copy the tripplanner folder into the htdocs directory.
3. Start Apache and MySQL.
4. Open phpMyAdmin.
5. Create a database named tripplanner.
6. Import the tripplanner.sql file.
7. Check the database connection settings in db.php.
8. Open the application in a web browser.

## Local URL
http://localhost:8080/tripplanner/

## Database Configuration
Database: tripplanner
Username: root
Password: empty
MySQL Port: 3307
Apache Port: 8080

Port numbers may need to be changed depending on the
local XAMPP configuration.

## Validation
JavaScript validates form inputs before submission.
PHP validates submitted data on the server before
saving information to the database.

## Testing
The application was tested for registration, login,
logout, CRUD operations, input validation, user privacy,
and responsive design.