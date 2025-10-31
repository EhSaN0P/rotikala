<?php
require_once "../classes/Product.php";

$searchTerm = $_GET['search'] ?? '';

if (!empty($searchTerm)) {
    $products = Product::searchProducts($searchTerm, 5);

    if (!empty($products) && !isset($products['error'])): ?>
        <?php foreach ($products as $product):
            $finalPrice = $product['price'] - ($product['price'] * $product['discount_percent'] / 100);
            ?>
            <a href="/product/<?= $product['slug'] ?>" class="flex items-center gap-3 p-3 hover:bg-gray-100 dark:hover:bg-white/10 transition-colors border-b border-gray-200 dark:border-white/10 last:border-b-0">
                <img
                        src="<?= !empty($product['image_url']) ? $product['image_url'] : '/assets/images/products/default.jpg' ?>"
                        alt="<?= htmlspecialchars($product['title']) ?>"
                        class="h-12 w-12 object-cover rounded-lg"
                        onerror="this.src='/assets/images/products/default.jpg'"
                >
                <div class="flex-1 min-w-0">
                    <h3 class="text-sm font-medium text-text/90 truncate"><?= htmlspecialchars($product['title']) ?></h3>
                    <div class="flex items-center gap-2 mt-1">
                        <?php if ($product['discount_percent'] > 0): ?>
                            <span class="text-xs text-red-500 line-through"><?= number_format($product['price']) ?> تومان</span>
                        <?php endif; ?>
                        <span class="text-xs font-bold text-primary"><?= number_format($finalPrice) ?> تومان</span>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="p-4 text-center text-text/60">
            <svg class="w-8 h-8 mx-auto mb-2 text-gray-400">
                <use xlink:href="#search" />
            </svg>
            <p class="text-sm">محصولی با این مشخصات یافت نشد</p>
        </div>
    <?php endif;
} else { ?>
    <div class="p-4 text-center text-text/60">
        <p class="text-sm">
            بخش سرچ فعال نیست
        </p>
    </div>
<?php } ?>




