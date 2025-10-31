<?php

require_once "../includes/includes2.php";
use classes\Product;

// پردازش فرم
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $conn = Product::connect();

    $stmt = $conn->prepare("INSERT INTO products (category_id, brand_id, title, slug, sku, short_description, description, price, discount_percent, stock) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $slug = str_replace(' ', '-', $_POST['title']);

    $stmt->execute([
        $_POST['category_id'],
        $_POST['brand_id'],
        $_POST['title'],
        $slug,
        $_POST['sku'],
        $_POST['short_description'],
        $_POST['description'],
        $_POST['price'],
        $_POST['discount_percent'],
        $_POST['stock']
    ]);

    Product::disconnect();

    echo "<script>alert('محصول با موفقیت اضافه شد'); window.location.href='?page=products';</script>";
}

// دریافت دسته‌بندی‌ها و برندها
$conn = Product::connect();
$categories = $conn->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
$brands = $conn->query("SELECT * FROM brands")->fetchAll(PDO::FETCH_ASSOC);
Product::disconnect();
?>

<div class="bg-white rounded-lg shadow-sm border border-gray-200">
    <div class="p-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold">افزودن محصول جدید</h3>
    </div>

    <form method="POST" class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">عنوان محصول</label>
                <input type="text" name="title" required class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">دسته‌بندی</label>
                <select name="category_id" required class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">انتخاب کنید</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">برند</label>
                <select name="brand_id" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">بدون برند</option>
                    <?php foreach ($brands as $brand): ?>
                        <option value="<?= $brand['id'] ?>"><?= htmlspecialchars($brand['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">SKU</label>
                <input type="text" name="sku" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">توضیحات کوتاه</label>
                <textarea name="short_description" rows="2" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">توضیحات کامل</label>
                <textarea name="description" rows="5" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">قیمت (تومان)</label>
                <input type="number" name="price" required class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">درصد تخفیف</label>
                <input type="number" name="discount_percent" value="0" min="0" max="100" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">موجودی</label>
                <input type="number" name="stock" value="0" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
        </div>

        <div class="mt-6 flex space-x-4 space-x-reverse">
            <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-save ml-2"></i>
                ذخیره محصول
            </button>
            <a href="?page=products" class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 transition">
                <i class="fas fa-times ml-2"></i>
                انصراف
            </a>
        </div>
    </form>
</div>