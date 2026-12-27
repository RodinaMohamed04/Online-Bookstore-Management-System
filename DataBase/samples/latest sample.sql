
USE OnlineBookstore;

-- =========================================
-- 1. CLEAN OLD SAMPLE DATA
-- =========================================

SET FOREIGN_KEY_CHECKS = 0;

DELETE FROM Cart_Items;
DELETE FROM Shopping_Carts;
DELETE FROM Order_Status_History;
DELETE FROM Publisher_Orders;
DELETE FROM Order_Items;
DELETE FROM Customer_Orders;
DELETE FROM book_author;
DELETE FROM books;
DELETE FROM author;
DELETE FROM publisher;
DELETE FROM Users;

ALTER TABLE Cart_Items AUTO_INCREMENT = 1;
ALTER TABLE Shopping_Carts AUTO_INCREMENT = 1;
ALTER TABLE Order_Status_History AUTO_INCREMENT = 1;
ALTER TABLE Publisher_Orders AUTO_INCREMENT = 1;
ALTER TABLE Order_Items AUTO_INCREMENT = 1;
ALTER TABLE Customer_Orders AUTO_INCREMENT = 1;
ALTER TABLE book_author AUTO_INCREMENT = 1;
ALTER TABLE books AUTO_INCREMENT = 1;
ALTER TABLE author AUTO_INCREMENT = 1;
ALTER TABLE publisher AUTO_INCREMENT = 1;
ALTER TABLE Users AUTO_INCREMENT = 1;

SET FOREIGN_KEY_CHECKS = 1;


-- =========================================
-- 2. USERS
-- Password for ALL accounts: Test1234!
-- =========================================

INSERT INTO Users
(user_id, username, password_hash, first_name, last_name,
 email, phone, shipping_address, role)
VALUES
(1, 'admin',
 '$2y$12$zwv.E1Q.zccxMRJROBM5uu7s9QsJu1GICzUUwnkf.qKYR7Q2IMBtW',
 'System', 'Admin',
 'admin@bookstore.com', '01000000001',
 'Alexandria, Egypt', 'Admin'),

(2, 'customer1',
 '$2y$12$zwv.E1Q.zccxMRJROBM5uu7s9QsJu1GICzUUwnkf.qKYR7Q2IMBtW',
 'Ahmed', 'Ali',
 'customer1@bookstore.com', '01000000002',
 'Alexandria, Egypt', 'Customer'),

(3, 'customer2',
 '$2y$12$zwv.E1Q.zccxMRJROBM5uu7s9QsJu1GICzUUwnkf.qKYR7Q2IMBtW',
 'Sara', 'Mohamed',
 'customer2@bookstore.com', '01000000003',
 'Cairo, Egypt', 'Customer'),

(4, 'customer3',
 '$2y$12$zwv.E1Q.zccxMRJROBM5uu7s9QsJu1GICzUUwnkf.qKYR7Q2IMBtW',
 'Omar', 'Khaled',
 'customer3@bookstore.com', '01000000004',
 'Giza, Egypt', 'Customer'),

(5, 'customer4',
 '$2y$12$zwv.E1Q.zccxMRJROBM5uu7s9QsJu1GICzUUwnkf.qKYR7Q2IMBtW',
 'Mona', 'Hassan',
 'customer4@bookstore.com', '01000000005',
 'Alexandria, Egypt', 'Customer'),

(6, 'customer5',
 '$2y$12$zwv.E1Q.zccxMRJROBM5uu7s9QsJu1GICzUUwnkf.qKYR7Q2IMBtW',
 'Nour', 'Samir',
 'customer5@bookstore.com', '01000000006',
 'Cairo, Egypt', 'Customer');


-- =========================================
-- 3. PUBLISHERS
-- =========================================

