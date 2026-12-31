
<?php

require_once "config.php";
require_once "includes/auth.php";

// Only students can book tutors
requireRole("student");

$studentId = $_SESSION["user_id"];

$error = "";
$success = "";

// Get tutor ID from URL
$tutorId = filter_input(INPUT_GET, "tutor_id", FILTER_VALIDATE_INT);

if (!$tutorId) {
    die("Invalid tutor selected.");
}

// Check whether tutor exists and is active
$stmt = $pdo->prepare("
    SELECT id, name
    FROM users
    WHERE id = ?
      AND role = 'tutor'
      AND status = 'active'
");

$stmt->execute([$tutorId]);

$tutor = $stmt->fetch();

if (!$tutor) {
    die("Tutor not found or unavailable.");
}

// Get available subjects
$stmt = $pdo->query("
    SELECT id, name
    FROM subjects
    ORDER BY name ASC
");

$subjects = $stmt->fetchAll();

// Process booking form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $subjectId = filter_input(
        INPUT_POST,
        "subject_id",
        FILTER_VALIDATE_INT
    );

    $sessionDate = $_POST["session_date"] ?? "";
    $sessionTime = $_POST["session_time"] ?? "";
    $message = trim($_POST["message"] ?? "");

    if (!$subjectId || !$sessionDate || !$sessionTime) {

        $error = "Please fill in all required fields.";

    } else {

        // Verify subject exists
        $stmt = $pdo->prepare("
            SELECT name
            FROM subjects
            WHERE id = ?
        ");

        $stmt->execute([$subjectId]);

        $subject = $stmt->fetch();

        // Validate date and time
        $dateTime = DateTime::createFromFormat(
            "!Y-m-d",
            $sessionDate
        );

        $validDate = $dateTime
            && $dateTime->format("Y-m-d") === $sessionDate
            && $sessionDate > date("Y-m-d");

        $validTime = preg_match(
            '/^(?:[01]\d|2[0-3]):[0-5]\d$/',
            $sessionTime
        );

        if (!$subject) {

            $error = "Please select a valid subject.";

        } elseif (!$validDate) {

            $error = "Please select a valid future date.";

        } elseif (!$validTime) {

            $error = "Please select a valid session time.";

        } else {

            // Save booking
            $stmt = $pdo->prepare("
                INSERT INTO bookings
                (
                    student_id,
                    tutor_id,
                    subject,
                    session_date,
                    session_time,
                    message,
                    status
                )
                VALUES (?, ?, ?, ?, ?, ?, 'pending')
            ");

            $stmt->execute([
                $studentId,
                $tutorId,
                $subject["name"],
                $sessionDate,
                $sessionTime . ":00",
                $message
            ]);

            $success = "Booking request submitted successfully!";
        }
    }
}

$pageTitle = "Book a Session";

require_once "includes/header.php";

?>

<section class="dashboard-header">

    <h1>Book a Tutoring Session</h1>

    <p>
        Request a learning session with your selected tutor.
    </p>

</section>


<div class="form-container">

    <div class="card">

        <h2>Selected Tutor</h2>

        <p>
            <strong>
                <?= htmlspecialchars($tutor["name"]) ?>
            </strong>
        </p>

        <?php if ($error): ?>

            <div class="alert error">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>


        <?php if ($success): ?>

            <div class="alert success">
                <?= htmlspecialchars($success) ?>
            </div>

            <a href="my_bookings.php" class="btn">
                View My Bookings
            </a>

        <?php else: ?>

            <form method="POST">

                <div class="form-group">

                    <label for="subject_id">
                        Select Subject
                    </label>

                    <select
                        name="subject_id"
                        id="subject_id"
                        required
                    >

                        <option value="">
                            Choose a subject
                        </option>

                        <?php foreach ($subjects as $subject): ?>

                            <option value="<?= (int)$subject["id"] ?>">
                                <?= htmlspecialchars($subject["name"]) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="form-group">

                    <label for="session_date">
                        Session Date
                    </label>

                    <input
                        type="date"
                        name="session_date"
                        id="session_date"
                        min="<?= date("Y-m-d", strtotime("+1 day")) ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="session_time">
                        Session Time
                    </label>

                    <input
                        type="time"
                        name="session_time"
                        id="session_time"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="message">
                        Message to Tutor
                    </label>

                    <textarea
                        name="message"
                        id="message"
                        rows="4"
                        placeholder="Describe what you want to learn..."
                    ></textarea>

                </div>


                <button type="submit" class="btn">
                    Submit Booking Request
                </button>

                <a href="tutors.php" class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        <?php endif; ?>

    </div>

</div>


<?php

require_once "includes/footer.php";

?>
