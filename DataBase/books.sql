CREATE DATABASE IF NOT EXISTS OnlineBookstore;
USE OnlineBookstore;

CREATE TABLE IF NOT EXISTS books(
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    ISBN VARCHAR(20) NOT NULL UNIQUE,
    title VARCHAR(200) NOT NULL,
    publisher_id INT NOT NULL,
    publication_year INT NOT NULL,
    selling_price DECIMAL(10,2) NOT NULL,
    category ENUM('Science','Art','Religion','History','Geography' ) NOT NULL,
    stock_quantity INT NOT NULL DEFAULT 0,
    stock_treshold INT NOT NULL DEFAULT 5,

    -- foreign key 3ady 
    CONSTRAINT fk_books_publisher
        FOREIGN KEY (publisher_id) REFERENCES Publisher(publisher_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,

    -- constrains 3shan at2kd mn valid values
    CONSTRAINT chk_books_price CHECK (selling_price > 0),
    CONSTRAINT chk_books_stock CHECK (stock_quantity >= 0),
    CONSTRAINT chk_books_threshold CHECK (stock_threshold >= 0),
    CONSTRAINT chk_books_year CHECK (publication_year BETWEEN 1000 AND 2100),

    -- index 3shan improve search w takhod less time
    INDEX idx_books_title (title),
    INDEX idx_books_category (category),
    INDEX idx_books_publisher (publisher_id)
    );
    