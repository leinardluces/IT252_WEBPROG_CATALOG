<?php
$items = [
    ['name' => 'Grand Theft Auto VI', 'category' => 'Action-Adventure', 'platform' => 'PS5', 'price' => 4990, 'image' => 'gta6_cover.jpg', 'stock' => 2],
    ['name' => 'Marvel’s Wolverine', 'category' => 'Action-Adventure', 'platform' => 'PS5', 'price' => 4099, 'image' => 'wolverine_cover.png', 'stock' => 15],
    ['name' => 'Marvel Tōkon: Fighting Souls', 'category' => 'Fighting', 'platform' => 'PS5', 'price' => 3622, 'image' => 'tokon_cover.jpg', 'stock' => 12],
    ['name' => 'The Legend of Zelda: Ocarina of Time', 'category' => 'Action-Adventure', 'platform' => 'Switch 2', 'price' => 3995, 'image' => 'zelda_cover.png', 'stock' => 5],
    ['name' => 'Resident Evil Requiem', 'category' => 'Survival Horror', 'platform' => 'PS5', 'price' => 3295, 'image' => 'residentevil_cover.jpg', 'stock' => 0],
    ['name' => 'Call of Duty: Modern Warfare 4', 'category' => 'First-Person Shooter', 'platform' => 'PS5', 'price' => 2995, 'image' => 'mw4_cover.png', 'stock' => 10],
];

function formatPrice($amount)
{
    return '₱' . number_format($amount, 2);
}

function getSummary($items)
{
    $summary = ['games' => count($items), 'units' => 0, 'out' => 0, 'value' => 0];

    foreach ($items as $item) {
        $summary['units'] += $item['stock'];
        $summary['value'] += $item['price'] * $item['stock'];
        if ($item['stock'] === 0) {
            $summary['out']++;
        }
    }

    return $summary;
}

$summary = getSummary($items);
require __DIR__ . '/header.php';
?>

<main class="container">
    <section class="summary" aria-label="Inventory summary">
        <div class="combined">
            <div class="metric"><span>Games</span><strong><?= $summary['games'] ?></strong></div>
            <div class="metric"><span>Units available</span><strong><?= $summary['units'] ?></strong></div>
            <div class="metric"><span>Out of stock</span><strong><?= $summary['out'] ?></strong></div>
        </div>
        <div class="stat value-card">
            <span>Total inventory value</span>
            <strong><?= formatPrice($summary['value']) ?></strong>
        </div>
    </section>

    <section class="grid" aria-label="Game catalog">
        <?php foreach ($items as $item): ?>
            <?php
            if ($item['stock'] === 0) {
                $status = 'Out of Stock';
                $badge = 'out';
            } elseif ($item['stock'] <= 5) {
                $status = 'Low Stock';
                $badge = 'low';
            } else {
                $status = 'In Stock';
                $badge = 'in';
            }
            ?>
            <article class="card<?= $item['stock'] === 0 ? ' sold' : '' ?>">
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <span class="cat"><?= htmlspecialchars($item['category']) ?></span>
                    <span class="badge <?= $badge ?>"><?= $status ?></span>
                </div>
                <div class="d-flex flex-grow-1 gap-3">
                    <div class="info">
                        <h2><?= htmlspecialchars($item['name']) ?></h2>
                        <div class="platform"><?= htmlspecialchars($item['platform']) ?></div>
                        <div class="price"><?= formatPrice($item['price']) ?></div>
                        <div class="stock"><?= $item['stock'] ?> left</div>
                    </div>
                    <img class="game-cover" src="assets/<?= htmlspecialchars($item['image']) ?>"
                         alt="<?= htmlspecialchars($item['name']) ?> cover">
                </div>
            </article>
        <?php endforeach; ?>
    </section>
</main>

<?php require __DIR__ . '/footer.php'; ?>
