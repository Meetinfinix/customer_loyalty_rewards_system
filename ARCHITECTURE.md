# System Architecture – Customer Loyalty Rewards System

## 1. Technology Stack

| Component | Technology |
|---|---|
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP |
| Database | MySQL |
| Local Server | WAMP |
| Database Management | phpMyAdmin |
| Code Editor | Visual Studio Code |

## 2. System Modules

### Customer Module
- Customer registration and login.
- Redeem unique product box codes.
- View current loyalty points.
- View redemption history.
- View available rewards.
- Submit reward requests.

### Administrator Module
- Administrator login.
- Manage customer accounts.
- Generate unique box codes.
- Manage reward items.
- View redeemed and unused codes.
- Monitor customer points.
- Approve or cancel reward requests.

## 3. Database Design

The database name is `customer_loyalty`.

The system uses the following tables:

### admins
Stores administrator login information.

| Column | Purpose |
|---|---|
| id | Primary key |
| username | Administrator username |
| password | Hashed password |
| created_at | Account creation date |

### customers
Stores registered customer information.

| Column | Purpose |
|---|---|
| id | Primary key |
| name | Customer name |
| phone | Customer mobile number |
| password | Hashed password |
| points | Current loyalty points |
| created_at | Registration date |

### box_codes
Stores hashed product redemption codes.

| Column | Purpose |
|---|---|
| id | Primary key |
| code_hash | Hashed unique code |
| points | Points assigned to the code |
| status | Unused or redeemed |
| redeemed_by | Customer who redeemed it |
| redeemed_at | Redemption date and time |

### point_transactions
Stores the history of points earned and deducted.

| Column | Purpose |
|---|---|
| id | Primary key |
| customer_id | Related customer |
| points | Points added or deducted |
| transaction_type | Earned or spent |
| description | Transaction details |
| created_at | Transaction date |

### rewards
Stores rewards available to customers.

| Column | Purpose |
|---|---|
| id | Primary key |
| name | Reward name |
| description | Reward details |
| points_required | Points needed |
| status | Active or inactive |

### reward_claims
Stores customer reward requests.

| Column | Purpose |
|---|---|
| id | Primary key |
| customer_id | Customer requesting reward |
| reward_id | Requested reward |
| points_used | Points deducted |
| status | Pending, fulfilled, or cancelled |
| created_at | Request date |

## 4. System Flow

### Customer Registration and Login
1. Customer opens the website.
2. Customer registers using their name, mobile number, and password.
3. PHP validates the submitted information.
4. The password is securely hashed.
5. Customer can log in using their registered details.

### Box Code Redemption
1. Customer logs in.
2. Customer enters the unique code printed on a product box.
3. PHP generates a hash of the submitted code.
4. The system checks whether the code exists and is unused.
5. A database transaction safely marks the code as redeemed.
6. The customer's points are updated.
7. A point transaction record is created.

### Reward Request
1. Customer views available rewards.
2. Customer selects a reward.
3. System checks the customer's available points.
4. If enough points are available, the request is created.
5. Points are deducted and the request is marked pending.
6. Administrator can fulfil or cancel the request.
7. If cancelled, points are returned once.

## 5. Architecture Diagram

```mermaid
flowchart TD
    A[Customer] --> B[PHP Website]
    C[Administrator] --> B
    B --> D[Authentication]
    B --> E[Customer Module]
    B --> F[Admin Module]
    E --> G[Code Redemption]
    E --> H[Reward Requests]
    F --> I[Code Generation]
    F --> J[Reward Management]
    G --> K[(MySQL Database)]
    H --> K
    I --> K
    J --> K
    D --> K
```

## 6. Security Measures
- Password hashing using PHP password functions.
- Prepared SQL statements to reduce SQL injection risks.
- Unique redemption codes.
- Hashed redemption codes in the database.
- Database transactions during code redemption.
- Session-based authentication.
- Input validation on forms.

## 7. Project Scope
This project is a basic customer loyalty management prototype. It focuses on secure code redemption, point management, and reward requests. Advanced features such as SMS verification, payment processing, and automated delivery tracking are outside the initial scope.