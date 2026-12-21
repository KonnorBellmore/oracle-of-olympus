<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>The Oracle of Olympus | Home</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php require 'includes/menu.php'; ?>
    <main>
        <section class="hero">
            <div class="emblem" aria-hidden="true">&#9788;</div>
            <p class="eyebrow">A journey into Greek mythology</p>
            <h1>Which deity reflects your spirit?</h1>
            <p>Answer eight questions about your personality and discover which of six Greek gods and goddesses best matches your choices.</p>
            <div class="actions">
                <a class="button" href="quiz.php">Consult the Oracle</a>
                <a class="button secondary" href="pantheon.php">Explore the Pantheon</a>
            </div>
        </section>
        <section class="cards two" aria-label="Explore the application">
            <article class="panel">
                <h2>Discover your match</h2>
                <p>Choose the answers that feel right to you. The Oracle compares your choices to the traits of each deity.</p>
                <a href="quiz.php">Begin the quiz &rarr;</a>
            </article>
            <article class="panel">
                <h2>Meet the deities</h2>
                <p>Explore the realms and defining qualities of Zeus, Poseidon, Athena, Apollo, Artemis and Hades.</p>
                <a href="pantheon.php">Meet the Pantheon &rarr;</a>
            </article>
        </section>
    </main>
    <?php require 'includes/footer.php'; ?>
</body>
</html>
