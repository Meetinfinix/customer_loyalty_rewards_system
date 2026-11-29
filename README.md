
# Customer Loyalty Rewards System

## Project Overview

The Customer Loyalty Rewards System is a web-based application developed for a factory that manufactures and sells products in boxes.

The system allows customers to collect reward points by entering unique codes printed inside purchased product boxes. Customers can use these points to claim different rewards.

The factory owner can manage customers, generate product codes, monitor reward points, and manage reward claims.

## Technologies Used

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- WAMP Server
- phpMyAdmin

## Main Features

### Customer
- Customer registration and login.
- Redeem unique product box codes.
- Earn loyalty points.
- View available points.
- View transaction history.
- Claim available rewards.

### Factory Owner / Admin
- Secure admin login.
- Admin dashboard.
- Generate unique product codes.
- Manage reward catalogue.
- View registered customers.
- Monitor redeemed codes.
- Manage customer reward claims.

## Fraud Prevention

- Every product box has a unique code.
- Each code can only be redeemed once.
- Codes are stored as secure hashes in the database.
- Passwords are securely hashed.
- Database transactions prevent duplicate redemption.

## Installation Instructions

1. Install WAMP Server.
2. Copy the project folder into the WAMP www directory.
3. Start Apache and MySQL.
4. Open phpMyAdmin.
5. Import the SQL file from the database folder.
6. Configure database credentials.
7. Open the project in your browser.

## Project URL

http://localhost/customer-loyalty-rewards/

## Database

Database Name: customer_loyalty

## Project Type

Academic Assignment - Customer Loyalty Rewards System
