
<?php

echo "Admin Hash:<br>";
echo password_hash("Admin@123", PASSWORD_DEFAULT);

echo "<br><br>";

echo "Customer Hash:<br>";
echo password_hash("Customer@123", PASSWORD_DEFAULT);

?>
