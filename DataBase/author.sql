CREATE DATABASE IF NOT EXISTS OnlineBookstore;
USE OnlineBookstore;

CREATE TABLE IF NOT EXISTS author(
    author_id INT AUTO_INCREMENT PRIMARY KEY,
    author_name varchar(150) NOT NULL
);


-- book_author 3shan y allow multi variable author 
CREATE TABLE IF NOT EXISTS book_author(
    book_id INT NOT NULL,
    author_id INT NOT NULL,
    PRIMARY KEY(book_id,author_id),

    -- foreign keyyysss
    CONSTRAINT fk_bookauthors_book
        FOREIGN KEY (book_id) REFERENCES Books(book_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_bookauthors_author
        FOREIGN KEY (author_id) REFERENCES Authors(author_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    
    -- index 3shan search bardo
    INDEX idx_bookauthors_author (author_id)
);