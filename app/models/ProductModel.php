<?php

class ProductModel
{
    private $conn;
    private $table_name = "product";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    private function normalizeImagePath($image)
    {
        $image = trim((string)($image ?? ''));

        if ($image === '') {
            return '';
        }

        $image = str_replace('\\', '/', $image);
        $image = ltrim($image, '/');

        if (strpos($image, 'THMANGUONMO/') === 0) {
            $image = substr($image, strlen('THMANGUONMO/'));
        }

        if (strpos($image, 'uploads/') !== 0) {
            $image = 'uploads/' . basename($image);
        }

        return $image;
    }

    public function getProducts()
    {
        $query = "
            SELECT 
                p.id,
                p.name,
                p.description,
                p.price,
                p.image,
                c.name AS category_name
            FROM " . $this->table_name . " p
            LEFT JOIN category c ON p.category_id = c.id
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getProductById($id)
    {
        $query = "
            SELECT * 
            FROM " . $this->table_name . "
            WHERE id = :id
            LIMIT 1
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function addProduct($name, $description, $price, $category_id, $image)
    {
        $errors = [];

        if (empty($name)) {
            $errors['name'] = 'Tên sản phẩm không được để trống';
        }

        if (empty($description)) {
            $errors['description'] = 'Mô tả không được để trống';
        }

        if (!is_numeric($price) || $price < 0) {
            $errors['price'] = 'Giá sản phẩm không hợp lệ';
        }

        if (count($errors) > 0) {
            return $errors;
        }

        $image = $this->normalizeImagePath($image);

        $query = "
            INSERT INTO " . $this->table_name . "
            (name, description, price, category_id, image)
            VALUES
            (:name, :description, :price, :category_id, :image)
        ";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':category_id', $category_id);
        $stmt->bindParam(':image', $image);

        return $stmt->execute();
    }

    public function updateProduct($id, $name, $description, $price, $category_id, $image)
    {
        $image = $this->normalizeImagePath($image);

        $query = "
            UPDATE " . $this->table_name . "
            SET
                name = :name,
                description = :description,
                price = :price,
                category_id = :category_id,
                image = :image
            WHERE id = :id
        ";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':category_id', $category_id);
        $stmt->bindParam(':image', $image);

        return $stmt->execute();
    }

    public function deleteProduct($id)
{
    try {
        $query = "
            DELETE FROM order_details
            WHERE product_id = :id
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        $query = "
            DELETE FROM " . $this->table_name . "
            WHERE id = :id
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();

    } catch (PDOException $e) {
        return false;
    }
}
}
?>