INSERT INTO publisher
(publisher_id, publisher_name, address, telephone)
VALUES
(1, 'Knowledge House', 'Alexandria, Egypt', '01000000011'),
(2, 'Future Publishing', 'Cairo, Egypt', '01000000012'),
(3, 'Academic Press', 'Giza, Egypt', '01000000013');


-- =========================================
-- 4. AUTHORS
-- =========================================

INSERT INTO author (author_id, author_name)
VALUES
(1, 'Ahmed Ali'),
(2, 'Sara Mohamed'),
(3, 'Mona Hassan'),
(4, 'Omar Khaled'),
(5, 'Nour Samir'),
(6, 'Youssef Adel'),
(7, 'Laila Mostafa'),
(8, 'Karim Hany'),
(9, 'Hana Ibrahim'),
(10, 'Mostafa Adel'),
(11, 'Salma Tarek'),
(12, 'Yara Hassan'),
(13, 'Amr Nabil'),
(14, 'Dina Samir'),
(15, 'Khaled Fathy');


-- =========================================
-- 5. BOOKS
-- Three books in every category
-- =========================================

INSERT INTO books
(book_id, ISBN, title, publisher_id, publication_year,
 selling_price, category, stock_quantity, stock_threshold)
VALUES

-- SCIENCE
(1, '9780000000001', 'Introduction to Databases',
 1, 2022, 350.00, 'Science', 20, 5),

(2, '9780000000002', 'Modern Physics',
 3, 2021, 420.00, 'Science', 20, 5),

(3, '9780000000003', 'Artificial Intelligence Basics',
 2, 2024, 390.00, 'Science', 20, 5),

-- ART
(4, '9780000000004', 'Basics of Drawing',
 1, 2020, 190.00, 'Art', 20, 5),

(5, '9780000000005', 'Modern Art',
 2, 2022, 230.00, 'Art', 20, 5),

(6, '9780000000006', 'History of Painting',
 3, 2023, 270.00, 'Art', 20, 5),

-- RELIGION
(7, '9780000000007', 'World Religions',
 3, 2018, 310.00, 'Religion', 20, 5),

(8, '9780000000008', 'Religious Studies',
 1, 2021, 290.00, 'Religion', 20, 5),

(9, '9780000000009', 'Introduction to Philosophy',
 2, 2020, 330.00, 'Religion', 20, 5),

-- HISTORY
(10, '9780000000010', 'A History of Alexandria',
 2, 2019, 280.00, 'History', 20, 5),

(11, '9780000000011', 'Ancient Civilizations',
 1, 2020, 320.00, 'History', 20, 5),

(12, '9780000000012', 'Modern World History',
 3, 2022, 250.00, 'History', 20, 5),

-- GEOGRAPHY
(13, '9780000000013', 'Geography Around Us',
 2, 2023, 260.00, 'Geography', 15, 5),

(14, '9780000000014', 'World Geography',
 1, 2021, 300.00, 'Geography', 20, 5),

(15, '9780000000015', 'Maps and Earth',
 3, 2024, 240.00, 'Geography', 15, 5);


-- =========================================
-- 6. BOOK AUTHOR RELATIONSHIPS
-- Some books have multiple authors
-- =========================================

INSERT INTO book_author (book_id, author_id)
VALUES
(1,1), (1,2),
(2,3),
(3,4), (3,5),
(4,6),
(5,7), (5,8),
(6,9),
(7,10),
(8,11), (8,12),
(9,13),
(10,14),
(11,15),
(12,1), (12,3),
(13,2),
(14,4), (14,6),
(15,5);


-- =========================================
-- 7. CUSTOMER ORDERS
-- All dates are within the last 3 months.
-- All orders are Paid.
-- =========================================

INSERT INTO Customer_Orders
(order_id, user_id, order_date, total_amount, payment_status)
VALUES

(1, 2, DATE_SUB(NOW(), INTERVAL 5 DAY), 945.00, 'Paid'),
(2, 3, DATE_SUB(NOW(), INTERVAL 8 DAY), 840.00, 'Paid'),
(3, 4, DATE_SUB(NOW(), INTERVAL 12 DAY), 390.00, 'Paid'),

