USE OnlineBookstore;
-- for making triggering easier in application 
DROP TRIGGER IF EXISTS after_publisher_order_confirm;
-- bn8ir el 3lama ; 3la 4an trigger fyha // hya el nhaya msh ;
DELIMITER //

CREATE TRIGGER after_publisher_order_confirm
AFTER UPDATE ON Publisher_Orders
FOR EACH ROW
BEGIN
    IF OLD.status = 'Pending' AND NEW.status = 'Confirmed' THEN

        UPDATE books
        SET stock_quantity = stock_quantity + NEW.quantity
        WHERE book_id = NEW.book_id;

    END IF;
END //

DELIMITER ;
