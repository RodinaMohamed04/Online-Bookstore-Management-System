
CREATE DATABASE IF NOT EXISTS OnlineBookstore;
USE OnlineBookstore;

-- one shopping cart for each customer
CREATE TABLE IF NOT EXISTS Shopping_Carts (
    cart_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_cart_customer
        FOREIGN KEY (customer_id)
        REFERENCES Users(user_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
);

-- books inside each shopping cart
CREATE TABLE IF NOT EXISTS Cart_Items (
    cart_item_id INT AUTO_INCREMENT PRIMARY KEY,
    cart_id INT NOT NULL,
    ISBN VARCHAR(20) NOT NULL,
    quantity INT NOT NULL,

    CONSTRAINT fk_cart_items_cart
        FOREIGN KEY (cart_id)
        REFERENCES Shopping_Carts(cart_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_cart_items_book
        FOREIGN KEY (ISBN)
        REFERENCES books(ISBN)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    -- don't repeat a book in 2 rows
    CONSTRAINT uq_cart_book
        UNIQUE (cart_id, ISBN),

    CONSTRAINT chk_cart_quantity
        CHECK (quantity > 0)
);
