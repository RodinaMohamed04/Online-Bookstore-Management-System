    -- trigger dh elly by5ly code y7sl automatically lma event mo3yn y7sl

    -- this makes SQL yfhm en semi colon inside the code msh a5r el trigger
    DELIMITER //
    DROP TRIGGER IF EXISTS stop_negative_stock;
    CREATE trigger stop_negative_stock
    BEFORE UPDATE ON books
    for each row 
    begin
        IF new.stock_quantity < 0 then 
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = "STOCK QUANTITY CANNOT BE NEGATIVE";
        END IF;
    END //

    DELIMITER;


    DELIMITER //
    DROP TRIGGER IF EXISTS create_publisher_order;
    CREATE trigger CREATE_PUBLISHER_ORDER
    -- b3d el update 3shan dh by3tmd 3la el value b3d el update 
    AFTER UPDATE ON books
    for each row 
    begin
    -- lw el order dh hwa elsabab fe en el stock y2l 3n el threshold
        IF OLD.stock_quantity >= OLD.stock_threshold
        AND NEW.stock_quantity < NEW.stock_threshold THEN
            INSERT INTO Publisher_Orders
                (book_id, publisher_id, quantity, order_date, status)
            VALUES
            -- hytlb ll book dh 10 copies 3shan ykon fe el stock 
                (NEW.book_id, NEW.publisher_id, 10, CURRENT_TIMESTAMP, 'Pending');
        END IF;
    END //

    DELIMITER;
