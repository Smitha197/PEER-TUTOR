
<?php

require_once "config.php";
require_once "includes/auth.php";

// Get search keyword
$search = trim($_GET["search"] ?? "");

// Fetch tutors and their subjects
$sql = "
    SELECT
        u.id,
        u.name,
        tp.bio,
        tp.qualification,
        tp.rate,
        GROUP_CONCAT(DISTINCT s.name ORDER BY s.name SEPARATOR ', ') AS subjects
    FROM users u
    INNER JOIN tutor_profiles tp
        ON u.id = tp.user_id
    LEFT JOIN tutor_subjects ts
        ON u.id = ts.tutor_id
    LEFT JOIN subjects s
        ON ts.subject_id = s.id
    WHERE u.role = 'tutor'
      AND u.status = 'active'
";

$params = [];

if ($search !== "") {
    $sql .= "
        AND (
            u.name LIKE ?
            OR tp.qualification LIKE ?
            OR s.name LIKE ?
        )
    ";

    $keyword = "%" . $search . "%";

    $params = [$keyword, $keyword, $keyword];
}

$sql .= "
    GROUP BY
        u.id,
        u.name,
        tp.bio,
        tp.qualification,
        tp.rate
    ORDER BY u.name ASC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$tutors = $stmt->fetchAll();

$pageTitle = "Find Tutors";

require_once "includes/header.php";

?>

<section class="dashboard-header">

    <h1>Find Your Perfect Tutor</h1>

    <p>
        Explore experienced peer tutors and improve
        your knowledge through collaborative learning.
    </p>

</section>


<!-- SEARCH FORM -->

<div class="card">

    <h2>Search Tutors</h2>

    <form method="GET" action="tutors.php">

        <div class="form-group">

            <input
                type="text"
                name="search"
                placeholder="Search by tutor name, subject or qualification"
                value="<?= htmlspecialchars($search) ?>"
            >

        </div>

        <button type="submit" class="btn">
            Search
        </button>

        <a href="tutors.php" class="btn btn-secondary">
            Reset
        </a>

    </form>

</div>


<!-- TUTOR LIST -->

<h2 style="margin-top:35px;">
    Available Tutors
</h2>

<?php if (count($tutors) > 0): ?>

    <section class="card-grid">

        <?php foreach ($tutors as $tutor): ?>

            <div class="card tutor-card">

                <h3>
                    <?= htmlspecialchars($tutor["name"]) ?>
                </h3>

                <p>
                    <strong>Qualification:</strong><br>

                    <?= htmlspecialchars(
                        $tutor["qualification"] ?: "Not specified"
                    ) ?>
                </p>

                <p>
                    <strong>Subjects:</strong><br>

                    <?= htmlspecialchars(
                        $tutor["subjects"] ?: "Not added yet"
                    ) ?>
                </p>

                <p>
                    <strong>About Tutor:</strong><br>

                    <?= nl2br(htmlspecialchars(
                        $tutor["bio"] ?: "No description available."
                    )) ?>
                </p>

                <p>
                    <strong>Hourly Rate:</strong>

                    ₹<?= number_format((float)$tutor["rate"], 2) ?>
                </p>

                <?php if (isLoggedIn() && hasRole("student")): ?>

                    <a
                        href="book.php?tutor_id=<?= (int)$tutor["id"] ?>"
                        class="btn"
                    >
                        Book Session
                    </a>

                <?php elseif (!isLoggedIn()): ?>

                    <a href="login.php" class="btn">
                        Login to Book
                    </a>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    </section>

<?php else: ?>

    <div class="alert info">

        <p>
            No tutors found.

            <?php if ($search !== ""): ?>
                Try searching with another name or subject.
            <?php else: ?>
                Registered tutors will appear here.
            <?php endif; ?>

        </p>

    </div>

<?php endif; ?>


<?php

require_once "includes/footer.php";

?>
