<?php
function admin_header(string $title, string $active = ''): void
{
    $loggedIn = !empty($_SESSION['admin_id']);
    $flash = take_flash();
    ?>
<!doctype html>
<html lang="sq">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($title) ?> | Paneli i adminit</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<header class="admin-bar">
    <div class="admin-bar-inner">
        <span class="admin-brand">Paneli i adminit</span>
        <?php if ($loggedIn): ?>
            <form method="post" action="logout.php" class="logout-form">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-ghost">Dil</button>
            </form>
            <nav class="admin-nav" aria-label="Paneli">
                <a href="index.php"<?= $active === 'items' ? ' aria-current="page"' : '' ?>>Artikujt</a>
                <a href="categories.php"<?= $active === 'categories' ? ' aria-current="page"' : '' ?>>Kategoritë</a>
                <a href="../index.php" target="_blank" rel="noopener">Shiko menunë</a>
            </nav>
        <?php endif; ?>
    </div>
</header>
<div class="qilim" aria-hidden="true"></div>
<main class="admin-main">
    <?php if ($flash): ?>
        <p class="flash flash-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></p>
    <?php endif; ?>
    <?php
}

function admin_footer(): void
{
    echo "</main>\n</body>\n</html>\n";
}

function show_errors(array $errors): void
{
    if (!$errors) {
        return;
    }

    echo '<ul class="errors" role="alert">';
    foreach ($errors as $error) {
        echo '<li>' . e($error) . '</li>';
    }
    echo '</ul>';
}
