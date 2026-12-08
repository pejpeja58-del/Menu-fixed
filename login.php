<?php

require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/admin_layout.php';

start_admin_session();

if (!empty($_SESSION['admin_id'])) {
    redirect('index.php');
}

$errors = [];
$username = '';

if (is_post()) {
    verify_csrf();

    $username = post_text('username');
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    $statement = db()->prepare('SELECT id, username, password_hash FROM admins WHERE username = ?');
    $statement->execute([$username]);
    $admin = $statement->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);
        unset($_SESSION['csrf_token']);
        $_SESSION['admin_id'] = (int) $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        redirect('index.php');
    }

    sleep(1);
    $errors[] = 'Përdoruesi ose fjalëkalimi është i gabuar.';
}

$countStatement = db()->prepare('SELECT COUNT(*) FROM admins');
$countStatement->execute();
$noAdminYet = (int) $countStatement->fetchColumn() === 0;

admin_header('Hyrja');
?>
<div class="panel narrow">
    <h1>Hyr në panel</h1>

    <?php if (isset($_GET['dalja'])): ?>
        <p class="flash flash-success" role="status">Dole nga paneli.</p>
    <?php endif; ?>

    <?php if ($noAdminYet): ?>
        <p>Nuk ka ende llogari admini. <a href="setup.php">Krijo llogarinë e parë</a>.</p>
    <?php endif; ?>

    <?php show_errors($errors); ?>

    <form method="post">
        <?= csrf_field() ?>
        <label class="field">
            <span>Përdoruesi</span>
            <input type="text" name="username" value="<?= e($username) ?>" maxlength="50"
                   autocomplete="username" autocapitalize="none" required>
        </label>
        <label class="field">
            <span>Fjalëkalimi</span>
            <input type="password" name="password" autocomplete="current-password" required>
        </label>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Hyr</button>
            <a class="btn btn-secondary" href="../index.php">Kthehu te menuja</a>
        </div>
    </form>
</div>
<?php admin_footer(); ?>
