
<?php

require_once "config.php";
require_once "includes/auth.php";

// Only students can submit feedback
requireRole("student");

$studentId = $_SESSION["user_id"];

$error = "";
$success = "";

// Process feedback form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $bookingId = filter_input(
        INPUT_POST,
        "booking_id",
        FILTER_VALIDATE_INT
    );

    $rating = filter_input(
        INPUT_POST,
        "rating",
        FILTER_VALIDATE_INT
    );

    $comment = trim($_POST["comment"] ?? "");

    if (!$bookingId || !$rating || $rating < 1 || $rating > 5) {

        $error = "Please select a valid booking and rating.";

    } elseif (strlen($comment) > 2000) {

        $error = "Feedback must not exceed 2000 characters.";

    } else {

        // Verify booking belongs to student and is accepted
        $stmt = $pdo->prepare("
            SELECT id, tutor_id
            FROM bookings
            WHERE id = ?
              AND student_id = ?
              AND status = 'accepted'
        ");

        $stmt->execute([
            $bookingId,
            $studentId
        ]);

        $booking = $stmt->fetch();

        if (!$booking) {

            $error = "Invalid booking or booking is not accepted.";

        } else {

            try {

                // Insert feedback
                $stmt = $pdo->prepare("
                    INSERT INTO feedback
                    (
                        booking_id,
                        student_id,
                        tutor_id,
                        rating,
                        comment
                    )
                    VALUES (?, ?, ?, ?, ?)
                ");

                $stmt->execute([
                    $bookingId,
                    $studentId,
                    $booking["tutor_id"],
                    $rating,
                    $comment
                ]);

                $success = "Thank you! Your feedback has been submitted.";

            } catch (PDOException $e) {

                if ($e->getCode() === "23000") {

                    $error = "You have already submitted feedback for this booking.";

                } else {

                    error_log($e->getMessage());

                    $error = "Unable to submit feedback. Please try again.";
                }
            }
        }
    }
}


// Fetch accepted bookings without feedback
$stmt = $pdo->prepare("
    SELECT
        b.id,
        b.subject,
        b.session_date,
        u.name AS tutor_name
    FROM bookings b
    JOIN users u
        ON b.tutor_id = u.id
    LEFT JOIN feedback f
        ON b.id = f.booking_id
    WHERE b.student_id = ?
      AND b.status = 'accepted'
      AND f.id IS NULL
    ORDER BY b.session_date DESC
");

$stmt->execute([$studentId]);

$availableBookings = $stmt->fetchAll();

$pageTitle = "Tutor Feedback";

require_once "includes/header.php";

?>

<section class="dashboard-header">

    <h1>Rate Your Tutor</h1>

    <p>
        Share your learning experience and help other students.
    </p>

</section>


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


<div class="form-container">

    <div class="card">

        <h2>Submit Feedback</h2>

        <?php if (count($availableBookings) > 0): ?>

            <form method="POST">

                <div class="form-group">

                    <label for="booking_id">
                        Select Accepted Booking
                    </label>

                    <select
                        name="booking_id"
                        id="booking_id"
                        required
                    >

                        <option value="">
                            Choose a session
                        </option>

                        <?php foreach ($availableBookings as $booking): ?>

                            <option value="<?= (int)$booking["id"] ?>">

                                <?= htmlspecialchars($booking["tutor_name"]) ?>

                                -

                                <?= htmlspecialchars($booking["subject"]) ?>

                                -

                                <?= htmlspecialchars($booking["session_date"]) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="form-group">

                    <label for="rating">
                        Select Rating
                    </label>

                    <select
                        name="rating"
                        id="rating"
                        required
                    >

                        <option value="">
                            Choose rating
                        </option>

                        <option value="5">5 - Excellent</option>

                        <option value="4">4 - Very Good</option>

                        <option value="3">3 - Good</option>

                        <option value="2">2 - Average</option>

                        <option value="1">1 - Poor</option>

                    </select>

                </div>


                <div class="form-group">

                    <label for="comment">
                        Write Your Feedback
                    </label>

                    <textarea
                        name="comment"
                        id="comment"
                        rows="5"
                        maxlength="2000"
                        placeholder="Describe your learning experience..."
                    ></textarea>

                </div>


                <button type="submit" class="btn">
                    Submit Feedback
                </button>

            </form>

        <?php else: ?>

            <div class="alert info">

                No accepted bookings are currently available
                for feedback, or you have already reviewed them.

            </div>

        <?php endif; ?>

    </div>

</div>


<?php

require_once "includes/footer.php";

?>
