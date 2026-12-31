
<?php

require_once __DIR__ . "/auth.php";

// Get current page title
$pageTitle = $pageTitle ?? "PeerTutor";

// Get current user role
$role = $_SESSION['role'] ?? null;

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($pageTitle) ?> | PeerTutor
    </title>

    <link rel="stylesheet" href="/PeerTutor/assets/style.css">

</head>

<body>

<header class="navbar">

    <div class="nav-container">

        <a href="/PeerTutor/index.php" class="logo">
            Peer<span>Tutor</span>
        </a>

        <nav class="nav-links">

            <a href="/PeerTutor/index.php">Home</a>

            <a href="/PeerTutor/tutors.php">Find Tutors</a>

            <?php if (!isLoggedIn()): ?>

                <a href="/PeerTutor/login.php">Login</a>

                <a href="/PeerTutor/register.php" class="nav-button">
                    Register
                </a>

            <?php else: ?>

                <?php if ($role === 'student'): ?>

                    <a href="/PeerTutor/student/dashboard.php">
                        Dashboard
                    </a>

                <?php elseif ($role === 'tutor'): ?>

                    <a href="/PeerTutor/tutor/dashboard.php">
                        Dashboard
                    </a>

                <?php elseif ($role === 'admin'): ?>

                    <a href="/PeerTutor/admin/dashboard.php">
                        Admin
                    </a>

                <?php endif; ?>

                <a href="/PeerTutor/logout.php" class="nav-button">
                    Logout
                </a>

            <?php endif; ?>

        </nav>

    </div>

</header>

<main class="container">
