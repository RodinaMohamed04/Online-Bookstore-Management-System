
-- =====================================================
-- Online Bookstore - Admin Reports Test Data
-- Member 4
-- Run this script ONLY ONCE.
-- Requires existing users, books and publishers tables.
-- =====================================================

USE onlinebookstore;

START TRANSACTION;

-- 1. Create five test customers

INSERT INTO users
(username, password_hash, first_name, last_name, email, phone, shipping_address, role)
VALUES
('ReportTest1', 'NOT_FOR_LOGIN', 'Test1', 'Customer', 'reporttest1@example.com', '01000000001', 'Test Address 1', 'Customer');
SET @u1 = LAST_INSERT_ID();

INSERT INTO users
(username, password_hash, first_name, last_name, email, phone, shipping_address, role)
VALUES
('ReportTest2', 'NOT_FOR_LOGIN', 'Test2', 'Customer', 'reporttest2@example.com', '01000000002', 'Test Address 2', 'Customer');
SET @u2 = LAST_INSERT_ID();

INSERT INTO users
(username, password_hash, first_name, last_name, email, phone, shipping_address, role)
VALUES
('ReportTest3', 'NOT_FOR_LOGIN', 'Test3', 'Customer', 'reporttest3@example.com', '01000000003', 'Test Address 3', 'Customer');
SET @u3 = LAST_INSERT_ID();

INSERT INTO users
(username, password_hash, first_name, last_name, email, phone, shipping_address, role)
VALUES
('ReportTest4', 'NOT_FOR_LOGIN', 'Test4', 'Customer', 'reporttest4@example.com', '01000000004', 'Test Address 4', 'Customer');
SET @u4 = LAST_INSERT_ID();

INSERT INTO users
(username, password_hash, first_name, last_name, email, phone, shipping_address, role)
VALUES
('ReportTest5', 'NOT_FOR_LOGIN', 'Test5', 'Customer', 'reporttest5@example.com', '01000000005', 'Test Address 5', 'Customer');
SET @u5 = LAST_INSERT_ID();


-- 2. Paid customer orders

-- Customer 1: Total = 1890
INSERT INTO customer_orders (user_id, order_date, total_amount, payment_status)
VALUES (@u1, NOW() - INTERVAL 7 DAY, 1890.00, 'Paid');
SET @o1 = LAST_INSERT_ID();

INSERT INTO order_items (order_id, book_id, quantity, unit_price)
VALUES
(@o1, 1, 3, 350.00),
(@o1, 2, 2, 420.00);


-- Customer 2: Total = 1400
INSERT INTO customer_orders (user_id, order_date, total_amount, payment_status)
VALUES (@u2, NOW() - INTERVAL 12 DAY, 1400.00, 'Paid');
SET @o2 = LAST_INSERT_ID();

INSERT INTO order_items (order_id, book_id, quantity, unit_price)
VALUES
(@o2, 1, 2, 350.00),
(@o2, 2, 1, 420.00),
(@o2, 3, 1, 280.00);


-- Customer 3: Total = 1020
INSERT INTO customer_orders (user_id, order_date, total_amount, payment_status)
VALUES (@u3, NOW() - INTERVAL 20 DAY, 1020.00, 'Paid');
SET @o3 = LAST_INSERT_ID();

INSERT INTO order_items (order_id, book_id, quantity, unit_price)
VALUES
(@o3, 4, 4, 190.00),
(@o3, 6, 1, 260.00);


-- Customer 4: Total = 870
INSERT INTO customer_orders (user_id, order_date, total_amount, payment_status)
VALUES (@u4, NOW() - INTERVAL 25 DAY, 870.00, 'Paid');
SET @o4 = LAST_INSERT_ID();

INSERT INTO order_items (order_id, book_id, quantity, unit_price)
VALUES
(@o4, 3, 2, 280.00),
(@o4, 5, 1, 310.00);


-- Customer 5: Total = 970
INSERT INTO customer_orders (user_id, order_date, total_amount, payment_status)
VALUES (@u5, NOW() - INTERVAL 3 DAY, 970.00, 'Paid');
SET @o5 = LAST_INSERT_ID();

INSERT INTO order_items (order_id, book_id, quantity, unit_price)
VALUES
(@o5, 6, 3, 260.00),
(@o5, 4, 1, 190.00);


-- 3. Failed order (to test payment filtering)

INSERT INTO customer_orders (user_id, order_date, total_amount, payment_status)
VALUES (@u5, NOW() - INTERVAL 2 DAY, 3500.00, 'Failed');
SET @o6 = LAST_INSERT_ID();

INSERT INTO order_items (order_id, book_id, quantity, unit_price)
VALUES (@o6, 1, 10, 350.00);


-- 4. Pending publisher orders

INSERT INTO publisher_orders
(book_id, publisher_id, quantity, order_date, status)
VALUES
(1, 1, 20, NOW() - INTERVAL 5 DAY, 'Pending'),
(1, 1, 15, NOW() - INTERVAL 4 DAY, 'Pending'),
(2, 3, 10, NOW() - INTERVAL 3 DAY, 'Pending'),
(3, 2, 25, NOW() - INTERVAL 2 DAY, 'Pending'),
(3, 2, 10, NOW() - INTERVAL 1 DAY, 'Pending');

COMMIT;

-- Expected test data:
-- 5 test customers
-- 5 Paid orders
-- 1 Failed order
-- 12 order items
-- 5 pending publisher orders
