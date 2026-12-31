
<?php

require_once "config.php";
require_once "includes/auth.php";

$pageTitle = "Login";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get login details

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {

        $error = "Please enter your email and password.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        // Find user by email

        $stmt = $pdo->prepare(
            "SELECT id, name, email, password, role, status
             FROM users
             WHERE email = ?"
        );

        $stmt->execute([$email]);

        $user = $stmt->fetch();

        // Verify password and account status

        if (!$user || !password_verify($password, $user["password"])) {

            $error = "Invalid email or password.";

        } elseif ($user["status"] !== "active") {

            $error = "Your account is disabled. Contact the administrator.";

        } else {

            // Prevent session fixation

            session_regenerate_id(true);

            // Store user information in session

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["name"] = $user["name"];
            $_SESSION["email"] = $user["email"];
            $_SESSION["role"] = $user["role"];

            // Redirect according to user role

            redirectByRole();

        }

    }

}

require_once "includes/header.php";

?>

<div class="form-container">

    <h2 style="text-align:center;">
        Welcome Back!
    </h2>

    <p style="text-align:center; margin-bottom:20px;">
        Login to your PeerTutor account.
    </p>

    <?php if ($error !== ""): ?>

        <div class="alert error">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>


    <form method="POST" action="">

        <div class="form-group">

            <label>Email Address</label>

            <input
                type="email"
                name="email"
                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                required
            >

        </div>


        <div class="form-group">

            <label>Password</label>

            <input
                type="password"
                name="password"
                required
            >

        </div>


        <button type="submit" class="btn">
            Login
        </button>

    </form>


    <p style="text-align:center; margin-top:20px;">

        Don't have an account?

        <a href="register.php" style="color:#3478e5;">
            Register Here
        </a>

    </p>

</div>


<?php

require_once "includes/footer.php";

?>
