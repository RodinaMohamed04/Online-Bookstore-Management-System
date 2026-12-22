
INSERT INTO Users (
    username,
    password_hash,
    first_name,
    last_name,
    email,
    phone,
    shipping_address,
    role
)
VALUES
(
    'admin',
    '$2y$10$zw7KN3xV4Ra7P1X.sV/JUeIU4IXcQ50KdS3rCIT3.wHwonNanppsK',
    'System',
    'Admin',
    'admin@bookstore.com',
    '01000000000',
    'Alexandria, Egypt',
    'Admin'
),
(
    'customer1',
    '$2y$10$1dUdZz679815E8omjU0.le4OtRReNP.qPt6LY.wTT03397xekuD2m',
    'Test',
    'Customer',
    'customer1@bookstore.com',
    '01100000000',
    'Alexandria, Egypt',
    'Customer'
);
