
<?php

// Database connection details

$host = "localhost";
$dbname = "peertutor";
$username = "root";
$password = "";

try {

    // Establish database connection using PDO

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    // Enable database error reporting

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    // Fetch database results as associative arrays

    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

    // Disable emulated prepared statements

    $pdo->setAttribute(
        PDO::ATTR_EMULATE_PREPARES,
        false
    );

} catch (PDOException $e) {

    // Display a database connection error

    error_log($e->getMessage());

    die("Database connection failed. Please check your XAMPP settings.");

}

?>
