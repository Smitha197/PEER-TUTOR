
<?php

require_once "config.php";
require_once "includes/auth.php";

requireRole("student");

$studentId = $_SESSION["user_id"];

$stmt = $pdo->prepare(
    "SELECT
        b.*,
        u.name AS tutor_name,
        u.email AS tutor_email,
        u.phone AS tutor_phone
     FROM bookings b
     JOIN users u ON b.tutor_id = u.id
     WHERE b.student_id = ?
     ORDER BY b.created_at DESC"
);

$stmt->execute([$studentId]);

$bookings = $stmt->fetchAll();

$pageTitle = "My Bookings";

require_once "includes/header.php";

?>

<section class="dashboard-header">

    <h1>My Bookings</h1>

    <p>View your tutoring requests and connect with tutors.</p>

</section>

<?php if (count($bookings) > 0): ?>

    <section class="card-grid">

        <?php foreach ($bookings as $booking): ?>

            <div class="card">

                <h3>
                    <?= htmlspecialchars($booking["tutor_name"]) ?>
                </h3>

                <p>
                    <strong>Subject:</strong>
                    <?= htmlspecialchars($booking["subject"]) ?>
                </p>

                <p>
                    <strong>Date:</strong>
                    <?= htmlspecialchars($booking["session_date"]) ?>
                </p>

                <p>
                    <strong>Time:</strong>
                    <?= htmlspecialchars($booking["session_time"]) ?>
                </p>

                <p>
                    <strong>Status:</strong>

                    <span class="status <?= htmlspecialchars($booking["status"]) ?>">
                        <?= htmlspecialchars(ucfirst($booking["status"])) ?>
                    </span>

                </p>

                <?php if ($booking["status"] === "accepted"): ?>

                    <hr>

                    <h3>Connect With Your Tutor</h3>

                    <p>
                        <strong>Email:</strong>
                        <?= htmlspecialchars($booking["tutor_email"]) ?>
                    </p>

                    <p>
                        <strong>Phone:</strong>
                        <?= htmlspecialchars($booking["tutor_phone"] ?: "Not provided") ?>
                    </p>

                    <?php if (!empty($booking["tutor_phone"])): ?>

                        <a
                            class="btn btn-success"
                            target="_blank"
                            rel="noopener noreferrer"
                            href="https://wa.me/<?= htmlspecialchars(
                                preg_replace('/\D/', '', $booking["tutor_phone"])
                            ) ?>"
                        >
                            Contact on WhatsApp
                        </a>

                    <?php endif; ?>

                <?php else: ?>

                    <p>
                        Contact details will become available
                        after the tutor accepts your request.
                    </p>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    </section>

<?php else: ?>

    <div class="alert info">
        You have not booked any tutoring sessions yet.
    </div>

<?php endif; ?>

<?php require_once "includes/footer.php"; ?>
