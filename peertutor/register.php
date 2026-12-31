
<?php

require_once "config.php";

$pageTitle = "Register";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get form values

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";
    $role = $_POST["role"] ?? "";
    $phone = trim($_POST["phone"] ?? "");

    // Validate input

    if (
        $name === "" ||
        $email === "" ||
        $password === "" ||
        $confirmPassword === "" ||
        $role === ""
    ) {

        $error = "All fields are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif (strlen($password) < 8) {

        $error = "Password must contain at least 8 characters.";

    } elseif ($password !== $confirmPassword) {

        $error = "Passwords do not match.";

    } elseif (!in_array($role, ["student", "tutor"], true)) {

        $error = "Please select a valid account type.";

    } else {

        try {

            // Check whether email already exists

            $check = $pdo->prepare(
                "SELECT id FROM users WHERE email = ?"
            );

            $check->execute([$email]);

            if ($check->fetch()) {

                $error = "This email is already registered.";

            } else {

                // Securely hash password

                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Start database transaction

                $pdo->beginTransaction();

                // Insert user

                $stmt = $pdo->prepare(
               "INSERT INTO users
    (name, email, password, role, phone)
    VALUES (?, ?, ?, ?, ?)"
);

                $stmt->execute([
    $name,
    $email,
    $hashedPassword,
    $role,
    $phone
]);

                $userId = $pdo->lastInsertId();

                // Create tutor profile if user is a tutor

                if ($role === "tutor") {

                    $profile = $pdo->prepare(
                        "INSERT INTO tutor_profiles
                        (user_id, bio, qualification, rate)
                        VALUES (?, ?, ?, ?)"
                    );

                    $profile->execute([
                        $userId,
                        "New PeerTutor tutor",
                        "Not specified",
                        0
                    ]);

                }

                // Complete transaction

                $pdo->commit();

                $success = "Registration successful! You can now log in.";

            }

        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log($e->getMessage());

            $error = "Registration failed. Please try again.";

        }

    }

}

require_once "includes/header.php";

?>

<div class="form-container">

    <h2 style="text-align:center;">
        Create Your Account
    </h2>

    <p style="text-align:center; margin-bottom:20px;">
        Join the PeerTutor learning community.
    </p>

    <?php if ($error !== ""): ?>

        <div class="alert error">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>


    <?php if ($success !== ""): ?>

        <div class="alert success">
            <?= htmlspecialchars($success) ?>

            <p>
                <a href="login.php">
                    Go to Login
                </a>
            </p>
        </div>

    <?php endif; ?>


    <form method="POST" action="">

        <div class="form-group">

            <label>Full Name</label>

            <input
                type="text"
                name="name"
                value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                maxlength="100"
                required
            >

        </div>


        <div class="form-group">

            <label>Email Address</label>

            <input
                type="email"
                name="email"
                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                maxlength="150"
                required
            >

        </div>


        <div class="form-group">

            <label>Password</label>

            <input
                type="password"
                name="password"
                minlength="8"
                required
            >

        </div>


        <div class="form-group">

            <label>Confirm Password</label>

            <input
                type="password"
                name="confirm_password"
                minlength="8"
                required
            >

        </div>


        <div class="form-group">

            <label>Register As</label>

            <select name="role" required>

                <option value="">
                    Select Account Type
                </option>

                <option value="student">
                    Student
                </option>

                <option value="tutor">
                    Tutor
                </option>

            </select>

        </div>
        <div class="form-group">

    <label>Phone Number</label>

    <input
        type="tel"
        name="phone"
        placeholder="Enter your phone number"
        maxlength="20"
    >

</div>


        <button type="submit" class="btn">
            Register
        </button>

    </form>


    <p style="text-align:center; margin-top:20px;">

        Already have an account?

        <a href="login.php" style="color:#3478e5;">
            Login Here
        </a>

    </p>

</div>


<?php

require_once "includes/footer.php";

?>
