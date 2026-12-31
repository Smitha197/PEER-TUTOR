
<?php

require_once "../config.php";
require_once "../includes/auth.php";

// Only tutors can access this page
requireRole("tutor");

$tutorId = $_SESSION["user_id"];

$error = "";
$success = "";

// Process Accept or Reject action
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $bookingId = filter_input(
        INPUT_POST,
        "booking_id",
        FILTER_VALIDATE_INT
    );

    $newStatus = $_POST["status"] ?? "";

    if (!$bookingId || !in_array(
        $newStatus,
        ["accepted", "rejected"],
        true
    )) {

        $error = "Invalid booking request.";

    } else {

        // Update only this tutor's pending booking
        $stmt = $pdo->prepare("
            UPDATE bookings
            SET status = ?
            WHERE id = ?
              AND tutor_id = ?
              AND status = 'pending'
        ");

        $stmt->execute([
            $newStatus,
            $bookingId,
            $tutorId
        ]);

        if ($stmt->rowCount() > 0) {

            $success = "Booking request " .
                $newStatus . " successfully!";

        } else {

            $error = "Booking not found or already processed.";

        }
    }
}

// Fetch all bookings for this tutor
$stmt = $pdo->prepare("
    SELECT
        b.id,
        b.subject,
        b.session_date,
        b.session_time,
        b.message,
        b.status,
        b.created_at,
        u.name AS student_name,
        u.email AS student_email
    FROM bookings b
    JOIN users u
        ON b.student_id = u.id
    WHERE b.tutor_id = ?
    ORDER BY b.created_at DESC
");

$stmt->execute([$tutorId]);

$bookings = $stmt->fetchAll();

$pageTitle = "Manage Bookings";

require_once "../includes/header.php";

?>

<section class="dashboard-header">

    <h1>Manage Student Bookings</h1>

    <p>
        Review student requests and manage your tutoring sessions.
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


<!-- BOOKING REQUESTS -->

<h2>Student Booking Requests</h2>

<div class="table-container">

    <table>

        <thead>

            <tr>
                <th>Student</th>
                <th>Email</th>
                <th>Subject</th>
                <th>Session Date</th>
                <th>Session Time</th>
                <th>Message</th>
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
                            <?= htmlspecialchars($booking["student_email"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($booking["subject"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($booking["session_date"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                date("h:i A", strtotime($booking["session_time"]))
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $booking["message"] ?: "No message"
                            ) ?>
                        </td>

                        <td>

                            <span class="status <?= htmlspecialchars($booking["status"]) ?>">

                                <?= htmlspecialchars(
                                    ucfirst($booking["status"])
                                ) ?>

                            </span>

                        </td>

                        <td>

                            <?php if ($booking["status"] === "pending"): ?>

                                <form method="POST" style="margin-bottom:8px;">

                                    <input
                                        type="hidden"
                                        name="booking_id"
                                        value="<?= (int)$booking["id"] ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="status"
                                        value="accepted"
                                    >

                                    <button
                                        type="submit"
                                        class="btn btn-success"
                                    >
                                        Accept
                                    </button>

                                </form>


                                <form method="POST">

                                    <input
                                        type="hidden"
                                        name="booking_id"
                                        value="<?= (int)$booking["id"] ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="status"
                                        value="rejected"
                                    >

                                    <button
                                        type="submit"
                                        class="btn btn-danger"
                                    >
                                        Reject
                                    </button>

                                </form>

                            <?php else: ?>

                                <span>Processed</span>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>

                    <td colspan="8">
                        No booking requests received yet.
                    </td>

                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</div>


<div style="margin-top:25px;">

    <a href="dashboard.php" class="btn btn-secondary">
        Back to Dashboard
    </a>

</div>


<?php

require_once "../includes/footer.php";

?>