(4, 5, DATE_SUB(NOW(), INTERVAL 15 DAY), 684.00, 'Paid'),
(5, 6, DATE_SUB(NOW(), INTERVAL 18 DAY), 460.00, 'Paid'),
(6, 2, DATE_SUB(NOW(), INTERVAL 22 DAY), 270.00, 'Paid'),

(7, 3, DATE_SUB(NOW(), INTERVAL 30 DAY), 837.00, 'Paid'),
(8, 4, DATE_SUB(NOW(), INTERVAL 35 DAY), 580.00, 'Paid'),
(9, 5, DATE_SUB(NOW(), INTERVAL 40 DAY), 330.00, 'Paid'),

(10, 6, DATE_SUB(NOW(), INTERVAL 45 DAY), 1008.00, 'Paid'),
(11, 2, DATE_SUB(NOW(), INTERVAL 50 DAY), 640.00, 'Paid'),
(12, 3, DATE_SUB(NOW(), INTERVAL 55 DAY), 250.00, 'Paid'),

(13, 4, DATE_SUB(NOW(), INTERVAL 60 DAY), 702.00, 'Paid'),
(14, 5, DATE_SUB(NOW(), INTERVAL 65 DAY), 600.00, 'Paid'),
(15, 6, DATE_SUB(NOW(), INTERVAL 70 DAY), 240.00, 'Paid');


-- =========================================
-- 8. ORDER ITEMS
-- Quantities of 3 or more have 10% discount.
-- =========================================

INSERT INTO Order_Items
(order_item_id, order_id, book_id, quantity, unit_price)
VALUES
(1, 1, 1, 3, 350.00),
(2, 2, 2, 2, 420.00),
(3, 3, 3, 1, 390.00),

(4, 4, 4, 4, 190.00),
(5, 5, 5, 2, 230.00),
(6, 6, 6, 1, 270.00),

(7, 7, 7, 3, 310.00),
(8, 8, 8, 2, 290.00),
(9, 9, 9, 1, 330.00),

(10, 10, 10, 4, 280.00),
(11, 11, 11, 2, 320.00),
(12, 12, 12, 1, 250.00),

(13, 13, 13, 3, 260.00),
(14, 14, 14, 2, 300.00),
(15, 15, 15, 1, 240.00);


-- =========================================
-- 9. SHOPPING CART FOR CUSTOMER 1
-- =========================================

INSERT INTO Shopping_Carts
(cart_id, customer_id)
VALUES
(1, 2);

INSERT INTO Cart_Items
(cart_item_id, cart_id, ISBN, quantity)
VALUES
(1, 1, '9780000000001', 2),
(2, 1, '9780000000002', 1);


-- =========================================
-- 10. PUBLISHER ORDERS
-- Three will be confirmed, two remain pending.
-- =========================================

INSERT INTO Publisher_Orders
(publisher_order_id, book_id, publisher_id, quantity,
 order_date, status)
VALUES
(1, 1, 1, 10, DATE_SUB(NOW(), INTERVAL 20 DAY), 'Pending'),
(2, 2, 3, 10, DATE_SUB(NOW(), INTERVAL 15 DAY), 'Pending'),
(3, 3, 2, 10, DATE_SUB(NOW(), INTERVAL 10 DAY), 'Pending'),
(4, 4, 1, 10, DATE_SUB(NOW(), INTERVAL 5 DAY), 'Pending'),
(5, 5, 2, 10, DATE_SUB(NOW(), INTERVAL 2 DAY), 'Pending');


-- =========================================
-- 11. CONFIRM THREE PUBLISHER ORDERS
-- This activates both confirmation and history triggers.
-- =========================================

UPDATE Publisher_Orders
SET status = 'Confirmed'
WHERE publisher_order_id IN (1, 2, 3);

-- End of sample data
