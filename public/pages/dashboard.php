<?php
$conn = Product::connect();

// آمار محصولات
$totalProducts = $conn->query("SELECT COUNT(*) FROM products")->fetchColumn();
$outOfStockProducts = $conn->query("SELECT COUNT(*) FROM products WHERE stock = 0")->fetchColumn();
$productsWithDiscount = $conn->query("SELECT COUNT(*) FROM products WHERE discount_percent > 0")->fetchColumn();

// آمار کاربران
$totalUsers = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$todayUsers = $conn->query("SELECT COUNT(*) FROM users WHERE DATE(created_at) = CURDATE()")->fetchColumn();

// آمار سفارشات
$totalOrders = $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$pendingOrders = $conn->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();

// محصولات پرطرفدار
$popularProducts = $conn->query("SELECT id, title, rating_avg, rating_count FROM products WHERE rating_count > 0 ORDER BY rating_avg DESC, rating_count DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

// آخرین سفارشات
$recentOrders = $conn->query("SELECT o.id, o.total_price, o.status, o.created_at, u.first_name, u.last_name 
                             FROM orders o 
                             LEFT JOIN users u ON o.user_id = u.id 
                             ORDER BY o.created_at DESC 
                             LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

// آخرین کاربران
$recentUsers = $conn->query("SELECT id, username, first_name, last_name, created_at 
                            FROM users 
                            ORDER BY created_at DESC 
                            LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

Product::disconnect();

function getStatusBadge($status) {
    $statusClasses = [
            'pending' => 'bg-yellow-100 text-yellow-800',
            'paid' => 'bg-blue-100 text-blue-800',
            'shipped' => 'bg-purple-100 text-purple-800',
            'delivered' => 'bg-green-100 text-green-800',
            'canceled' => 'bg-red-100 text-red-800'
    ];
    return "<span class='px-2 py-1 rounded-full text-xs {$statusClasses[$status]}'>{$status}</span>";
}
?>

<div class="space-y-6">
    <!-- آمار سریع -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 hover-lift">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 text-blue-600 rounded-lg">
                    <i class="fas fa-box text-2xl"></i>
                </div>
                <div class="mr-4">
                    <h3 class="text-gray-500 text-sm">کل محصولات</h3>
                    <p class="text-2xl font-bold"><?= number_format($totalProducts) ?></p>
                    <div class="flex space-x-2 space-x-reverse text-xs text-gray-500 mt-1">
                        <span><?= $outOfStockProducts ?> ناموجود</span>
                        <span>•</span>
                        <span><?= $productsWithDiscount ?> دارای تخفیف</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 hover-lift">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 text-green-600 rounded-lg">
                    <i class="fas fa-users text-2xl"></i>
                </div>
                <div class="mr-4">
                    <h3 class="text-gray-500 text-sm">کاربران</h3>
                    <p class="text-2xl font-bold"><?= number_format($totalUsers) ?></p>
                    <div class="text-xs text-gray-500 mt-1">
                        <?= $todayUsers ?> کاربر امروز
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 hover-lift">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 text-purple-600 rounded-lg">
                    <i class="fas fa-shopping-cart text-2xl"></i>
                </div>
                <div class="mr-4">
                    <h3 class="text-gray-500 text-sm">سفارشات</h3>
                    <p class="text-2xl font-bold"><?= number_format($totalOrders) ?></p>
                    <div class="text-xs text-gray-500 mt-1">
                        <?= $pendingOrders ?> در انتظار پرداخت
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 hover-lift">
            <div class="flex items-center">
                <div class="p-3 bg-orange-100 text-orange-600 rounded-lg">
                    <i class="fas fa-wallet text-2xl"></i>
                </div>
                <div class="mr-4">
                    <h3 class="text-gray-500 text-sm">عملیات سریع</h3>
                    <p class="text-lg font-bold">مدیریت سیستم</p>
                    <div class="text-xs text-gray-500 mt-1">
                        دسترسی آسان
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- عملیات سریع و خلاصه -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- عملیات سریع -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="p-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold">عملیات سریع</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 gap-4">
                    <a href="?page=add_product" class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-center hover:bg-blue-100 transition group hover-lift">
                        <i class="fas fa-plus-circle text-blue-600 text-2xl mb-2"></i>
                        <p class="font-medium text-blue-800">افزودن محصول</p>
                    </a>

                    <a href="?page=products" class="bg-green-50 border border-green-200 rounded-lg p-4 text-center hover:bg-green-100 transition group hover-lift">
                        <i class="fas fa-list text-green-600 text-2xl mb-2"></i>
                        <p class="font-medium text-green-800">مدیریت محصولات</p>
                    </a>

                    <a href="?page=users" class="bg-purple-50 border border-purple-200 rounded-lg p-4 text-center hover:bg-purple-100 transition group hover-lift">
                        <i class="fas fa-users-cog text-purple-600 text-2xl mb-2"></i>
                        <p class="font-medium text-purple-800">مدیریت کاربران</p>
                    </a>

                    <a href="?page=orders" class="bg-orange-50 border border-orange-200 rounded-lg p-4 text-center hover:bg-orange-100 transition group hover-lift">
                        <i class="fas fa-clipboard-list text-orange-600 text-2xl mb-2"></i>
                        <p class="font-medium text-orange-800">مدیریت سفارشات</p>
                    </a>
                </div>
            </div>
        </div>

        <!-- محصولات پرطرفدار -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="p-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold">محصولات پرطرفدار</h3>
                <a href="?page=products" class="text-blue-600 text-sm hover:text-blue-800">مشاهده همه</a>
            </div>
            <div class="p-4">
                <?php if (!empty($popularProducts)): ?>
                    <div class="space-y-3">
                        <?php foreach ($popularProducts as $product): ?>
                            <div class="flex items-center justify-between p-3 border border-gray-100 rounded-lg hover:bg-gray-50 transition">
                                <div class="flex items-center space-x-3 space-x-reverse">
                                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-box text-blue-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-sm"><?= htmlspecialchars(mb_substr($product['title'], 0, 30)) ?><?= mb_strlen($product['title']) > 30 ? '...' : '' ?></p>
                                        <div class="flex items-center space-x-1 space-x-reverse text-xs text-gray-500">
                                        <span class="text-yellow-500">
                                            <?= str_repeat('★', floor($product['rating_avg'])) . str_repeat('☆', 5 - floor($product['rating_avg'])) ?>
                                        </span>
                                            <span>(<?= $product['rating_count'] ?>)</span>
                                        </div>
                                    </div>
                                </div>
                                <a href="?page=edit_product&id=<?= $product['id'] ?>" class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-chart-line text-3xl mb-3"></i>
                        <p>هنوز محصولی امتیاز نگرفته است</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- آخرین فعالیت‌ها -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- آخرین سفارشات -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="p-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold">آخرین سفارشات</h3>
                <a href="?page=orders" class="text-blue-600 text-sm hover:text-blue-800">مشاهده همه</a>
            </div>
            <div class="p-4">
                <?php if (!empty($recentOrders)): ?>
                    <div class="space-y-3">
                        <?php foreach ($recentOrders as $order): ?>
                            <div class="flex items-center justify-between p-3 border border-gray-100 rounded-lg hover:bg-gray-50 transition">
                                <div class="flex items-center space-x-3 space-x-reverse">
                                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-shopping-bag text-green-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-sm">سفارش #<?= $order['id'] ?></p>
                                        <div class="flex items-center space-x-2 space-x-reverse text-xs text-gray-500">
                                            <span><?= htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) ?></span>
                                            <span>•</span>
                                            <span><?= number_format($order['total_price']) ?> تومان</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2 space-x-reverse">
                                    <?= getStatusBadge($order['status']) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-shopping-cart text-3xl mb-3"></i>
                        <p>هنوز سفارشی ثبت نشده است</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- آخرین کاربران -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="p-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold">آخرین کاربران</h3>
                <a href="?page=users" class="text-blue-600 text-sm hover:text-blue-800">مشاهده همه</a>
            </div>
            <div class="p-4">
                <?php if (!empty($recentUsers)): ?>
                    <div class="space-y-3">
                        <?php foreach ($recentUsers as $user): ?>
                            <div class="flex items-center justify-between p-3 border border-gray-100 rounded-lg hover:bg-gray-50 transition">
                                <div class="flex items-center space-x-3 space-x-reverse">
                                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-user text-purple-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-sm"><?= htmlspecialchars($user['username']) ?></p>
                                        <p class="text-xs text-gray-500">
                                            <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="text-xs text-gray-500">
                                    <?= date('Y/m/d', strtotime($user['created_at'])) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-users text-3xl mb-3"></i>
                        <p>هنوز کاربری ثبت نام نکرده است</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>