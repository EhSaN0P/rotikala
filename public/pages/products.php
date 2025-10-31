<?php
require_once "../includes/includes2.php";
use classes\Product;

// بررسی وجود ID محصول
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('شناسه محصول مشخص نشده است'); window.location.href='?page=products';</script>";
    exit();
}

$productId = intval($_GET['id']);

// دریافت اطلاعات محصول
$product = Product::getProductById($productId);
if (isset($product['error']) || empty($product)) {
    echo "<script>alert('محصول یافت نشد'); window.location.href='?page=products';</script>";
    exit();
}

// دریافت دسته‌بندی‌ها و برندها
$conn = Product::connect();
$categories = $conn->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
$brands = $conn->query("SELECT * FROM brands")->fetchAll(PDO::FETCH_ASSOC);

// پردازش فرم ویرایش محصول
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_form'])) {
    try {
        $slug = str_replace(' ', '-', $_POST['title']);

        $stmt = $conn->prepare("UPDATE products SET 
            category_id = ?, 
            brand_id = ?, 
            title = ?, 
            slug = ?, 
            sku = ?, 
            short_description = ?, 
            description = ?, 
            price = ?, 
            discount_percent = ?, 
            stock = ?,
            updated_at = NOW()
            WHERE id = ?");

        $stmt->execute([
                $_POST['category_id'],
                $_POST['brand_id'] ?: null,
                $_POST['title'],
                $slug,
                $_POST['sku'],
                $_POST['short_description'],
                $_POST['description'],
                $_POST['price'],
                $_POST['discount_percent'],
                $_POST['stock'],
                $productId
        ]);

        echo "<script>alert('محصول با موفقیت ویرایش شد');</script>";

    } catch (PDOException $e) {
        echo "<script>alert('خطا در ویرایش محصول: " . $e->getMessage() . "');</script>";
    }
}

// پردازش آپلود تصویر جدید
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['new_image']) && $_FILES['new_image']['error'] != 4) {
    $uploadResult = handleImageUpload($productId);
    if ($uploadResult['success']) {
        echo "<script>alert('تصویر با موفقیت آپلود شد');</script>";
    } else {
        echo "<script>alert('خطا در آپلود تصویر: " . $uploadResult['error'] . "');</script>";
    }
}

// پردازش حذف تصویر
if (isset($_GET['delete_image'])) {
    $imageId = intval($_GET['delete_image']);
    $result = Product::deleteProductImage($imageId);
    if ($result === true) {
        echo "<script>alert('تصویر با موفقیت حذف شد'); window.location.href='?page=edit_product&id=" . $productId . "';</script>";
    } else {
        echo "<script>alert('خطا در حذف تصویر');</script>";
    }
}

// پردازش آپدیت alt تصویر
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_image_alt'])) {
    $imageId = intval($_POST['image_id']);
    $alt = $_POST['image_alt'];
    $result = Product::updateImageAlt($imageId, $alt);
    if ($result === true) {
        echo "<script>alert('توضیح تصویر به روز شد');</script>";
    } else {
        echo "<script>alert('خطا در به روزرسانی توضیح تصویر');</script>";
    }
}

Product::disconnect();

// تابع هندل آپلود تصویر
function handleImageUpload($productId) {
    $targetDir = $_SERVER['DOCUMENT_ROOT'] . "/assets/images/products/";

    // ایجاد پوشه اگر وجود ندارد
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $fileName = uniqid() . '_' . basename($_FILES["new_image"]["name"]);
    $targetFile = $targetDir . $fileName;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // چک کردن اینکه فایل تصویر است
    $check = getimagesize($_FILES["new_image"]["tmp_name"]);
    if ($check === false) {
        return ["success" => false, "error" => "فایل انتخاب شده یک تصویر نیست"];
    }

    // چک کردن سایز فایل (حداکثر 5MB)
    if ($_FILES["new_image"]["size"] > 5000000) {
        return ["success" => false, "error" => "حجم فایل بسیار زیاد است (حداکثر 5MB)"];
    }

    // اجازه فرمت‌های خاص
    $allowedFormats = ["jpg", "jpeg", "png", "gif"];
    if (!in_array($imageFileType, $allowedFormats)) {
        return ["success" => false, "error" => "فقط فایل‌های JPG, JPEG, PNG & GIF مجاز هستند"];
    }

    // آپلود فایل
    if (move_uploaded_file($_FILES["new_image"]["tmp_name"], $targetFile)) {
        // ذخیره در دیتابیس
        $imageUrl = "/assets/images/products/" . $fileName;
        $result = Product::addProductImage($productId, $imageUrl, $_POST['image_alt'] ?? '');

        if ($result === true) {
            return ["success" => true, "file" => $imageUrl];
        } else {
            // اگر ذخیره در دیتابیس شکست خورد، فایل آپلودی را حذف کن
            unlink($targetFile);
            return ["success" => false, "error" => "خطا در ذخیره اطلاعات تصویر در دیتابیس"];
        }
    } else {
        return ["success" => false, "error" => "خطا در آپلود فایل"];
    }
}
?>

