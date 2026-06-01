<?php

require_once 'app/configs/database.php';
require_once 'app/models/ProductModel.php';
require_once 'app/models/CategoryModel.php';
require_once 'app/helpers/SessionHelper.php';

class ProductController
{
    private $productModel;
    private $db;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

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
        $this->requireLogin();

        $categories = (new CategoryModel($this->db))->getCategories();
        $errors = [];

        include 'app/views/product/add.php';
    }

    public function save()
    {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'] ?? '';
            $category_id = $_POST['category_id'] ?? null;

            $image = "";

            try {
                if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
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
                    return;
                }

                header('Location: /THMANGUONMO/Product/list');
                exit;

            } catch (Exception $e) {
                $errors[] = $e->getMessage();
                $categories = (new CategoryModel($this->db))->getCategories();
                include 'app/views/product/add.php';
                return;
            }
        }
    }

    public function edit($id)
    {
        $this->requireLogin();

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
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $id = $_POST['id'];
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $category_id = $_POST['category_id'];

            try {
                if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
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
                    header('Location: /THMANGUONMO/Product/list');
                    exit;
                }

                echo "Đã xảy ra lỗi khi lưu sản phẩm.";

            } catch (Exception $e) {
                $errors[] = $e->getMessage();
                $product = $this->productModel->getProductById($id);
                $categories = (new CategoryModel($this->db))->getCategories();

                include 'app/views/product/edit.php';
                return;
            }
        }
    }

    public function delete($id)
    {
        $this->requireLogin();

        if ($this->productModel->deleteProduct($id)) {
            header('Location: /THMANGUONMO/Product/list');
            exit;
        }

        echo "Đã xảy ra lỗi khi xóa sản phẩm.";
    }

    private function uploadImage($file)
    {
        $uploadDir = "uploads/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $imageFileType = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));

        $check = getimagesize($file["tmp_name"]);
        if ($check === false) {
            throw new Exception("File không phải là hình ảnh.");
        }

        if ($file["size"] > 10 * 1024 * 1024) {
            throw new Exception("Hình ảnh có kích thước quá lớn.");
        }

        $allowedTypes = ["jpg", "jpeg", "png", "gif", "webp", "jfif"];

        if (!in_array($imageFileType, $allowedTypes)) {
            throw new Exception("Chỉ cho phép JPG, JPEG, PNG, GIF, WEBP và JFIF.");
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

        throw new Exception("Có lỗi xảy ra khi tải lên hình ảnh.");
    }

    public function addToCart($id)
    {
        $product = $this->productModel->getProductById($id);

        if (!$product) {
            echo "Không tìm thấy sản phẩm.";
            return;
        }

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity']++;
        } else {
            $_SESSION['cart'][$id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
                'image' => $product->image
            ];
        }

        header('Location: /THMANGUONMO/Product/cart');
        exit;
    }

    public function cart()
    {
        $cart = $_SESSION['cart'] ?? [];
        include 'app/views/product/cart.php';
    }

    public function checkout()
    {
        include 'app/views/product/checkout.php';
    }

    public function processCheckout()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $name = $_POST['name'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $address = $_POST['address'] ?? '';

            if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
                echo "Giỏ hàng trống.";
                return;
            }

            $this->db->beginTransaction();

            try {
                $query = "INSERT INTO orders (name, phone, address)
                          VALUES (:name, :phone, :address)";

                $stmt = $this->db->prepare($query);
                $stmt->bindParam(':name', $name);
                $stmt->bindParam(':phone', $phone);
                $stmt->bindParam(':address', $address);
                $stmt->execute();

                $order_id = $this->db->lastInsertId();

                foreach ($_SESSION['cart'] as $product_id => $item) {
                    $query = "INSERT INTO order_details 
                              (order_id, product_id, quantity, price)
                              VALUES 
                              (:order_id, :product_id, :quantity, :price)";

                    $stmt = $this->db->prepare($query);
                    $stmt->bindParam(':order_id', $order_id);
                    $stmt->bindParam(':product_id', $product_id);
                    $stmt->bindParam(':quantity', $item['quantity']);
                    $stmt->bindParam(':price', $item['price']);
                    $stmt->execute();
                }

                unset($_SESSION['cart']);

                $this->db->commit();

                header('Location: /THMANGUONMO/Product/orderConfirmation');
                exit;

            } catch (Exception $e) {
                $this->db->rollBack();
                echo "Đã xảy ra lỗi khi xử lý đơn hàng: " . $e->getMessage();
            }
        }
    }

    public function orderConfirmation()
    {
        include 'app/views/product/orderConfirmation.php';
    }

    private function requireLogin()
    {
        if (!SessionHelper::isLoggedIn()) {
            header('Location: /THMANGUONMO/account/login');
            exit;
        }
    }
}