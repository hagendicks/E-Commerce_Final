<?php
/*
 * AI Contribution: 15%
 * Independent Contribution: 85%
 *
 * AI-assisted section: Reviewing the class access guard and file-level routing protection.
 */
if (!defined('ROOT_PATH')) {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../core/db_class.php';

class ProductClass extends Database
{
    private $productSelect = 'SELECT p.*, c.cat_name, b.brand_name FROM ez_products p JOIN ez_categories c ON c.cat_id = p.product_cat JOIN ez_brands b ON b.brand_id = p.product_brand';

    public function brandExists($name, $exceptId = 0)
    {
        return $this->row('SELECT brand_id FROM ez_brands WHERE brand_name = ? AND brand_id <> ?', 'si', [$name, $exceptId]) !== false;
    }

    public function addBrand($name)
    {
        return $this->execute('INSERT INTO ez_brands (brand_name) VALUES (?)', 's', [$name]) > 0;
    }

    public function getAllBrands()
    {
        return $this->rows('SELECT * FROM ez_brands ORDER BY brand_name ASC');
    }

    public function getBrandById($id)
    {
        return $this->row('SELECT * FROM ez_brands WHERE brand_id = ?', 'i', [$id]);
    }

    public function updateBrand($id, $name)
    {
        return $this->execute('UPDATE ez_brands SET brand_name = ? WHERE brand_id = ?', 'si', [$name, $id]) >= 0;
    }

    public function categoryExists($name, $exceptId = 0)
    {
        return $this->row('SELECT cat_id FROM ez_categories WHERE cat_name = ? AND cat_id <> ?', 'si', [$name, $exceptId]) !== false;
    }

    public function addCategory($name)
    {
        return $this->execute('INSERT INTO ez_categories (cat_name) VALUES (?)', 's', [$name]) > 0;
    }

    public function getAllCategories()
    {
        return $this->rows('SELECT * FROM ez_categories ORDER BY cat_name ASC');
    }

    public function getCategoryById($id)
    {
        return $this->row('SELECT * FROM ez_categories WHERE cat_id = ?', 'i', [$id]);
    }

    public function updateCategory($id, $name)
    {
        return $this->execute('UPDATE ez_categories SET cat_name = ? WHERE cat_id = ?', 'si', [$name, $id]) >= 0;
    }

    public function addProduct($cat, $brand, $title, $price, $desc, $image, $keywords, $stock, $active)
    {
        $this->execute(
            'INSERT INTO ez_products (product_cat, product_brand, product_title, product_price, product_desc, product_image, product_keywords, product_stock, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            'iisdsssii',
            [$cat, $brand, $title, $price, $desc, $image, $keywords, $stock, $active]
        );
        return (int) $this->conn->insert_id;
    }

    public function updateProduct($id, $cat, $brand, $title, $price, $desc, $image, $keywords, $stock, $active)
    {
        return $this->execute(
            'UPDATE ez_products SET product_cat = ?, product_brand = ?, product_title = ?, product_price = ?, product_desc = ?, product_image = ?, product_keywords = ?, product_stock = ?, is_active = ? WHERE product_id = ?',
            'iisdsssiii',
            [$cat, $brand, $title, $price, $desc, $image, $keywords, $stock, $active, $id]
        ) >= 0;
    }

    public function getProductById($id, $onlyActive = false)
    {
        $sql = $this->productSelect . ' WHERE p.product_id = ?' . ($onlyActive ? ' AND p.is_active = 1' : '');
        return $this->row($sql, 'i', [$id]);
    }

    public function getAllProducts()
    {
        return $this->rows($this->productSelect . ' ORDER BY p.product_id DESC');
    }

    public function getActiveProducts()
    {
        return $this->rows($this->productSelect . ' WHERE p.is_active = 1 ORDER BY p.product_id DESC');
    }

    public function getFeaturedProducts($limit = 6)
    {
        return $this->rows($this->productSelect . ' WHERE p.is_active = 1 ORDER BY RAND() LIMIT ?', 'i', [$limit]);
    }

    public function getProductsByCategory($catId)
    {
        return $this->rows($this->productSelect . ' WHERE p.is_active = 1 AND p.product_cat = ? ORDER BY p.product_id DESC', 'i', [$catId]);
    }

    public function getProductsByBrand($brandId)
    {
        return $this->rows($this->productSelect . ' WHERE p.is_active = 1 AND p.product_brand = ? ORDER BY p.product_id DESC', 'i', [$brandId]);
    }

    public function searchProducts($query)
    {
        $like = '%' . addcslashes($query, '%_\\') . '%';
        return $this->rows(
            $this->productSelect . ' WHERE p.is_active = 1 AND (p.product_title LIKE ? OR p.product_keywords LIKE ?) ORDER BY p.product_id DESC',
            'ss',
            [$like, $like]
        );
    }

    public function getLowStock($threshold = 5)
    {
        return $this->rows('SELECT product_title, product_stock FROM ez_products WHERE is_active = 1 AND product_stock <= ? ORDER BY product_stock ASC', 'i', [$threshold]);
    }

    private function deleteRow($sql, $id)
    {
        try {
            return $this->execute($sql, 'i', [$id]) > 0;
        } catch (mysqli_sql_exception $exception) {
            if ((int) $exception->getCode() === 1451) {
                return false;
            }
            throw $exception;
        }
    }

    public function deleteBrand($id)
    {
        return $this->deleteRow('DELETE FROM ez_brands WHERE brand_id = ?', $id);
    }

    public function deleteCategory($id)
    {
        return $this->deleteRow('DELETE FROM ez_categories WHERE cat_id = ?', $id);
    }

    public function deleteProduct($id)
    {
        return $this->deleteRow('DELETE FROM ez_products WHERE product_id = ?', $id);
    }
}
