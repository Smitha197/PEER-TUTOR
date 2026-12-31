
<?php

require_once "includes/auth.php";

// Remove all session variables

$_SESSION = [];

// Get current session cookie settings

if (ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    // Expire the session cookie

    setcookie(
        session_name(),
        "",
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );

}

// Destroy the session

session_destroy();

// Redirect user to homepage

header("Location: index.php");
exit();

?>
