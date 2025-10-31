<?php
require_once "../includes/includes2.php";

// پردازش عملیات
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $conn = Users::connect();
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    Users::disconnect();
    echo "<script>alert('کاربر با موفقیت حذف شد'); window.location.href='?page=users';</script>";
}

// دریافت کاربران
$conn = Users::connect();
$stmt = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
Users::disconnect();
?>

<div class="bg-white rounded-lg shadow-sm border border-gray-200">
    <div class="p-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold">لیست کاربران</h3>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
            <tr>
                <th class="p-3 text-right">شناسه</th>
                <th class="p-3 text-right">نام کاربری</th>
                <th class="p-3 text-right">ایمیل</th>
                <th class="p-3 text-right">نام</th>
                <th class="p-3 text-right">نقش</th>
                <th class="p-3 text-right">تاریخ ثبت‌نام</th>
                <th class="p-3 text-right">عملیات</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="p-3"><?= $user['id'] ?></td>
                    <td class="p-3"><?= htmlspecialchars($user['username']) ?></td>
                    <td class="p-3"><?= htmlspecialchars($user['email']) ?></td>
                    <td class="p-3"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></td>
                    <td class="p-3">
                        <span class="px-2 py-1 rounded-full text-xs <?= $user['role'] == 1 ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800' ?>">
                            <?= $user['role'] == 1 ? 'ادمین' : 'کاربر عادی' ?>
                        </span>
                    </td>
                    <td class="p-3"><?= $user['created_at'] ?></td>
                    <td class="p-3">
                        <div class="flex space-x-2 space-x-reverse">
                            <button onclick="confirmDelete('کاربر', <?= $user['id'] ?>)" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition">
                                <i class="fas fa-trash ml-1"></i>
                                حذف
                            </button>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>