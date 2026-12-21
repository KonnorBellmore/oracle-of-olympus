<?php require 'includes/questions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Consult the Oracle | The Oracle of Olympus</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/quiz.js" defer></script>
</head>
<body>
    <?php require 'includes/menu.php'; ?>
    <main>
        <section class="page-intro">
            <h1>Consult the Oracle</h1>
            <p>Choose one answer for each question to reveal your deity.</p>
        </section>
        <form id="oracleQuiz" action="results.php" method="post">
            <div class="progress-panel">
                <label for="quizProgress" id="progressLabel">0 of <?php echo count($questions); ?> answered</label>
                <progress id="quizProgress" value="0" max="<?php echo count($questions); ?>"></progress>
            </div>
            <?php foreach ($questions as $index => $question): ?>
                <!-- Generate each question and its radio buttons from JSON. -->
                <fieldset class="question panel">
                    <legend><?php echo ($index + 1) . '. ' . htmlspecialchars($question['question']); ?></legend>
                    <?php foreach ($question['options'] as $option): ?>
                        <label class="option">
                            <input type="radio" name="answers[<?php echo $index; ?>]"
                                value="<?php echo htmlspecialchars($option['deity']); ?>" required>
                            <span><?php echo htmlspecialchars($option['label']); ?></span>
                        </label>
                    <?php endforeach; ?>
                </fieldset>
            <?php endforeach; ?>
            <button class="button" type="submit">Reveal my deity</button>
        </form>
    </main>
    <?php require 'includes/footer.php'; ?>
</body>
</html>
