<?php

session_start();

// Remove all session variables
session_unset();

// Destroy the session
session_destroy();

// Redirect to login page
header("Location: login.php");
exit();

// me7tagin norbot en elcart ttmsa7 abl ma anhy elseeion "member 4"

?>
