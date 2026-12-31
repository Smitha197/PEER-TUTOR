
<?php

require_once "../config.php";
require_once "../includes/auth.php";

requireRole("tutor");

$tutorId = $_SESSION["user_id"];

$message = "";
$error = "";

// Get available subjects
$stmt = $pdo->query(
    "SELECT id, name FROM subjects ORDER BY name"
);

$allSubjects = $stmt->fetchAll();

// Save selected subjects
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $selectedSubjects = $_POST["subjects"] ?? [];

    if (!is_array($selectedSubjects)) {
        $selectedSubjects = [];
    }

    $selectedSubjects = array_unique(
        array_filter(
            array_map("intval", $selectedSubjects),
            fn($id) => $id > 0
        )
    );

    try {

        $pdo->beginTransaction();

        // Remove previous selections
        $delete = $pdo->prepare(
            "DELETE FROM tutor_subjects WHERE tutor_id = ?"
        );

        $delete->execute([$tutorId]);

        // Insert new selections
        if (!empty($selectedSubjects)) {

            $insert = $pdo->prepare(
                "INSERT INTO tutor_subjects
                (tutor_id, subject_id)
                SELECT ?, id FROM subjects WHERE id = ?"
            );

            foreach ($selectedSubjects as $subjectId) {
                $insert->execute([$tutorId, $subjectId]);
            }

        }

        $pdo->commit();

        $message = "Your teaching subjects have been updated!";

    } catch (PDOException $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        error_log($e->getMessage());

        $error = "Unable to save subjects. Please try again.";

    }

}

// Get currently selected subjects
$stmt = $pdo->prepare(
    "SELECT subject_id FROM tutor_subjects WHERE tutor_id = ?"
);

$stmt->execute([$tutorId]);

$selectedSubjects = array_map(
    "intval",
    array_column($stmt->fetchAll(), "subject_id")
);

$pageTitle = "My Teaching Subjects";

require_once "../includes/header.php";

?>

<div class="card">

    <h2>My Teaching Subjects</h2>

    <p>
        Select the subjects you are available to teach.
    </p>

    <?php if ($message): ?>

        <div class="alert success">
            <?= htmlspecialchars($message) ?>
        </div>

    <?php endif; ?>

    <?php if ($error): ?>

        <div class="alert error">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>

    <form method="POST">

        <?php foreach ($allSubjects as $subject): ?>

            <div class="form-group">

                <label>

                    <input
                        type="checkbox"
                        name="subjects[]"
                        value="<?= (int)$subject["id"] ?>"
                        style="width:auto;"
                        <?= in_array(
                            (int)$subject["id"],
                            $selectedSubjects,
                            true
                        ) ? "checked" : "" ?>
                    >

                    <?= htmlspecialchars($subject["name"]) ?>

                </label>

            </div>

        <?php endforeach; ?>

        <button type="submit" class="btn">
            Save My Subjects
        </button>

    </form>

</div>

<?php require_once "../includes/footer.php"; ?>
