USE OnlineBookstore;

CREATE TABLE IF NOT EXISTS Order_Status_History (
    history_id INT AUTO_INCREMENT PRIMARY KEY,
    publisher_order_id INT NOT NULL,
    old_status ENUM('Pending', 'Confirmed') NOT NULL,
    new_status ENUM('Pending', 'Confirmed') NOT NULL,
    changed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_history_publisher_order
        FOREIGN KEY (publisher_order_id)
        REFERENCES Publisher_Orders(publisher_order_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
);
-- for enhancement and making the application easier
DROP TRIGGER IF EXISTS log_publisher_order_status;

DELIMITER //

CREATE TRIGGER log_publisher_order_status
AFTER UPDATE ON Publisher_Orders
FOR EACH ROW
BEGIN
    IF OLD.status <> NEW.status THEN
        INSERT INTO Order_Status_History
            (publisher_order_id, old_status, new_status, changed_at)
        VALUES
            (NEW.publisher_order_id, OLD.status, NEW.status, CURRENT_TIMESTAMP);
    END IF;
END //

DELIMITER ;