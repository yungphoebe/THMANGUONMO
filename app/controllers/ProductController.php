<?php

require_once 'app/configs/database.php';
require_once 'app/models/ProductModel.php';
require_once 'app/models/CategoryModel.php';

class ProductController
{
    private $productModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
    }

    public function index()
    {
        $products = $this->productModel->getProducts();

        include 'app/views/product/list.php';
    }

    public function list()
    {
        $this->index();
    }

    public function show($id)
    {
        $product = $this->productModel->getProductById($id);

        if ($product) {

            include 'app/views/product/show.php';

        } else {

            echo "Không thấy sản phẩm.";
        }
    }

    public function add()
    {
        $categories = (new CategoryModel($this->db))->getCategories();

        $errors = [];

        include 'app/views/product/add.php';
    }

    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'] ?? '';
            $category_id = $_POST['category_id'] ?? null;

            $image = "";

            if (
                isset($_FILES['image']) &&
                $_FILES['image']['error'] == 0
            ) {

                $image = $this->uploadImage($_FILES['image']);
            }

            $result = $this->productModel->addProduct(
                $name,
                $description,
                $price,
                $category_id,
                $image
            );

            if (is_array($result)) {

                $errors = $result;

                $categories = (new CategoryModel($this->db))->getCategories();

                include 'app/views/product/add.php';

            } else {

                header('Location: /project2/Product/list');
                exit;
            }
        }
    }

    public function edit($id)
    {
        $product = $this->productModel->getProductById($id);

        $categories = (new CategoryModel($this->db))->getCategories();

        $errors = [];

        if ($product) {

            include 'app/views/product/edit.php';

        } else {

            echo "Không thấy sản phẩm.";
        }
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $id = $_POST['id'];
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $category_id = $_POST['category_id'];

            if (
                isset($_FILES['image']) &&
                $_FILES['image']['error'] == 0
            ) {

                $image = $this->uploadImage($_FILES['image']);

            } else {

                $image = $_POST['existing_image'];
            }

            $edit = $this->productModel->updateProduct(
                $id,
                $name,
                $description,
                $price,
                $category_id,
                $image
            );

            if ($edit) {

                header('Location: /project2/Product/list');
                exit;

            } else {

                echo "Đã xảy ra lỗi khi lưu sản phẩm.";
            }
        }
    }

    public function delete($id)
    {
        if ($this->productModel->deleteProduct($id)) {

            header('Location: /project2/Product/list');
            exit;

        } else {

            echo "Đã xảy ra lỗi khi xóa sản phẩm.";
        }
    }

    private function uploadImage($file)
    {
        $uploadDir = "uploads/";

        if (!is_dir($uploadDir)) {

            mkdir($uploadDir, 0777, true);
        }

        $safeName = preg_replace(
            '/[^A-Za-z0-9.\-_]/',
            '_',
            basename($file['name'])
        );

        $fileName = time() . '_' . $safeName;

        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $targetFile)) {

            return 'uploads/' . $fileName;
        }

        return "";
    }
}
?>