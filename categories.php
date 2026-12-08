<?php

require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/admin_layout.php';

require_login();

if (is_post()) {
    verify_csrf();

    $action = post_text('action');
    $name = post_text('name');
    $id = $action === 'rename' ? to_id($_POST['id'] ?? null) : 0;
    $error = '';

    if ($action !== 'add' && !($action === 'rename' && $id > 0)) {
        $error = 'Veprim i panjohur.';
    } elseif ($name === '') {
        $error = 'Emri i kategorisë nuk mund të jetë bosh.';
    } elseif (mb_strlen($name) > 100) {
        $error = 'Emri i kategorisë mund të ketë më së shumti 100 shenja.';
    } else {
        $check = db()->prepare('SELECT COUNT(*) FROM categories WHERE name = ? AND id <> ?');
        $check->execute([$name, $id]);
        if ((int) $check->fetchColumn() > 0) {
            $error = 'Ekziston tashmë një kategori me këtë emër.';
        }
    }

    if ($error !== '') {
        flash($error, 'error');
    } elseif ($action === 'add') {
        $insert = db()->prepare('INSERT INTO categories (name) VALUES (?)');
        $insert->execute([$name]);
        flash('Kategoria u shtua.');
    } else {
        $update = db()->prepare('UPDATE categories SET name = ? WHERE id = ?');
        $update->execute([$name, $id]);
        flash('Emri i kategorisë u ruajt.');
    }

    redirect('categories.php');
}

$statement = db()->prepare(
    'SELECT c.id, c.name, COUNT(m.id) AS item_count
     FROM categories c
     LEFT JOIN menu_items m ON m.category_id = c.id
     GROUP BY c.id, c.name
     ORDER BY c.id'
);
$statement->execute();
$categories = $statement->fetchAll();

admin_header('Kategoritë', 'categories');
?>
<div class="narrow">
    <h1>Kategoritë</h1>

    <div class="panel">
        <form method="post" class="inline-form">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="add">
            <input type="text" name="name" maxlength="100" placeholder="Emri i kategorisë së re"
                   aria-label="Emri i kategorisë së re" required>
            <button type="submit" class="btn btn-primary">Shto kategori</button>
        </form>
    </div>

    <h2>Ndrysho emrin</h2>
    <?php if (!$categories): ?>
        <p class="panel">Nuk ka ende kategori.</p>
    <?php else: ?>
        <ul class="category-list panel">
            <?php foreach ($categories as $category): ?>
                <li>
                    <form method="post" class="inline-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="rename">
                        <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">
                        <input type="text" name="name" value="<?= e($category['name']) ?>" maxlength="100"
                               aria-label="Emri i kategorisë <?= e($category['name']) ?>" required>
                        <button type="submit" class="btn btn-secondary">Ruaj emrin</button>
                    </form>
                    <span class="hint">Artikuj: <?= (int) $category['item_count'] ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
<?php admin_footer(); ?>
