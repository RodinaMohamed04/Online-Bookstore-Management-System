USE OnlineBookstore;

DROP TRIGGER IF EXISTS stop_negative_stock;
DROP TRIGGER IF EXISTS create_publisher_order;

DELIMITER //

CREATE TRIGGER stop_negative_stock
BEFORE UPDATE ON books
FOR EACH ROW
BEGIN
    IF NEW.stock_quantity < 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'STOCK QUANTITY CANNOT BE NEGATIVE';
    END IF;
END //

CREATE TRIGGER create_publisher_order
AFTER UPDATE ON books
FOR EACH ROW
BEGIN
    IF OLD.stock_quantity >= OLD.stock_threshold
       AND NEW.stock_quantity < NEW.stock_threshold THEN

        INSERT INTO Publisher_Orders
            (book_id, publisher_id, quantity, order_date, status)
        VALUES
            (NEW.book_id, NEW.publisher_id, 10, CURRENT_TIMESTAMP, 'Pending');

    END IF;
END //

DELIMITER ;