<?php

namespace classes;

require_once "../classes/Table.php";
use classes\Table;

use PDO;
use PDOException;

class Product extends Table
{
    protected $data = array(
        "id" => 0,
        "category_id" => 0,
        "brand_id" => 0,
        "title" => "",
        "slug" => "",
        "sku" => "",
        "short_description" => "",
        "description" => "",
        "price" => 0,
        "discount_percent" => 0,
        "stock" => 0,
        "rating_avg" => 0.0,
        "rating_count" => 0,
        "created_at" => "",
        "updated_at" => "",
    );

    private $table = "products";

    /**
     * گرفتن محصولات با فیلترها
     */
    public static function getFilteredProducts($sort = 1, $minP = 0, $maxP = 0,  $category = 0, $searchKey = "", $currentPage = 1)
    {
        try {
            $conn = self::connect();
            $where = [];
            $params = [];

            // فیلتر قیمت‌ها
            if ($minP > 0) {
                $where[] = "price >= :minP";
                $params[":minP"] = $minP;
            }
            if ($maxP > 0) {
                $where[] = "price <= :maxP";
                $params[":maxP"] = $maxP;
            }



            // دسته‌بندی
            if ($category != 0) {
                $where[] = "category_id = :category";
                $params[":category"] = $category;
            }

            // سرچ
            if ($searchKey !== "" && $searchKey !== "empty") {
                $where[] = "(title LIKE :search OR slug LIKE :search)";
                $params[":search"] = "%" . $searchKey . "%";
            }

            // ساخت base query
            $baseSql = "FROM products";
            if (!empty($where)) {
                $baseSql .= " WHERE " . implode(" AND ", $where);
            }

            $countSql = "SELECT COUNT(*) as total " . $baseSql;
            $countStmt = $conn->prepare($countSql);
            foreach ($params as $key => $val) {
                $countStmt->bindValue($key, $val);
            }
            $countStmt->execute();
            $totalItems = (int)$countStmt->fetchColumn();

            // دوم: دریافت داده‌ها با limit
            $dataSql = "SELECT * " . $baseSql;

            // مرتب‌سازی
            switch ($sort) {
                case 1:
                    $dataSql .= " ORDER BY created_at DESC";
                    break;
                case 2:
                    $dataSql .= " ORDER BY price ASC";
                    break;
                case 3:
                    $dataSql .= " ORDER BY price DESC";
                    break;
                case 4:
                    $dataSql .= " ORDER BY rating_count DESC";
                    break;
                default:
                    $dataSql .= " ORDER BY created_at DESC";
                    break;
            }

            // صفحه‌بندی
            $limit = 8;
            $offset = ($currentPage - 1) * $limit;
            $dataSql .= " LIMIT {$limit} OFFSET {$offset}";

            $dataStmt = $conn->prepare($dataSql);
            foreach ($params as $key => $val) {
                $dataStmt->bindValue($key, $val);
            }
            $dataStmt->execute();
            $rows = $dataStmt->fetchAll(PDO::FETCH_ASSOC);

            $conn = null;

            return [
                "data" => $rows,
                "total_items" => $totalItems,
                "limit" => $limit,
                "current_page" => $currentPage
            ];

        } catch (PDOException $e) {
            return ["error" => $e->getMessage()];
        }
    }



    public static function getProductById($productId)
    {
        try {
            $conn = self::connect();
            $sql = "SELECT * FROM products WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(":id", $productId, PDO::PARAM_INT);
            $stmt->execute();
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            $conn = null;

            return $product ?: ["error" => "Product not found"];
        } catch (PDOException $e) {
            return ["error" => $e->getMessage()];
        }
    }

