<?php

require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/admin_layout.php';

require_login();

$isEdit = isset($_GET['id']);
$id = to_id($_GET['id'] ?? null);

$categoryStatement = db()->prepare('SELECT id, name FROM categories ORDER BY id');
$categoryStatement->execute();
$categories = $categoryStatement->fetchAll();

$values = ['name' => '', 'description' => '', 'price' => '', 'category_id' => 0];

if ($isEdit) {
    $statement = db()->prepare(
        'SELECT category_id, name, description, price FROM menu_items WHERE id = ?'
    );
    $statement->execute([$id]);
    $item = $statement->fetch();

    if (!$item) {
        flash('Artikulli nuk u gjet.', 'error');
        redirect('index.php');
    }

    $values = [
        'name'        => $item['name'],
        'description' => $item['description'],
        'price'       => number_format((float) $item['price'], 2, ',', ''),
        'category_id' => (int) $item['category_id'],
    ];
}

$errors = [];

if (is_post()) {
    verify_csrf();

    $values = [
        'name'        => post_text('name'),
        'description' => post_text('description'),
        'price'       => post_text('price'),
        'category_id' => to_id($_POST['category_id'] ?? null),
    ];

    if ($values['name'] === '') {
        $errors[] = 'Emri nuk mund të jetë bosh.';
    } elseif (mb_strlen($values['name']) > 100) {
        $errors[] = 'Emri mund të ketë më së shumti 100 shenja.';
    }

    if ($values['description'] === '') {
        $errors[] = 'Shkruaj një përshkrim të shkurtër.';
    } elseif (mb_strlen($values['description']) > 255) {
        $errors[] = 'Përshkrimi mund të ketë më së shumti 255 shenja.';
    }

    $price = parse_price($values['price']);
    if ($values['price'] === '') {
        $errors[] = 'Shkruaj çmimin.';
    } elseif ($values['price'][0] === '-') {
        $errors[] = 'Çmimi nuk mund të jetë negativ.';
    } elseif ($price === null) {
        $errors[] = 'Çmimi duhet të jetë numër me deri në 2 shifra pas presjes, p.sh. 3,50.';
    }

    $check = db()->prepare('SELECT COUNT(*) FROM categories WHERE id = ?');
    $check->execute([$values['category_id']]);
    if ((int) $check->fetchColumn() === 0) {
        $errors[] = 'Zgjidh një kategori nga lista.';
    }

    if (!$errors) {
        $data = [$values['category_id'], $values['name'], $values['description'], $price];

        if ($isEdit) {
            $save = db()->prepare(
                'UPDATE menu_items SET category_id = ?, name = ?, description = ?, price = ? WHERE id = ?'
            );
            $data[] = $id;
            $save->execute($data);
            flash('Ndryshimet u ruajtën.');
        } else {
            $save = db()->prepare(
                'INSERT INTO menu_items (category_id, name, description, price) VALUES (?, ?, ?, ?)'
            );
            $save->execute($data);
            flash('Artikulli u shtua.');
        }

        redirect('index.php');
    }
}

admin_header($isEdit ? 'Ndrysho artikullin' : 'Shto artikull', 'items');
?>
<div class="panel narrow">
    <h1><?= $isEdit ? 'Ndrysho artikullin' : 'Shto artikull' ?></h1>

    <?php if (!$categories): ?>
        <p>Fillimisht krijo një kategori.</p>
        <a class="btn btn-primary" href="categories.php">Shko te kategoritë</a>
    <?php else: ?>
        <?php show_errors($errors); ?>
        <form method="post">
            <?= csrf_field() ?>
            <label class="field">
                <span>Emri</span>
                <input type="text" name="name" value="<?= e($values['name']) ?>" maxlength="100" required>
            </label>
            <label class="field">
                <span>Kategoria</span>
                <select name="category_id" required>
                    <option value="">Zgjidh kategorinë</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category['id'] ?>"<?= (int) $category['id'] === $values['category_id'] ? ' selected' : '' ?>>
                            <?= e($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="field">
                <span>Përshkrimi i shkurtër</span>
                <textarea name="description" maxlength="255" required><?= e($values['description']) ?></textarea>
            </label>
            <label class="field">
                <span>Çmimi në euro</span>
                <input type="text" name="price" value="<?= e($values['price']) ?>" inputmode="decimal"
                       placeholder="p.sh. 3,50" maxlength="10" required>
            </label>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Ruaj ndryshimet' : 'Shto artikullin' ?></button>
                <a class="btn btn-secondary" href="index.php">Anulo</a>
            </div>
        </form>
    <?php endif; ?>
</div>
<?php admin_footer(); ?>
