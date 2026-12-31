
<?php

require_once "../config.php";
require_once "../includes/auth.php";

// Allow only students

requireRole("student");

$userId = $_SESSION["user_id"];

// Get total bookings

$stmt = $pdo->prepare(
    "SELECT COUNT(*) FROM bookings WHERE student_id = ?"
);

$stmt->execute([$userId]);

$totalBookings = $stmt->fetchColumn();


// Get pending bookings

$stmt = $pdo->prepare(
    "SELECT COUNT(*) FROM bookings
     WHERE student_id = ? AND status = 'pending'"
);

$stmt->execute([$userId]);

$pendingBookings = $stmt->fetchColumn();


// Get accepted bookings

$stmt = $pdo->prepare(
    "SELECT COUNT(*) FROM bookings
     WHERE student_id = ? AND status = 'accepted'"
);

$stmt->execute([$userId]);

$acceptedBookings = $stmt->fetchColumn();


// Get recent bookings with tutor names

$stmt = $pdo->prepare(
    "SELECT b.*, u.name AS tutor_name
     FROM bookings b
     JOIN users u ON b.tutor_id = u.id
     WHERE b.student_id = ?
     ORDER BY b.created_at DESC
     LIMIT 5"
);

$stmt->execute([$userId]);

$recentBookings = $stmt->fetchAll();

$pageTitle = "Student Dashboard";

require_once "../includes/header.php";

?>

<!-- DASHBOARD HEADER -->

<section class="dashboard-header">

    <h1>
        Welcome, <?= htmlspecialchars($_SESSION["name"]) ?>!
    </h1>

    <p>
        Manage your learning journey with PeerTutor.
    </p>

</section>


<!-- STATISTICS -->

<h2>My Learning Overview</h2>

<section class="card-grid">

    <div class="card stat-card">

        <h3>Total Bookings</h3>

        <h2><?= $totalBookings ?></h2>

    </div>


    <div class="card stat-card">

        <h3>Pending Bookings</h3>

        <h2><?= $pendingBookings ?></h2>

    </div>


    <div class="card stat-card">

        <h3>Accepted Bookings</h3>

        <h2><?= $acceptedBookings ?></h2>

    </div>

</section>


<!-- QUICK ACTIONS -->

<h2 style="margin-top:35px;">
    Quick Actions
</h2>

<section class="card-grid">

    <div class="card">

        <h3>Find Tutors</h3>

        <p>
            Search for tutors based on your
            preferred subject.
        </p>

        <a href="../tutors.php" class="btn">
            Search Tutors
        </a>

    </div>


    <div class="card">

        <h3>My Bookings</h3>

        <p>
            Check your tutoring session requests
            and booking status.
        </p>

        <a href="../my_bookings.php" class="btn">
            View Bookings
        </a>

    </div>
<div class="card">

    <h3>Give Feedback</h3>

    <p>
        Rate your tutor and share your learning experience.
    </p>

    <a href="../feedback.php" class="btn">
        Submit Feedback
    </a>

</div>
</section>


<!-- RECENT BOOKINGS -->

<h2 style="margin-top:35px;">
    Recent Bookings
</h2>

<div class="table-container">

    <table>

        <thead>

            <tr>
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

                    <td colspan="4">
                        No bookings found. Start by finding a tutor!
                    </td>

                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</div>


<?php

require_once "../includes/footer.php";

?>
