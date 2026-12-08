<?php

require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/admin_layout.php';

require_login();

$statement = db()->prepare(
    'SELECT m.id, m.name, m.description, m.price, c.name AS category_name
     FROM menu_items m
     JOIN categories c ON c.id = m.category_id
     ORDER BY c.id, m.id'
);
$statement->execute();
$items = $statement->fetchAll();

admin_header('Artikujt', 'items');
?>
<div class="page-head">
    <h1>Artikujt e menusë (<?= count($items) ?>)</h1>
    <a class="btn btn-primary" href="item_form.php">Shto artikull</a>
</div>

<?php if (!$items): ?>
    <p class="panel">Nuk ka ende artikuj. Shtoje të parin me butonin "Shto artikull".</p>
<?php else: ?>
    <table class="list">
        <thead>
            <tr>
                <th>Artikulli</th>
                <th>Kategoria</th>
                <th class="num">Çmimi</th>
                <th><span class="sr-only">Veprimet</span></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td>
                        <strong><?= e($item['name']) ?></strong>
                        <span class="hint"><?= e($item['description']) ?></span>
                    </td>
                    <td data-label="Kategoria"><?= e($item['category_name']) ?></td>
                    <td class="num" data-label="Çmimi"><?= e(format_price($item['price'])) ?></td>
                    <td>
                        <div class="actions">
                            <a class="btn btn-secondary" href="item_form.php?id=<?= (int) $item['id'] ?>">Ndrysho</a>
                            <a class="btn btn-delete" href="item_delete.php?id=<?= (int) $item['id'] ?>">Fshi</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<?php admin_footer(); ?>
