<?php

require_once 'app/configs/database.php';
require_once 'app/models/ProductModel.php';
require_once 'app/models/CategoryModel.php';

class ProductApiController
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
        header('Content-Type: application/json; charset=utf-8');

        $products = $this->productModel->getProducts();

        echo json_encode($products);
    }

    public function show($id)
    {
        header('Content-Type: application/json; charset=utf-8');

        $product = $this->productModel->getProductById($id);

        if ($product) {
            echo json_encode($product);
        } else {
            http_response_code(404);
            echo json_encode([
                'message' => 'Không tìm thấy sản phẩm'
            ]);
        }
    }

    public function store()
    {
        header('Content-Type: application/json; charset=utf-8');

        $data = json_decode(file_get_contents("php://input"), true);

        $name = $data['name'] ?? '';
        $description = $data['description'] ?? '';
        $price = $data['price'] ?? '';
        $category_id = $data['category_id'] ?? null;
        $image = $data['image'] ?? '';

        $result = $this->productModel->addProduct(
            $name,
            $description,
            $price,
            $category_id,
            $image
        );

        if (is_array($result)) {
            http_response_code(400);
            echo json_encode([
                'errors' => $result
            ]);
            return;
        }

        http_response_code(201);
        echo json_encode([
            'message' => 'Thêm sản phẩm thành công'
        ]);
    }

    public function update($id)
    {
        header('Content-Type: application/json; charset=utf-8');

        $data = json_decode(file_get_contents("php://input"), true);

        $name = $data['name'] ?? '';
        $description = $data['description'] ?? '';
        $price = $data['price'] ?? '';
        $category_id = $data['category_id'] ?? null;
        $image = $data['image'] ?? '';

        $result = $this->productModel->updateProduct(
            $id,
            $name,
            $description,
            $price,
            $category_id,
            $image
        );

        if ($result) {
            echo json_encode([
                'message' => 'Cập nhật sản phẩm thành công'
            ]);
        } else {
            http_response_code(400);
            echo json_encode([
                'message' => 'Cập nhật sản phẩm thất bại'
            ]);
        }
    }

    public function destroy($id)
    {
        header('Content-Type: application/json; charset=utf-8');

        $result = $this->productModel->deleteProduct($id);

        if ($result) {
            echo json_encode([
                'message' => 'Xóa sản phẩm thành công'
            ]);
        } else {
            http_response_code(400);
            echo json_encode([
                'message' => 'Xóa sản phẩm thất bại'
            ]);
        }
    }
}