<?php
require 'includes/questions.php';
require 'includes/score.php';

// Redirect direct visits or incomplete/invalid submissions back to the quiz.
$winner = scoreQuiz($questions, $_POST['answers'] ?? null);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $winner === null) {
    header('Location: quiz.php');
    exit;
}

require 'includes/dbcon.php';

// Retrieve the winning deity's information using a prepared SQL statement.
try {
    $statement = $dbconPDO->prepare('SELECT * FROM deities WHERE deity_key = :deity');
    $statement->execute(['deity' => $winner]);
    $deity = $statement->fetch();
} catch (PDOException $error) {
    error_log($error->getMessage());
    $deity = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Your Result | The Oracle of Olympus</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php require 'includes/menu.php'; ?>
    <main>
        <?php if ($deity): ?>
            <section class="hero result">
                <p class="eyebrow">The Oracle has spoken</p>
                <span class="emblem" aria-hidden="true"><?php echo htmlspecialchars($deity['symbol']); ?></span>
                <h1><?php echo htmlspecialchars($deity['name']); ?></h1>
                <p class="domain"><?php echo htmlspecialchars($deity['domain']); ?></p>
                <p><?php echo htmlspecialchars($deity['match_description']); ?></p>
                <p><strong>Qualities:</strong> <?php echo htmlspecialchars($deity['traits']); ?></p>
                <div class="actions">
                    <a class="button" href="quiz.php">Retake the quiz</a>
                    <a class="button secondary" href="pantheon.php">Explore all deities</a>
                </div>
            </section>
        <?php else: ?>
            <section class="panel">
                <h1>Result unavailable</h1>
                <p>We could not retrieve your result. Please try again.</p>
                <a class="button" href="quiz.php">Return to quiz</a>
            </section>
        <?php endif; ?>
    </main>
    <?php require 'includes/footer.php'; ?>
</body>
</html>
