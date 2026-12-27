# MAISON DE PAGE — Online Bookstore Management System

A web-based Online Bookstore and Order Processing System developed as a team project for the **Database Systems** course at the Faculty of Engineering, Alexandria University.

The application supports two user roles — **Admin** and **Customer** — and integrates book catalog management, inventory control, publisher replenishment, shopping cart operations, checkout, order history, and administrative reports.

---

## Table of Contents

- Project Overview
- Technologies
- Features
- User Roles
- Database Design
- Database Rules and Triggers
- Administrative Reports
- Project Structure
- Getting Started
- Sample Data
- Checkout Notes
- Team Contributions
- Future Improvements

## Project Overview

MAISON DE PAGE is designed to manage the main operations of an online bookstore.

Administrators can manage the book catalog, monitor inventory, handle publisher orders, and generate reports. Customers can create accounts, browse and search for books, manage shopping carts, place orders, and review their order history.

The project focuses on relational database design and integrating a MySQL database with a PHP web application. It uses primary keys, foreign keys, constraints, indexes, transactions, and triggers to maintain data consistency.

## Technologies

- **Backend:** PHP
- **Database:** MySQL
- **Frontend:** HTML, CSS, JavaScript
- **Local Environment:** XAMPP (Apache and MySQL)
- **Database Access:** PHP MySQLi and prepared statements
- **Version Control:** Git and GitHub

## Features

### 1. Authentication and Account Management

- Customer registration.
- Login and logout.
- Password hashing and verification.
- Session-based authentication.
- Role-based access control.
- Customer profile editing.
- Password changing after verifying the current password.

### 2. Book Catalog and Management

- Browse the book catalog.
- Search by:
  - ISBN
  - Title
  - Category
  - Author
  - Publisher
- Display book information, including authors, publisher, publication year, category, price, stock, and availability.
- Admin-only book creation and editing.
- Associate books with multiple authors and one publisher.
- Validate book information and prevent duplicate ISBN values.

**Supported categories:**
Science, Art, Religion, History, and Geography.

### 3. Inventory and Publisher Orders

- Track stock quantities and stock thresholds.
- Prevent negative stock values.
- Automatically create a pending publisher order when stock crosses below its configured threshold.
- Use a fixed replenishment quantity of 10 books for automatically generated orders.
- Allow Admins to confirm pending publisher orders.
- Automatically increase book stock after confirmation.
- Maintain a history of publisher-order status changes.

### 4. Shopping Cart

- Add books to the cart.
- View cart items, prices, quantities, and subtotals.
- Update quantities.
- Remove items.
- Validate requested quantities against available stock.
- Calculate subtotal and final total.

**Additional feature:** A 10% Christmas discount is applied when the cart contains at least 3 book copies in total.

### 5. Checkout and Customer Orders

- Validate card numbers using the Luhn algorithm.
- Validate card expiry dates.
- Re-check available stock during checkout.
- Use database transactions for order creation, order-item insertion, stock deduction, and cart clearing.
- Save customer orders and their purchased items.
- Display customer order history and order details.

**Payment note:** Checkout currently performs card-number and expiry-date validation for testing. It is not connected to a real payment gateway and does not process actual payments.

### 6. Publisher Management

- View publisher orders.
- View order details and statuses.
- Confirm pending publisher orders.
- Automatically update book inventory after confirmation.

## User Roles

| Role | Permissions |
|---|---|
| **Admin** | Browse and manage books, view and confirm publisher orders, access administrative reports, and manage their profile. |
| **Customer** | Register and log in, browse and search books, manage their cart, checkout, view order history, and manage their profile. |

Protected pages verify the user's session and required role.

## Database Design

The database is named `OnlineBookstore`.

### Main Tables

| Table | Purpose |
|---|---|
| `Users` | Account information, password hashes, and roles. |
| `publisher` | Publisher names and contact information. |
| `books` | Book details, prices, categories, stock, and publisher references. |
| `author` | Author information. |
| `book_author` | Many-to-many relationship between books and authors. |
| `Publisher_Orders` | Publisher replenishment orders and statuses. |
| `Order_Status_History` | Records publisher-order status changes. |
| `Customer_Orders` | Customer order information, dates, totals, and payment statuses. |
| `Order_Items` | Books and quantities belonging to customer orders. |
| `Shopping_Carts` | Customer shopping carts. |
| `Cart_Items` | Books and quantities inside each cart. |

### Main Relationships

- One publisher can publish many books; each book references one publisher.
- Books and authors have a many-to-many relationship through `book_author`.
- A customer can place multiple orders.
- Each customer order can contain multiple order items.
- Each customer has at most one shopping cart.
- Each cart can contain multiple cart items.
- Publisher orders reference the corresponding book and publisher.
- Publisher-order status changes are recorded in `Order_Status_History`.

The schema uses primary keys, foreign keys, unique constraints, check constraints, and indexes to maintain data integrity and support searching.

## Database Rules and Triggers

The database includes four triggers:

| Trigger | Event | Responsibility |
|---|---|---|
| `stop_negative_stock` | BEFORE UPDATE on books | Rejects updates that would make stock negative. |
| `create_publisher_order` | AFTER UPDATE on books | Creates a pending replenishment order when stock crosses below the threshold. |
| `after_publisher_order_confirm` | AFTER UPDATE on Publisher_Orders | Adds the ordered quantity to book stock when status changes from Pending to Confirmed. |
| `log_publisher_order_status` | AFTER UPDATE on Publisher_Orders | Records status changes in the history table. |

The confirmation trigger only acts on a Pending → Confirmed transition, preventing repeated confirmations from adding the same quantity again.

## Administrative Reports

The Admin dashboard provides five reports:

