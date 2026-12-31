
<?php

require_once "config.php";

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($name === "" || $email === "" || $password === "") {

        $error = "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif (strlen($password) < 8) {

        $error = "Password must contain at least 8 characters.";

    } else {

        // Check whether an admin already exists
        $stmt = $pdo->query("
            SELECT COUNT(*)
            FROM users
            WHERE role = 'admin'
        ");

        $adminExists = $stmt->fetchColumn();

        if ($adminExists > 0) {

            $error = "An admin account already exists. Remove this setup file.";

        } else {

            // Check duplicate email
            $stmt = $pdo->prepare("
                SELECT id
                FROM users
                WHERE email = ?
            ");

            $stmt->execute([$email]);

            if ($stmt->fetch()) {

                $error = "This email is already registered.";

            } else {

                // Securely hash the password
                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Insert admin account
                $stmt = $pdo->prepare("
                    INSERT INTO users
                    (name, email, password, role, status)
                    VALUES (?, ?, ?, 'admin', 'active')
                ");

                $stmt->execute([
                    $name,
                    $email,
                    $hashedPassword
                ]);

                $message = "Administrator account created successfully!";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create PeerTutor Admin</title>

    <link rel="stylesheet" href="assets/style.css">

</head>

<body>

<main class="container">

    <div class="form-container">

        <div class="card">

            <h1>Create Admin Account</h1>

            <p>
                Create the first administrator account for PeerTutor.
            </p>


            <?php if ($error): ?>

                <div class="alert error">
                    <?= htmlspecialchars($error) ?>
                </div>

            <?php endif; ?>


            <?php if ($message): ?>

                <div class="alert success">
                    <?= htmlspecialchars($message) ?>
                </div>

                <a href="login.php" class="btn">
                    Go to Login
                </a>

            <?php else: ?>

                <form method="POST">

                    <div class="form-group">

                        <label>Admin Name</label>

                        <input
                            type="text"
                            name="name"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>Admin Email</label>

                        <input
                            type="email"
                            name="email"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>Admin Password</label>

                        <input
                            type="password"
                            name="password"
                            minlength="8"
                            required
                        >

                    </div>


                    <button type="submit" class="btn">
                        Create Admin
                    </button>

                </form>

            <?php endif; ?>

        </div>

    </div>

</main>

</body>

</html>
