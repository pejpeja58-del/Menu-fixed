<?php

require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/admin_layout.php';

start_admin_session();

$countStatement = db()->prepare('SELECT COUNT(*) FROM admins');
$countStatement->execute();
$hasAdmin = (int) $countStatement->fetchColumn() > 0;

$setupKey = config('setup_key');
$keyReady = mb_strlen($setupKey) >= 12;

$errors = [];
$username = '';

if (is_post() && !$hasAdmin && $keyReady) {
    verify_csrf();

    $username = post_text('username');
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $confirm = is_string($_POST['password_confirm'] ?? null) ? $_POST['password_confirm'] : '';

    if (!hash_equals($setupKey, post_text('setup_key'))) {
        sleep(1);
        $errors[] = 'Kodi i konfigurimit nuk përputhet me setup_key te config.php.';
    }
    if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/D', $username)) {
        $errors[] = 'Përdoruesi duhet të ketë 3 deri 50 shenja: shkronja pa ë e ç, numra, pikë, vizë ose nënvizë.';
    }
    if (mb_strlen($password) < 10) {
        $errors[] = 'Fjalëkalimi duhet të ketë së paku 10 shenja.';
    } elseif (strlen($password) > 72) {
        $errors[] = 'Fjalëkalimi është shumë i gjatë (deri në 72 shenja).';
    } elseif ($password !== $confirm) {
        $errors[] = 'Dy fjalëkalimet nuk janë të njëjta.';
    }

    if (!$errors) {
        $insert = db()->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)');
        $insert->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);

        flash('Llogaria u krijua. Tani fshije admin/setup.php nga serveri dhe lëre bosh setup_key te config.php.');
        redirect('login.php');
    }
}

if ($hasAdmin) {
    http_response_code(403);
}

admin_header('Llogaria e parë');
?>
<div class="panel narrow">
    <h1>Krijo llogarinë e adminit</h1>

    <?php if ($hasAdmin): ?>
        <p>Llogaria e adminit është krijuar tashmë, prandaj kjo faqe është e mbyllur.
           Fshije skedarin <code>admin/setup.php</code> nga serveri.</p>
        <a class="btn btn-primary" href="login.php">Shko te hyrja</a>

    <?php elseif (!$keyReady): ?>
        <p>Fillimisht hape <code>config.php</code> dhe shkruaj te <code>setup_key</code> një kod
           të rastësishëm me së paku 12 shenja. Pastaj rifreskoje këtë faqe.</p>

    <?php else: ?>
        <?php show_errors($errors); ?>
        <form method="post">
            <?= csrf_field() ?>
            <label class="field">
                <span>Kodi i konfigurimit (setup_key)</span>
                <input type="password" name="setup_key" autocomplete="off" required>
            </label>
            <label class="field">
                <span>Përdoruesi i ri</span>
                <input type="text" name="username" value="<?= e($username) ?>" maxlength="50"
                       autocomplete="username" autocapitalize="none" required>
            </label>
            <label class="field">
                <span>Fjalëkalimi (së paku 10 shenja)</span>
                <input type="password" name="password" minlength="10" autocomplete="new-password" required>
            </label>
            <label class="field">
                <span>Përsërite fjalëkalimin</span>
                <input type="password" name="password_confirm" minlength="10" autocomplete="new-password" required>
            </label>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Krijo llogarinë</button>
            </div>
        </form>
    <?php endif; ?>
</div>
<?php admin_footer(); ?>
