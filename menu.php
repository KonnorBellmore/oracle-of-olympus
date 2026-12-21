<?php
// Share one navigation menu between every page.
$currentPage = basename($_SERVER['PHP_SELF']);
$pages = [
    'home.php' => 'Home',
    'quiz.php' => 'Consult the Oracle',
    'pantheon.php' => 'The Pantheon'
];
?>
<header class="site-header">
    <a class="brand" href="home.php">The Oracle of Olympus</a>
    <nav aria-label="Main navigation">
        <?php foreach ($pages as $file => $label): ?>
            <a href="<?php echo $file; ?>" <?php if ($currentPage === $file): ?>aria-current="page"<?php endif; ?>>
                <?php echo $label; ?>
            </a>
        <?php endforeach; ?>
    </nav>
</header>
