<?php include 'app/views/shares/header.php'; ?>

<?php
function h($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold text-primary">
            Danh sách sản phẩm
        </h1>

        <div>
            <a href="/THMANGUONMO/Category/add" class="btn btn-primary">
                + Thêm danh mục
            </a>

            <a href="/THMANGUONMO/Product/add" class="btn btn-success">
                + Thêm sản phẩm mới
            </a>
        </div>
    </div>

    <div class="row">

        <?php if (!empty($products)): ?>

            <?php foreach ($products as $product): ?>

                <?php
                    $id = $product->id ?? '';
                    $name = $product->name ?? '';
                    $description = $product->description ?? '';
                    $price = $product->price ?? 0;

                    $categoryName = !empty($product->category_name)
                        ? $product->category_name
                        : 'Chưa có danh mục';

                    $image = $product->image ?? '';

                    $imagePath = !empty($image)
                        ? '/' . ltrim($image, '/')
                        : '';
                ?>

                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100 border-0">

                        <?php if (!empty($imagePath)): ?>

                            <img
                                src="<?php echo h($imagePath); ?>"
                                alt="Product Image"
                                class="card-img-top"
                                style="height:220px; object-fit:cover;"
                            >

                        <?php else: ?>

                            <div
                                class="d-flex align-items-center justify-content-center bg-light"
                                style="height:220px;"
                            >
                                Không có hình ảnh
                            </div>

                        <?php endif; ?>

                        <div class="card-body">
                            <h4 class="card-title fw-bold">
                                <a
                                    href="/THMANGUONMO/Product/show/<?php echo h($id); ?>"
                                    class="text-decoration-none text-dark"
                                >
                                    <?php echo h($name); ?>
                                </a>
                            </h4>

                            <p class="text-muted">
                                <?php echo h($description); ?>
                            </p>

                            <p class="fw-bold text-danger fs-5">
                                <?php echo number_format((float)$price, 0); ?> VND
                            </p>

                            <p>
                                <span class="badge bg-primary">
                                    <?php echo h($categoryName); ?>
                                </span>
                            </p>
                        </div>

                        <div class="card-footer bg-white border-0 d-flex gap-2 flex-wrap">
                            <a
                                href="/THMANGUONMO/Product/edit/<?php echo h($id); ?>"
                                class="btn btn-warning"
                            >
                                Sửa
                            </a>

                            <a
                                href="/THMANGUONMO/Product/delete/<?php echo h($id); ?>"
                                class="btn btn-danger"
                                onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')"
                            >
                                Xóa
                            </a>

                            <a
                                href="/THMANGUONMO/Product/addToCart/<?php echo h($id); ?>"
                                class="btn btn-primary"
                            >
                                Thêm vào giỏ hàng
                            </a>
                        </div>

                    </div>
                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="col-12">
                <div class="alert alert-warning">
                    Chưa có sản phẩm nào.
                </div>
            </div>

        <?php endif; ?>

    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
fetch('/webbanhang/api/product')
.then(response => response.json())
.then(data => {
const productList = document.getElementById('product-list');
data.forEach(product => {
const productItem = document.createElement('li');
productItem.className = 'list-group-item';
productItem.innerHTML = `
<h2><a

href="/webbanhang/Product/show/${product.id}">${product.name}</a></h2>

<p>${product.description}</p>
<p>Giá: ${product.price} VND</p>
<p>Danh mục: ${product.category_name}</p>

<a href="/webbanhang/Product/edit/${product.id}" class="btn btn-
warning">Sửa</a>

<button class="btn btn-danger"
onclick="deleteProduct(${product.id})">Xóa</button>

`;
productList.appendChild(productItem);
});
});
});
function deleteProduct(id) {
if (confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')) {
fetch(`/webbanhang/api/product/${id}`, {
method: 'DELETE'
})
.then(response => response.json())
.then(data => {
if (data.message === 'Product deleted successfully') {
location.reload();
} else {
alert('Xóa sản phẩm thất bại');
}
});
}
}
</script>