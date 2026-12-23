<?php

// Start the session if it has not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// Detect the App folder path automatically
$script_name = str_replace("\\", "/", $_SERVER["SCRIPT_NAME"]);

$app_marker = "/App/";
$app_position = strpos($script_name, $app_marker);

if ($app_position !== false) {
    $app_base = substr(
        $script_name,
        0,
        $app_position + strlen("/App")
    );
} else {
    $app_base = "/App";
}

// Check if the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: " . $app_base . "/Authentication/login.php");
    exit();
}

// Check if the page requires a specific role
if (isset($required_role) && $_SESSION["role"] !== $required_role) {
    header("Location: " . $app_base . "/index.php");
    exit();
}

?>


<?php