<div class="bg-white rounded-lg shadow-sm border border-gray-200">
    <div class="p-4 border-b border-gray-200 flex justify-between items-center">
        <h3 class="text-lg font-semibold">ویرایش محصول</h3>
        <div class="flex items-center space-x-2 space-x-reverse text-sm text-gray-600">
            <span>شناسه محصول:</span>
            <span class="bg-gray-100 px-2 py-1 rounded">#<?= $product['id'] ?></span>
        </div>
    </div>

    <form method="POST" class="p-6" enctype="multipart/form-data">
        <input type="hidden" name="product_form" value="1">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- عنوان محصول -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">عنوان محصول *</label>
                <input type="text" name="title" value="<?= htmlspecialchars($product['title']) ?>" required
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- دسته‌بندی -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">دسته‌بندی *</label>
                <select name="category_id" required
                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">انتخاب کنید</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category['id'] ?>" <?= $category['id'] == $product['category_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- برند -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">برند</label>
                <select name="brand_id"
                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">بدون برند</option>
                    <?php foreach ($brands as $brand): ?>
                        <option value="<?= $brand['id'] ?>" <?= $brand['id'] == $product['brand_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($brand['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- SKU -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">SKU</label>
                <input type="text" name="sku" value="<?= htmlspecialchars($product['sku'] ?? '') ?>"
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- قیمت -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">قیمت (تومان) *</label>
                <input type="number" name="price" value="<?= $product['price'] ?>" required
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- درصد تخفیف -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">درصد تخفیف</label>
                <input type="number" name="discount_percent" value="<?= $product['discount_percent'] ?>" min="0" max="100"
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- موجودی -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">موجودی</label>
                <input type="number" name="stock" value="<?= $product['stock'] ?>"
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- امتیاز و اطلاعات -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">امتیاز محصول</label>
                <div class="bg-gray-50 p-3 rounded-lg">
                    <div class="flex items-center space-x-2 space-x-reverse">
                        <div class="text-yellow-500 text-lg">
                            <?php
                            $rating = $product['rating_avg'] ?? 0;
                            for ($i = 1; $i <= 5; $i++):
                                if ($i <= $rating):
                                    echo '★';
                                else:
                                    echo '☆';
                                endif;
                            endfor;
                            ?>
                        </div>
                        <span class="text-gray-600">(<?= $rating ?> از 5)</span>
                    </div>
                    <div class="text-sm text-gray-500 mt-1">
                        <?= $product['rating_count'] ?? 0 ?> نظر
                    </div>
                </div>
            </div>

            <!-- توضیحات کوتاه -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">توضیحات کوتاه</label>
                <textarea name="short_description" rows="3"
                          class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"><?= htmlspecialchars($product['short_description'] ?? '') ?></textarea>
            </div>

            <!-- توضیحات کامل -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">توضیحات کامل</label>
                <textarea name="description" rows="8"
                          class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
            </div>
        </div>

        <!-- دکمه‌های عملیات -->
        <div class="mt-8 flex space-x-4 space-x-reverse">
            <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition flex items-center">
                <i class="fas fa-save ml-2"></i>
                ذخیره تغییرات محصول
            </button>

            <a href="?page=products" class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 transition flex items-center">
                <i class="fas fa-times ml-2"></i>
                انصراف
            </a>

            <a href="product-detail.php?product_id=<?= $product['id'] ?>" target="_blank" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition flex items-center">
                <i class="fas fa-eye ml-2"></i>
                مشاهده در سایت
            </a>
        </div>
    </form>
</div>

<!-- بخش مدیریت تصاویر محصول -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 mt-6">
    <div class="p-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold">مدیریت تصاویر محصول</h3>
    </div>

    <div class="p-6">
        <!-- فرم آپلود تصویر جدید -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <h4 class="font-semibold text-blue-800 mb-3">افزودن تصویر جدید</h4>
            <form method="POST" enctype="multipart/form-data" class="flex flex-col md:flex-row gap-4 items-end">
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 mb-2">انتخاب فایل تصویر</label>
                    <input type="file" name="new_image" accept="image/*"
                           class="w-full p-2 border border-gray-300 rounded-lg">
                    <p class="text-xs text-gray-500 mt-1">فرمت‌های مجاز: JPG, JPEG, PNG, GIF - حداکثر سایز: 5MB</p>
                </div>

                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 mb-2">توضیح تصویر (Alt Text)</label>
                    <input type="text" name="image_alt" placeholder="توضیح مختصر درباره تصویر"
                           class="w-full p-2 border border-gray-300 rounded-lg">
                </div>

                <div>
                    <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                        <i class="fas fa-upload ml-2"></i>
                        آپلود تصویر
                    </button>
                </div>
            </form>
        </div>

        <!-- نمایش تصاویر موجود -->
        <?php
        $images = Product::getProductImages($productId);
        if (!empty($images) && !isset($images['error'])):
            ?>
            <h4 class="font-semibold mb-4">تصاویر موجود (<?= count($images) ?> تصویر)</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($images as $image): ?>
                    <div class="border border-gray-200 rounded-lg p-3 hover:shadow-md transition">
                        <div class="relative">
                            <img src="<?= $image['image_url'] ?>" alt="<?= htmlspecialchars($image['alt']) ?>"
                                 class="w-full h-48 object-cover rounded mb-3">

                            <div class="absolute top-2 left-2">
                                <span class="bg-black bg-opacity-50 text-white px-2 py-1 rounded text-xs">
                                    اولویت: <?= $image['sort_order'] ?>
                                </span>
                            </div>

                            <div class="absolute top-2 right-2 flex space-x-1 space-x-reverse">
                                <a href="?page=edit_product&id=<?= $productId ?>&delete_image=<?= $image['id'] ?>"
                                   onclick="return confirm('آیا از حذف این تصویر مطمئن هستید؟')"
                                   class="bg-red-500 text-white p-1 rounded hover:bg-red-600 transition">
                                    <i class="fas fa-trash text-xs"></i>
                                </a>
                            </div>
                        </div>

                        <form method="POST" class="mt-2">
                            <input type="hidden" name="update_image_alt" value="1">
                            <input type="hidden" name="image_id" value="<?= $image['id'] ?>">
                            <label class="block text-xs text-gray-600 mb-1">توضیح تصویر:</label>
                            <input type="text" name="image_alt" value="<?= htmlspecialchars($image['alt']) ?>"
                                   class="w-full p-2 border border-gray-300 rounded text-sm mb-2">
                            <button type="submit" class="w-full bg-blue-500 text-white py-1 rounded text-xs hover:bg-blue-600 transition">
                                به‌روزرسانی توضیح
                            </button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-images text-4xl mb-4"></i>
                <p>هنوز تصویری برای این محصول اضافه نشده است</p>
                <p class="text-sm mt-2">از فرم بالا برای افزودن اولین تصویر استفاده کنید</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- بخش ویژگی‌های محصول -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 mt-6">
    <div class="p-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold">ویژگی‌های محصول</h3>
    </div>

    <div class="p-6">
        <?php
        $attributes = Product::getProductAttributes($productId);
        if (!empty($attributes) && !isset($attributes['error'])):
            ?>
            <div class="space-y-3">
                <?php foreach ($attributes as $key => $value): ?>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="font-medium"><?= htmlspecialchars($key) ?></span>
                        <span class="text-gray-600"><?= htmlspecialchars($value) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-tags text-4xl mb-4"></i>
                <p>ویژگی‌ای برای این محصول تعریف نشده است</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- بخش گزینه‌های محصول -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 mt-6">
    <div class="p-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold">گزینه‌های محصول</h3>
    </div>

    <div class="p-6">
        <?php
        $options = Product::getProductOptions($productId);
        if (!empty($options) && !isset($options['error'])):

            // گروه‌بندی گزینه‌ها
            $optionGroups = [];
            foreach ($options as $option) {
                if ($option['parent_id'] == 0) {
                    $optionGroups[$option['id']] = [
                            'name' => $option['name'],
                            'children' => []
                    ];
                }
            }

            foreach ($options as $option) {
                if ($option['parent_id'] != 0 && isset($optionGroups[$option['parent_id']])) {
                    $optionGroups[$option['parent_id']]['children'][] = $option;
                }
            }
            ?>
            <div class="space-y-4">
                <?php foreach ($optionGroups as $groupId => $group): ?>
                    <div class="border border-gray-200 rounded-lg p-4">
                        <h4 class="font-semibold mb-3 text-blue-600"><?= htmlspecialchars($group['name']) ?></h4>
                        <div class="flex flex-wrap gap-2">
                            <?php foreach ($group['children'] as $child): ?>
                                <span class="bg-gray-100 px-3 py-1 rounded-full text-sm border">
                            <?= htmlspecialchars($child['name']) ?>
                        </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-list-alt text-4xl mb-4"></i>
                <p>گزینه‌ای برای این محصول تعریف نشده است</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    // محاسبه قیمت با تخفیف
    function calculateFinalPrice() {
        const price = parseFloat(document.querySelector('input[name="price"]').value) || 0;
        const discount = parseFloat(document.querySelector('input[name="discount_percent"]').value) || 0;

        if (price > 0 && discount > 0) {
            const finalPrice = price - (price * discount / 100);
            // می‌توانید این مقدار را در یک عنصر نمایش دهید
            console.log('قیمت نهایی با تخفیف:', finalPrice.toLocaleString() + ' تومان');
        }
    }

    // اضافه کردن event listener برای محاسبه قیمت
    document.querySelector('input[name="price"]').addEventListener('input', calculateFinalPrice);
    document.querySelector('input[name="discount_percent"]').addEventListener('input', calculateFinalPrice);
</script>