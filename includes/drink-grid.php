<?php require_once __DIR__ . '/drink-photo.php'; ?>
<div class="products">
<?php foreach ($items as $item):
    $id = (int)$item['id'];
    $photo = drink_photo($item['name']);
?>
<article class="drink-card">
    <button hidden type="button" class="flip-toggle" aria-label="Drink details for <?= h($item['name']) ?>, from <?= (int)$item['base_price_kgs'] ?> KGS" aria-controls="details-<?= $id ?>" aria-expanded="false"></button>
    <div class="drink-faces">
        <div class="drink-front" aria-hidden="true">
            <?php if ($photo): ?><img src="<?= h($photo) ?>" loading="lazy" alt=""><?php endif ?>
            <div class="drink-caption">
                <span><?= h($item['name']) ?></span>
                <div class="drink-caption-meta">
                    <small>From <?= (int)$item['base_price_kgs'] ?> KGS</small>
                    <small class="tap-hint">Tap for details</small>
                </div>
            </div>
        </div>
        <div class="drink-back" id="details-<?= $id ?>">
            <div class="drink-details">
                <svg class="cup-icon" viewBox="0 0 32 28" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 10h17v6a7 7 0 0 1-7 7h-3a7 7 0 0 1-7-7z M22 11h2a4 4 0 0 1 0 8h-3 M3 26h23 M10 7c-3-3 3-3 0-6 M16 7c-3-3 3-3 0-6"/>
                </svg>
                <h2><a href="drink.php?id=<?= $id ?>"><?= h($item['name']) ?></a></h2>
                <strong><?= (int)$item['base_price_kgs'] ?> KGS</strong>
                <p><?= h($item['description']) ?></p>
                <a class="button" href="drink.php?id=<?= $id ?>">Customize drink <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </div>
</article>
<?php endforeach ?>
</div>
<script defer src="menu-cards.js"></script>
