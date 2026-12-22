CREATE DATABASE IF NOT EXISTS OnlineBookstore;
USE OnlineBookstore;

CREATE TABLE IF NOT EXISTS publisher(
    publisher_id INT AUTO_INCREMENT PRIMARY KEY,
    publisher_name varchar(150) NOT NULL,
    address varchar(250) NOT NULL,
    telephone varchar(11) NOT NULL
);
