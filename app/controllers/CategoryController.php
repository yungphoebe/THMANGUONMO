<?php

require_once 'app/configs/database.php';
require_once 'app/models/CategoryModel.php';

class CategoryController
{
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
    }

    public function add()
    {
        include 'app/views/category/add.php';
    }

    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';

            if (empty($name)) {
                $error = 'Tên danh mục không được để trống';
                include 'app/views/category/add.php';
                return;
            }

            $query = "INSERT INTO category (name, description) VALUES (:name, :description)";
            $stmt = $this->db->prepare($query);

            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':description', $description);

            if ($stmt->execute()) {
                header('Location: /THMANGUONMO/Product/add');
                exit;
            }

            echo "Lỗi thêm danh mục.";
        }
    }
}
?>