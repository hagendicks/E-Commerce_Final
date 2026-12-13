<?php
/*
 * AI Contribution: 15%
 * Independent Contribution: 85%
 *
 * AI-assisted section: Reviewing controller access protection and request coordination.
 */
if (!defined('ROOT_PATH')) {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../classes/ProductClass.php';

class ProductController
{
    private $products;

    public function __construct()
    {
        $this->products = new ProductClass();
    }

    private function checkName($name, $label)
    {
        if ($name === '' || mb_strlen($name) > 100) {
            return $label . ' name must be between 1 and 100 characters.';
        }
        return null;
    }

    public function addBrand($name)
    {
        $problem = $this->checkName($name, 'Breed');
        if ($problem) {
            return ['success' => false, 'error' => $problem];
        }
        if ($this->products->brandExists($name)) {
            return ['success' => false, 'error' => 'That breed already exists.'];
        }
        $this->products->addBrand($name);
        return ['success' => true];
    }

    public function getAllBrands()
    {
        return $this->products->getAllBrands();
    }

    public function getBrandById($id)
    {
        return $this->products->getBrandById($id);
    }

    public function updateBrand($id, $name)
    {
        $problem = $this->checkName($name, 'Breed');
        if ($problem) {
            return ['success' => false, 'error' => $problem];
        }
        if (!$this->products->getBrandById($id)) {
            return ['success' => false, 'error' => 'Breed not found.'];
        }
        if ($this->products->brandExists($name, $id)) {
            return ['success' => false, 'error' => 'That breed already exists.'];
        }
        $this->products->updateBrand($id, $name);
        return ['success' => true];
    }

    public function addCategory($name)
    {
        $problem = $this->checkName($name, 'Category');
        if ($problem) {
            return ['success' => false, 'error' => $problem];
        }
        if ($this->products->categoryExists($name)) {
            return ['success' => false, 'error' => 'That category already exists.'];
        }
        $this->products->addCategory($name);
        return ['success' => true];
    }

    public function getAllCategories()
    {
        return $this->products->getAllCategories();
    }

    public function getCategoryById($id)
    {
        return $this->products->getCategoryById($id);
    }

    public function updateCategory($id, $name)
    {
        $problem = $this->checkName($name, 'Category');
        if ($problem) {
            return ['success' => false, 'error' => $problem];
        }
        if (!$this->products->getCategoryById($id)) {
            return ['success' => false, 'error' => 'Category not found.'];
        }
        if ($this->products->categoryExists($name, $id)) {
            return ['success' => false, 'error' => 'That category already exists.'];
        }
        $this->products->updateCategory($id, $name);
        return ['success' => true];
    }

    private function checkProduct(array $d)
    {
        $errors = [];
        if (!$this->products->getCategoryById($d['cat'])) {
            $errors[] = 'Choose a valid category.';
        }
        if (!$this->products->getBrandById($d['brand'])) {
            $errors[] = 'Choose a valid breed.';
        }
        if (mb_strlen($d['title']) < 2 || mb_strlen($d['title']) > 200) {
            $errors[] = 'Title must be between 2 and 200 characters.';
        }
        if (!is_numeric($d['price']) || (float) $d['price'] <= 0 || (float) $d['price'] > 99999999) {
            $errors[] = 'Price must be a positive number.';
        }
        if (!ctype_digit((string) $d['stock']) || strlen((string) $d['stock']) > 9) {
            $errors[] = 'Stock must be a whole number.';
        }
        if (mb_strlen($d['keywords']) > 255) {
            $errors[] = 'Keywords must be at most 255 characters.';
        }
        return $errors;
    }

    public function addProduct(array $d)
    {
        $errors = $this->checkProduct($d);
        if ($errors) {
            return ['success' => false, 'errors' => $errors];
        }
        $id = $this->products->addProduct($d['cat'], $d['brand'], $d['title'], (float) $d['price'], $d['desc'], $d['image'], $d['keywords'], (int) $d['stock'], $d['active']);
        return ['success' => true, 'product_id' => $id];
    }

    public function updateProduct($id, array $d)
    {
        if (!$this->products->getProductById($id)) {
            return ['success' => false, 'error' => 'Product not found.'];
        }
        $errors = $this->checkProduct($d);
        if ($errors) {
            return ['success' => false, 'errors' => $errors];
        }
        $this->products->updateProduct($id, $d['cat'], $d['brand'], $d['title'], (float) $d['price'], $d['desc'], $d['image'], $d['keywords'], (int) $d['stock'], $d['active']);
        return ['success' => true];
    }

    public function getProductById($id, $onlyActive = false)
    {
        return $this->products->getProductById($id, $onlyActive);
    }

    public function getAllProducts()
    {
        return $this->products->getAllProducts();
    }

    public function getActiveProducts()
    {
        return $this->products->getActiveProducts();
    }

    public function getFeaturedProducts($limit = 6)
    {
        return $this->products->getFeaturedProducts((int) $limit);
    }

    public function getProductsByCategory($catId)
    {
        return $this->products->getProductsByCategory((int) $catId);
    }

    public function getProductsByBrand($brandId)
    {
        return $this->products->getProductsByBrand((int) $brandId);
    }

    public function searchProducts($query)
    {
        return $this->products->searchProducts($query);
    }

    public function getLowStock()
    {
        return $this->products->getLowStock(5);
    }

    public function deleteBrand($id)
    {
        if (!$this->products->deleteBrand($id)) {
            return ['success' => false, 'error' => 'This breed is used by products and cannot be deleted.'];
        }
        return ['success' => true];
    }

    public function deleteCategory($id)
    {
        if (!$this->products->deleteCategory($id)) {
            return ['success' => false, 'error' => 'This category is used by products or animal records and cannot be deleted.'];
        }
        return ['success' => true];
    }

    public function deleteProduct($id)
    {
        if (!$this->products->deleteProduct($id)) {
            return ['success' => false, 'error' => 'This product is on past orders and cannot be deleted. Untick "Visible in the shop" to hide it instead.'];
        }
        return ['success' => true];
    }
}
