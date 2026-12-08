<?php

require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/admin_layout.php';

require_login();

if (is_post()) {
    verify_csrf();

    $delete = db()->prepare('DELETE FROM menu_items WHERE id = ?');
    $delete->execute([to_id($_POST['id'] ?? null)]);

    if ($delete->rowCount() > 0) {
        flash('Artikulli u fshi.');
    } else {
        flash('Artikulli nuk u gjet.', 'error');
    }
    redirect('index.php');
}

$statement = db()->prepare(
    'SELECT m.id, m.name, m.price, c.name AS category_name
     FROM menu_items m
     JOIN categories c ON c.id = m.category_id
     WHERE m.id = ?'
);
$statement->execute([to_id($_GET['id'] ?? null)]);
$item = $statement->fetch();

if (!$item) {
    flash('Artikulli nuk u gjet.', 'error');
    redirect('index.php');
}

admin_header('Konfirmo fshirjen', 'items');
?>
<div class="panel narrow">
    <h1>Ta fshij këtë artikull?</h1>
    <p>
        <strong><?= e($item['name']) ?></strong>
        <span class="hint"><?= e($item['category_name']) ?>, <?= e(format_price($item['price'])) ?></span>
    </p>
    <p>Artikulli do të hiqet nga menuja dhe nuk mund të kthehet.</p>

    <form method="post" action="item_delete.php">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
        <div class="form-actions">
            <button type="submit" class="btn btn-danger">Po, fshije</button>
            <a class="btn btn-secondary" href="index.php">Anulo</a>
        </div>
    </form>
</div>
<?php admin_footer(); ?>
