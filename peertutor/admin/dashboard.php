
<?php

require_once "../config.php";
require_once "../includes/auth.php";

// Only administrators can access this page
requireRole("admin");

$adminId = $_SESSION["user_id"];

$error = "";
$success = "";

// Handle user activation and deactivation
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $userId = filter_input(
        INPUT_POST,
        "user_id",
        FILTER_VALIDATE_INT
    );

    $newStatus = $_POST["status"] ?? "";

    if (!$userId || !in_array(
        $newStatus,
        ["active", "disabled"],
        true
    )) {

        $error = "Invalid user management request.";

    } elseif ($userId === $adminId) {

        $error = "You cannot change your own account status.";

    } else {

        // Only manage student and tutor accounts
        $stmt = $pdo->prepare("
            UPDATE users
            SET status = ?
            WHERE id = ?
              AND role IN ('student', 'tutor')
        ");

        $stmt->execute([
            $newStatus,
            $userId
        ]);

        if ($stmt->rowCount() > 0) {

            $success = "User account updated successfully.";

        } else {

            $error = "User not found or status was not changed.";

        }
    }
}


// Total users
$stmt = $pdo->query("
    SELECT COUNT(*)
    FROM users
");

$totalUsers = $stmt->fetchColumn();


// Total students
$stmt = $pdo->query("
    SELECT COUNT(*)
    FROM users
    WHERE role = 'student'
");

$totalStudents = $stmt->fetchColumn();


// Total tutors
$stmt = $pdo->query("
    SELECT COUNT(*)
    FROM users
    WHERE role = 'tutor'
");

$totalTutors = $stmt->fetchColumn();


// Total bookings
$stmt = $pdo->query("
    SELECT COUNT(*)
    FROM bookings
");

$totalBookings = $stmt->fetchColumn();


// Pending bookings
$stmt = $pdo->query("
    SELECT COUNT(*)
    FROM bookings
    WHERE status = 'pending'
");

$pendingBookings = $stmt->fetchColumn();


// Fetch all users
$stmt = $pdo->query("
    SELECT
        id,
        name,
        email,
        role,
        status,
        created_at
    FROM users
    ORDER BY created_at DESC
");

$users = $stmt->fetchAll();


// Fetch recent bookings
$stmt = $pdo->query("
    SELECT
        b.id,
        b.subject,
        b.session_date,
        b.status,
        student.name AS student_name,
        tutor.name AS tutor_name
    FROM bookings b
    JOIN users student
        ON b.student_id = student.id
    JOIN users tutor
        ON b.tutor_id = tutor.id
    ORDER BY b.created_at DESC
    LIMIT 10
");

$recentBookings = $stmt->fetchAll();

$pageTitle = "Admin Dashboard";

require_once "../includes/header.php";

?>

<!-- DASHBOARD HEADER -->

<section class="dashboard-header">

    <h1>
        Welcome, <?= htmlspecialchars($_SESSION["name"]) ?>!
    </h1>

    <p>
        Manage users and monitor the PeerTutor platform.
    </p>

</section>


<!-- SUCCESS AND ERROR MESSAGES -->

<?php if ($success): ?>

    <div class="alert success">
        <?= htmlspecialchars($success) ?>
    </div>

<?php endif; ?>


<?php if ($error): ?>

    <div class="alert error">
        <?= htmlspecialchars($error) ?>
    </div>

<?php endif; ?>


<!-- PLATFORM STATISTICS -->

<h2>Platform Overview</h2>

<section class="card-grid">

    <div class="card stat-card">

        <h3>Total Users</h3>

        <h2><?= $totalUsers ?></h2>

    </div>


    <div class="card stat-card">

        <h3>Total Students</h3>

        <h2><?= $totalStudents ?></h2>

    </div>


    <div class="card stat-card">

        <h3>Total Tutors</h3>

        <h2><?= $totalTutors ?></h2>

    </div>


    <div class="card stat-card">

        <h3>Total Bookings</h3>

        <h2><?= $totalBookings ?></h2>

    </div>


    <div class="card stat-card">

        <h3>Pending Bookings</h3>

        <h2><?= $pendingBookings ?></h2>

    </div>

</section>


<!-- USER MANAGEMENT -->

<h2 style="margin-top:35px;">
    Manage Users
</h2>

<div class="table-container">

    <table>

        <thead>

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Registered On</th>
                <th>Action</th>
            </tr>

        </thead>

        <tbody>

            <?php if (count($users) > 0): ?>

                <?php foreach ($users as $user): ?>

                    <tr>

                        <td>
                            <?= (int)$user["id"] ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($user["name"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($user["email"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(ucfirst($user["role"])) ?>
                        </td>

                        <td>

                            <span class="status <?= $user["status"] === "active" ? "accepted" : "rejected" ?>">

                                <?= htmlspecialchars(ucfirst($user["status"])) ?>

                            </span>

                        </td>

                        <td>
                            <?= htmlspecialchars($user["created_at"]) ?>
                        </td>

                        <td>

                            <?php if (
                                in_array($user["role"], ["student", "tutor"], true)
                            ): ?>

                                <form method="POST">

                                    <input
                                        type="hidden"
                                        name="user_id"
                                        value="<?= (int)$user["id"] ?>"
                                    >

                                    <?php if ($user["status"] === "active"): ?>

                                        <input
                                            type="hidden"
                                            name="status"
                                            value="disabled"
                                        >

                                        <button
                                            type="submit"
                                            class="btn btn-danger"
                                        >
                                            Disable
                                        </button>

                                    <?php else: ?>

                                        <input
                                            type="hidden"
                                            name="status"
                                            value="active"
                                        >

                                        <button
                                            type="submit"
                                            class="btn btn-success"
                                        >
                                            Activate
                                        </button>

                                    <?php endif; ?>

                                </form>

                            <?php else: ?>

                                <span>Admin account</span>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7">No users found.</td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</div>


<!-- RECENT BOOKINGS -->

<h2 style="margin-top:35px;">
    Recent Platform Bookings
</h2>

<div class="table-container">

    <table>

        <thead>

            <tr>
                <th>Booking ID</th>
                <th>Student</th>
                <th>Tutor</th>
                <th>Subject</th>
                <th>Date</th>
                <th>Status</th>
            </tr>

        </thead>

        <tbody>

            <?php if (count($recentBookings) > 0): ?>

                <?php foreach ($recentBookings as $booking): ?>

                    <tr>

                        <td>
                            <?= (int)$booking["id"] ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($booking["student_name"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($booking["tutor_name"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($booking["subject"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($booking["session_date"]) ?>
                        </td>

                        <td>

                            <span class="status <?= htmlspecialchars($booking["status"]) ?>">

                                <?= htmlspecialchars(ucfirst($booking["status"])) ?>

                            </span>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="6">No bookings found.</td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</div>


<?php

require_once "../includes/footer.php";

?>