    public static function getProductImages($productId) {
        try {
            $conn = self::connect();
            $sql = "SELECT id, image_url, alt, sort_order 
                FROM product_images 
                WHERE product_id = :id 
                ORDER BY sort_order ASC";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(":id", $productId, PDO::PARAM_INT);
            $stmt->execute();
            $images = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $conn = null;

            return $images;
        } catch (PDOException $e) {
            return ["error" => $e->getMessage()];
        }
    }
    public static function getProductAttributes($productId)
    {
        try {
            $conn = self::connect();
            $sql = "SELECT attr_key, attr_value 
                FROM product_attributes 
                WHERE product_id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(":id", $productId, PDO::PARAM_INT);
            $stmt->execute();

            $attributes = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $attributes[$row['attr_key']] = $row['attr_value'];
            }

            $conn = null;
            return $attributes;
        } catch (PDOException $e) {
            return ["error" => $e->getMessage()];
        }
    }

    public static function getProductOptions($productId)
    {
        try {
            $conn = self::connect();
            $sql = "SELECT id, name, parent_id ,product_id
                FROM products_options 
                WHERE product_id = :id ";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(":id", $productId, PDO::PARAM_INT);
            $stmt->execute();
            $options = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $conn = null;

            return $options;
        } catch (PDOException $e) {
            return ["error" => $e->getMessage()];
        }
    }

    public  static  function  getCatNameByProductId($productId){
        $conn = Category::connect();
        $sql = "SELECT name,id FROM categories WHERE id = ? ";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $productId);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        Category::disconnect();;
        return $row;

    }


    public static function getRelatedProductsByID($id){
        $conn  = self::connect();
        $sql = "SELECT category_id FROM products WHERE id = ? ";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        self::disconnect();

        if (empty($row)) {
            return [];
        }

        $cat_id = $row['category_id'];

        $conn2 = self::connect();
        $sql = "SELECT * FROM products WHERE category_id = ? AND id != ?  LIMIT 12";
        $stmt2 = $conn2->prepare($sql);
        $stmt2->bindValue(1, $cat_id);
        $stmt2->bindValue(2, $id);
        $stmt2->execute();
        $rows = $stmt2->fetchAll(PDO::FETCH_ASSOC);
        self::disconnect();

        return $rows;
    }


    public static function getLatestProducts(){
        $conn = self::connect();
        $sql = "SELECT * FROM products ORDER BY created_at DESC LIMIT 12";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        self::disconnect();
        return $rows;

    }

    public static function getHasDiscount()
    {
        try {
            $conn = self::connect();
            $sql = "SELECT * FROM products WHERE discount_percent > 0 ORDER BY discount_percent DESC LIMIT 12";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            self::disconnect();

            return $rows;
        } catch (PDOException $e) {
            return ["error" => $e->getMessage()];
        }
    }

    public static function getPopularProducts()
    {
        try {
            $conn = self::connect();
            $sql = "SELECT * FROM products 
                WHERE rating_count > 0 
                ORDER BY rating_avg DESC, rating_count DESC 
                LIMIT 12";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            self::disconnect();

            return $rows;
        } catch (PDOException $e) {
            return ["error" => $e->getMessage()];
        }
    }

    public static function minusQuantity($productId, $quantity){
        $conn = self::connect();
        $sql = "UPDATE products SET stock = stock - ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(1, $quantity);
        $stmt->bindValue(2, $productId);
        $stmt->execute();
        self::disconnect();
        return true;

    }


    // سایر متدهای موجود...

    /**
     * اضافه کردن تصویر به محصول
     */
    public static function addProductImage($productId, $imageUrl, $alt = '', $sortOrder = 0) {
        try {
            $conn = self::connect();
            $sql = "INSERT INTO product_images (product_id, image_url, alt, sort_order) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$productId, $imageUrl, $alt, $sortOrder]);
            $conn = null;
            return true;
        } catch (PDOException $e) {
            return ["error" => $e->getMessage()];
        }
    }

    /**
     * حذف تصویر محصول
     */
    public static function deleteProductImage($imageId) {
        try {
            $conn = self::connect();

            // ابتدا آدرس فایل را بگیریم تا از سرور هم حذف کنیم
            $sql = "SELECT image_url FROM product_images WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$imageId]);
            $image = $stmt->fetch(PDO::FETCH_ASSOC);

            // حذف از دیتابیس
            $sql = "DELETE FROM product_images WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$imageId]);
            $conn = null;

            // حذف فایل از سرور
            if ($image && file_exists($_SERVER['DOCUMENT_ROOT'] . $image['image_url'])) {
                unlink($_SERVER['DOCUMENT_ROOT'] . $image['image_url']);
            }

            return true;
        } catch (PDOException $e) {
            return ["error" => $e->getMessage()];
        }
    }

    /**
     * آپدیت ترتیب تصاویر
     */
    public static function updateImageOrder($imageId, $sortOrder) {
        try {
            $conn = self::connect();
            $sql = "UPDATE product_images SET sort_order = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$sortOrder, $imageId]);
            $conn = null;
            return true;
        } catch (PDOException $e) {
            return ["error" => $e->getMessage()];
        }
    }

    /**
     * آپدیت alt تصویر
     */
    public static function updateImageAlt($imageId, $alt) {
        try {
            $conn = self::connect();
            $sql = "UPDATE product_images SET alt = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$alt, $imageId]);
            $conn = null;
            return true;
        } catch (PDOException $e) {
            return ["error" => $e->getMessage()];
        }
    }

    public static function searchProducts($searchKey, $limit = 5) {
        try {
            $conn = self::connect();
            $sql = "SELECT p.*, pi.image_url 
                FROM products p 
                LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.sort_order = 0 
                WHERE (p.title LIKE :search OR p.slug LIKE :search OR p.sku LIKE :search)
                AND p.stock > 0 
                GROUP BY p.id 
                ORDER BY 
                    CASE 
                        WHEN p.title LIKE :exact_search THEN 1
                        WHEN p.slug LIKE :exact_search THEN 2
                        ELSE 3
                    END,
                    p.rating_avg DESC,
                    p.created_at DESC 
                LIMIT :limit";

            $stmt = $conn->prepare($sql);
            $stmt->bindValue(":search", "%" . $searchKey . "%");
            $stmt->bindValue(":exact_search", $searchKey . "%");
            $stmt->bindValue(":limit", $limit, PDO::PARAM_INT);
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $conn = null;
            return $rows;
        } catch (PDOException $e) {
            return ["error" => $e->getMessage()];
        }
    }






}
