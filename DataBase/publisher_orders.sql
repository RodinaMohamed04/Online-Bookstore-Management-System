
USE OnlineBookstore;

CREATE TABLE IF NOT EXISTS Publisher_Orders (
    publisher_order_id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    publisher_id INT NOT NULL,
    quantity INT NOT NULL,
    order_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Pending', 'Confirmed') NOT NULL DEFAULT 'Pending',

    CONSTRAINT chk_publisher_orders_quantity
        CHECK (quantity > 0),

    CONSTRAINT fk_publisher_orders_book
        FOREIGN KEY (book_id)
        REFERENCES books(book_id)
        -- en lw pk at8ir fk tt8ir tlk2y 
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT fk_publisher_orders_publisher
        FOREIGN KEY (publisher_id)
        REFERENCES publisher(publisher_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);