1. **Total Sales Report:** Number of book copies sold and total sales amount within a selected date range.
2. **Top 5 Customers:** Customers ranked by total paid order amount over the last three months.
3. **Top 3 Selling Books:** Best-selling books in a selected category.
4. **Publisher Replenishment Orders Count:** Number of publisher orders for a selected book.
5. **Pending Publisher Orders:** Pending orders with order ID, ISBN, quantity, and date.

## Project Structure

```text
Online-Bookstore-Management-System/
│
├── App/
│   ├── Authentication/
│   │   ├── login.php
│   │   ├── register.php
│   │   ├── profile.php
│   │   └── logout.php
│   │
│   ├── Books/
│   │   ├── index.php
│   │   ├── add_book.php
│   │   └── edit_book.php
│   │
│   ├── Cart/
│   │   ├── add_to_cart.php
│   │   ├── view_cart.php
│   │   ├── update_cart.php
│   │   └── remove_from_cart.php
│   │
│   ├── Orders/
│   │   ├── checkout.php
│   │   ├── order_history.php
│   │   ├── publisher_orders.php
│   │   └── Admin/
│   │       ├── reports.php
│   │       ├── total_sales.php
│   │       ├── top_customers.php
│   │       ├── top_books_category.php
│   │       ├── publisher_replenishment_count.php
│   │       └── pending_publisher_orders.php
│   │
│   ├── includes/
│   ├── assets/
│   ├── db.php
│   └── index.php
│
└── DataBase/
    ├── Table creation SQL files
    ├── Trigger SQL files
    └── Sample data SQL files
```

## Getting Started

### Prerequisites

- XAMPP with Apache and MySQL.
- PHP supported by your XAMPP installation.
- A web browser.
- Git (if cloning the repository).

### 1. Clone the Repository

Open a terminal inside your XAMPP `htdocs` directory:

```bash
git clone https://github.com/RodinaMohamed04/Online-Bookstore-Management-System.git
```

### 2. Start XAMPP

1. Open the XAMPP Control Panel.
2. Start Apache.
3. Start MySQL.

### 3. Create the Database Tables

Open phpMyAdmin at:

`http://localhost/phpmyadmin`

Execute the SQL files from the `DataBase` directory in this dependency-aware order:

1. `publisher.sql`
2. `users.sql`
3. `books.sql`
4. `author.sql`
5. `publisher_orders.sql`
6. `customer_orders.sql`
7. `order_items.sql`
8. `shopping_cart.sql`
9. `order_status_history.sql`

The order matters because some tables reference other tables through foreign keys.

### 4. Create the Database Triggers

After creating all required tables, execute:

1. `books_trigger.sql`
2. `publisher_order_trigger.sql`

The `order_status_history.sql` file also creates the trigger responsible for recording publisher-order status changes.

Verify the triggers using:

```sql
USE OnlineBookstore;
SHOW TRIGGERS;
```

You should find all four triggers.

### 5. Insert Sample Data

Execute the sample data files in this order:

1. `publisher_sample.sql`
2. `users_sample.sql`
3. `books_sample.sql`
4. `author_sample.sql`

These files provide initial publishers, users, books, authors, and book-author relationships.

The sample user file includes an Admin account and a Customer account. Passwords are stored as hashes. Use the credentials provided by the project team; do not assume a password from this README.

You can also create a new Customer through the registration page.

**Important:** Avoid running the sample INSERT scripts repeatedly without resetting the database, as duplicate records may cause errors.

### 6. Configure the Database Connection

Database connection settings are located in `App/db.php`.

Default XAMPP configuration:

- Host: `localhost`
- Database: `OnlineBookstore`
- Username: `root`
- Password: empty

If your local MySQL credentials differ, update the connection settings accordingly.

Do not commit personal or production database credentials to GitHub.

### 7. Run the Application

If the repository folder is directly inside `htdocs`, open:

```text
http://localhost/Online-Bookstore-Management-System/App/
```

If you placed the repository inside another folder under `htdocs`, include that folder in the URL.

You will be redirected to the login page if you are not authenticated.

## Sample Data

The repository includes sample SQL files for:

- Publishers
- Users
- Books across the supported categories
- Authors
- Book-author relationships

For a clean setup, create the database schema before inserting sample records.

## Checkout and Payment Notes

The checkout implementation validates test card input and expiry dates. It is intended for academic demonstration only.

It does not connect to a real payment processor. Do not enter or store real payment-card information.

## Team Contributions

This is a collaborative team project. Responsibilities are divided into the following areas:

| Team Member | Main Responsibilities |
|---|---|
| **Sara Yasser — Books and Inventory** | Book catalog, authors, book-author relationships, search, book creation/editing, and inventory functionality. |
| **Rodina Mohamed — Users and Authentication** | Registration, login, password handling, sessions, profile management, role-based access control, and dashboard/navigation flow. |
| **Rodina Ahmed — Cart and Customer Orders** | Shopping cart operations, checkout, customer order creation, and order history. |
| **Basmala Mohamed — Publishers and Reports** | Publisher information, publisher orders, replenishment workflow, and administrative reports. |

Team members also collaborate on database integration, testing, and overall application functionality.

## Future Improvements

Possible extensions include:

- Integration with a secure payment gateway.
- Stronger form validation, CSRF protection, and rate limiting.
- Improved responsive user interface.
- Automated tests and deployment configuration.
- Additional sales visualizations and report exports.

---

**Academic Project — Database Systems**  
Faculty of Engineering, Alexandria University

**GitHub Repository:**  
https://github.com/RodinaMohamed04/Online-Bookstore-Management-System

### Entity Relationship Diagram (ERD)

The following diagram illustrates the database entities, their attributes,
primary keys, foreign keys, and relationships.

![Online Bookstore ERD](diagram/ERD.jpeg)