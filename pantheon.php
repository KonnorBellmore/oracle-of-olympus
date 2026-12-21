<?php
require 'includes/dbcon.php';

// Retrieve all six deities from MySQL to display on this PHP page.
try {
    $statement = $dbconPDO->prepare('SELECT * FROM deities ORDER BY deity_id');
    $statement->execute();
    $deities = $statement->fetchAll();
    $databaseError = false;
} catch (PDOException $error) {
    error_log($error->getMessage());
    $deities = [];
    $databaseError = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>The Pantheon | The Oracle of Olympus</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- Load the jQuery library before our own jQuery code. -->
    <script src="js/jquery.min.js" defer></script>
    <script src="js/pantheon.js" defer></script>
</head>
<body>
    <?php require 'includes/menu.php'; ?>
    <main>
        <section class="page-intro">
            <h1>The Pantheon</h1>
            <p>Meet six deities of Greek mythology. Select a deity to reveal more about them.</p>
        </section>
        <?php if ($databaseError): ?>
            <p role="alert">The deity directory is temporarily unavailable.</p>
        <?php elseif (count($deities) === 0): ?>
            <p>No deities are available yet.</p>
        <?php else: ?>
            <section class="cards" aria-label="Greek deities">
                <?php foreach ($deities as $deity): ?>
                    <!-- Generate a card for each database record. -->
                    <article class="panel deity-card">
                        <div class="deity-symbol" aria-hidden="true"><?php echo htmlspecialchars($deity['symbol']); ?></div>
                        <h2><?php echo htmlspecialchars($deity['name']); ?></h2>
                        <p class="domain"><?php echo htmlspecialchars($deity['domain']); ?></p>
                        <button class="button secondary deity-toggle" type="button"
                            aria-expanded="true" aria-controls="deity-<?php echo (int)$deity['deity_id']; ?>">Hide details</button>
                        <div class="deity-details" id="deity-<?php echo (int)$deity['deity_id']; ?>">
                            <p><?php echo htmlspecialchars($deity['description']); ?></p>
                            <p><strong>Qualities:</strong> <?php echo htmlspecialchars($deity['traits']); ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
        <p class="center"><a class="button" href="quiz.php">Find your match</a></p>
    </main>
    <?php require 'includes/footer.php'; ?>
</body>
</html>
