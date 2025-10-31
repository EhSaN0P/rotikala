<?php
require_once "../includes/includes2.php";
use classes\Product;
// دریافت سفارشات
$conn = Product::connect();
$stmt = $conn->query("SELECT o.*, u.first_name, u.last_name FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
Product::disconnect();
?>

<div class="bg-white rounded-lg shadow-sm border border-gray-200">
    <div class="p-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold">لیست سفارشات</h3>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
            <tr>
                <th class="p-3 text-right">شناسه</th>
                <th class="p-3 text-right">کاربر</th>
                <th class="p-3 text-right">مبلغ کل</th>
                <th class="p-3 text-right">وضعیت</th>
                <th class="p-3 text-right">تاریخ سفارش</th>
                <th class="p-3 text-right">عملیات</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($orders as $order): ?>
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="p-3"><?= $order['id'] ?></td>
                    <td class="p-3"><?= htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) ?></td>
                    <td class="p-3"><?= number_format($order['total_price']) ?> تومان</td>
                    <td class="p-3">
                        <span class="px-2 py-1 rounded-full text-xs
                            <?= $order['status'] == 'pending' ? 'bg-yellow-100 text-yellow-800' :
                            ($order['status'] == 'paid' ? 'bg-blue-100 text-blue-800' :
                                ($order['status'] == 'shipped' ? 'bg-purple-100 text-purple-800' :
                                    ($order['status'] == 'delivered' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'))) ?>">
                            <?= $order['status'] ?>
                        </span>
                    </td>
                    <td class="p-3"><?= jdate('Y/m-d H:i', $order['created_at']) ?></td>
                    <td class="p-3">
                        <button class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 transition">
                            <i class="fas fa-eye ml-1"></i>
                            مشاهده
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>