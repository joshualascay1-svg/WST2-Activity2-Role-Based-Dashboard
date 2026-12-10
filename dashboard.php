<?php
// dashboard.php – the page users see after logging in.
declare(strict_types=1);
require __DIR__ . '/includes/init.php';

require __DIR__ . '/auth.php';
require_login();


$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<section class="card">
    <h1>Welcome, <?= e($_SESSION['username'] ?? '') ?>!</h1>
    <p>You are logged in as <strong><?= e($_SESSION['role'] ?? '') ?></strong>.</p>
    <p class="muted">Use the navigation links available to your account role.</p>
    <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
        <p>You can manage user accounts and encode grades.</p>
    <?php elseif (($_SESSION['role'] ?? '') === 'instructor'): ?>
        <p>You can encode grades for students.</p>
    <?php else: ?>
        <p>You can view your own grades.</p>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
