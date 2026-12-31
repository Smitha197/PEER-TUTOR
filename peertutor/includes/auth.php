
<?php

// Start a secure session if one is not already active

if (session_status() === PHP_SESSION_NONE) {

    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']),
        'samesite' => 'Lax'
    ]);

    session_start();
}

// Check whether the user is logged in

function isLoggedIn() {

    return isset($_SESSION['user_id']);

}

// Check whether the logged-in user has a specific role

function hasRole($role) {

    return isLoggedIn()
        && isset($_SESSION['role'])
        && $_SESSION['role'] === $role;

}

// Protect pages from users who are not logged in

function requireLogin() {

    if (!isLoggedIn()) {

        header("Location: /PeerTutor/login.php");
        exit();

    }

}

// Protect pages according to user role

function requireRole($role) {

    requireLogin();

    if (!hasRole($role)) {

        http_response_code(403);

        die("Access Denied! You are not authorized to access this page.");

    }

}

// Redirect users to their respective dashboards

function redirectByRole() {

    if (!isLoggedIn()) {
        header("Location: /PeerTutor/login.php");
        exit();
    }

    switch ($_SESSION['role']) {

        case 'student':

            header("Location: /PeerTutor/student/dashboard.php");
            exit();

        case 'tutor':

            header("Location: /PeerTutor/tutor/dashboard.php");
            exit();

        case 'admin':

            header("Location: /PeerTutor/admin/dashboard.php");
            exit();

        default:

            session_unset();
            session_destroy();

            header("Location: /PeerTutor/login.php");
            exit();

    }

}

?>
