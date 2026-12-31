

<?php

require_once "../config.php";
require_once "../includes/auth.php";

requireRole("tutor");

$tutorId = $_SESSION["user_id"];

// Count total booking requests
$stmt = $pdo->prepare(
    "SELECT COUNT(*) FROM bookings WHERE tutor_id = ?"
);
$stmt->execute([$tutorId]);
$total = $stmt->fetchColumn();

// Count pending requests
$stmt = $pdo->prepare(
    "SELECT COUNT(*) FROM bookings
     WHERE tutor_id = ? AND status = 'pending'"
);
$stmt->execute([$tutorId]);
$pending = $stmt->fetchColumn();

// Count accepted requests
$stmt = $pdo->prepare(
    "SELECT COUNT(*) FROM bookings
     WHERE tutor_id = ? AND status = 'accepted'"
);
$stmt->execute([$tutorId]);
$accepted = $stmt->fetchColumn();

// Get all booking requests
$stmt = $pdo->prepare(
    "SELECT b.*, u.name AS student_name, u.email
     FROM bookings b
     JOIN users u ON b.student_id = u.id
     WHERE b.tutor_id = ?
     ORDER BY b.created_at DESC"
);

$stmt->execute([$tutorId]);
$bookings = $stmt->fetchAll();

$pageTitle = "Tutor Dashboard";

require_once "../includes/header.php";

?>

<section class="dashboard-header">

    <h1>
        Welcome, <?= htmlspecialchars($_SESSION["name"]) ?>!
    </h1>

    <p>Manage your tutoring activities and booking requests.</p>

</section>

<h2>Booking Overview</h2>

<section class="card-grid">

    <div class="card stat-card">
        <h3>Total Requests</h3>
        <h2><?= $total ?></h2>
    </div>

    <div class="card stat-card">
        <h3>Pending Requests</h3>
        <h2><?= $pending ?></h2>
    </div>

    <div class="card stat-card">
        <h3>Accepted Requests</h3>
        <h2><?= $accepted ?></h2>
    </div>

</section>
<div class="card">

    <h3>Manage Teaching Subjects</h3>

    <p>
        Select and update the subjects you are available to teach.
    </p>

    <a href="subjects.php" class="btn">
        Select Subjects
    </a>

</div>

<h2 style="margin-top:35px;">
    My Booking Requests
</h2>

<div class="table-container">

<table>

    <thead>
        <tr>
            <th>Student</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>

    <?php if (count($bookings) > 0): ?>

        <?php foreach ($bookings as $booking): ?>

        <tr>

            <td>
                <?= htmlspecialchars($booking["student_name"]) ?>
            </td>

            <td>
                <?= htmlspecialchars($booking["email"]) ?>
            </td>

            <td>
                <?= htmlspecialchars($booking["subject"]) ?>
            </td>

            <td>
                <?= htmlspecialchars($booking["session_date"]) ?>
            </td>

            <td>
                <?= htmlspecialchars($booking["session_time"]) ?>
            </td>

            <td>
                <span class="status <?= htmlspecialchars($booking["status"]) ?>">
                    <?= htmlspecialchars(ucfirst($booking["status"])) ?>
                </span>
            </td>

            <td>

                <?php if ($booking["status"] === "pending"): ?>

                    <form method="POST" action="bookings.php">

                        <input
                            type="hidden"
                            name="booking_id"
                            value="<?= (int)$booking["id"] ?>"
                        >

                        <button
                            type="submit"
                            name="action"
                            value="accept"
                            class="btn btn-success"
                        >
                            Accept
                        </button>

                        <button
                            type="submit"
                            name="action"
                            value="reject"
                            class="btn btn-danger"
                        >
                            Reject
                        </button>

                    </form>

                <?php else: ?>

                    No action available

                <?php endif; ?>

            </td>

        </tr>

        <?php endforeach; ?>

    <?php else: ?>

        <tr>
            <td colspan="7">
                No booking requests received yet.
            </td>
        </tr>

    <?php endif; ?>

    </tbody>

</table>

</div>

<?php

require_once "../includes/footer.php";

?>
