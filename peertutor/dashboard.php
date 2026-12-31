
<?php

require_once "includes/auth.php";

// Check whether the user is logged in

requireLogin();

// Redirect according to role

redirectByRole();

?>
