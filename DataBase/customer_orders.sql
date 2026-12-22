
USE OnlineBookstore;

CREATE TABLE IF NOT EXISTS Customer_Orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    payment_status ENUM('Paid', 'Failed') NOT NULL DEFAULT 'Paid',

    CONSTRAINT chk_customer_orders_total
        CHECK (total_amount >= 0),

    CONSTRAINT fk_customer_orders_user
        FOREIGN KEY (user_id)
        REFERENCES Users(user_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);
