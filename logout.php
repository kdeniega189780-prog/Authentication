
<?php
session_start();

// Destroy session data
$_SESSION = [];
session_destroy();

// Expire the cookie
if (isset($_COOKIE['name'])) {
    setcookie('name', '', time() - 3600, "/");
}

// Redirect to login page
header("Location: form.php");
exit();
?>