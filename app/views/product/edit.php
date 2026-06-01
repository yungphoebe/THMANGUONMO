<?php include 'app/views/shares/header.php'; ?>

<?php
function h($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$imagePath = !empty($product->image)
    ? '/' . ltrim($product->image, '/')
    : '';
?>

<div class="container mt-5">

    <h1 class="mb-4 fw-bold">
        Sửa sản phẩm
    </h1>

    <form
        method="POST"
        action="/THMANGUONMO/Product/update"
        enctype="multipart/form-data"
    >

        <input type="hidden" name="id" value="<?php echo h($product->id); ?>">

        <input type="hidden" name="existing_image" value="<?php echo h($product->image); ?>">

        <div class="mb-3">
            <label class="form-label">Tên sản phẩm</label>
            <input
                type="text"
                name="name"
                class="form-control"
                value="<?php echo h($product->name); ?>"
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Mô tả</label>
            <textarea
                name="description"
                class="form-control"
                rows="4"
            ><?php echo h($product->description); ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Giá</label>
            <input
                type="number"
                name="price"
                class="form-control"
                value="<?php echo h($product->price); ?>"
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Danh mục</label>

            <select name="category_id" class="form-control">
                <?php foreach ($categories as $category): ?>
                    <option
                        value="<?php echo h($category->id); ?>"
                        <?php echo ($category->id == $product->category_id) ? 'selected' : ''; ?>
                    >
                        <?php echo h($category->name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Hình ảnh</label>

            <input type="file" name="image" class="form-control">

            <?php if (!empty($imagePath)): ?>
                <div class="mt-3">
                    <p class="fw-bold">Ảnh hiện tại:</p>

                    <img
                        src="<?php echo h($imagePath); ?>"
                        alt="Product Image"
                        style="
                            width:150px;
                            height:150px;
                            object-fit:cover;
                            border-radius:10px;
                            border:1px solid #ddd;
                        "
                    >
                </div>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary">
            Lưu thay đổi
        </button>

        <a href="/THMANGUONMO/Product/list" class="btn btn-secondary">
            Quay lại
        </a>

    </form>

</div>

<?php include 'app/views/shares/footer.php'; ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
// const urlParams = new URLSearchParams(window.location.search);
const productId = <?= $editId ?>;

fetch(`/webbanhang/api/product/${productId}`)
.then(response => response.json())
.then(data => {
document.getElementById('id').value = data.id;
document.getElementById('name').value = data.name;
document.getElementById('description').value = data.description;
document.getElementById('price').value = data.price;
document.getElementById('category_id').value = data.category_id;
});
fetch('/webbanhang/api/category')
.then(response => response.json())
.then(data => {
const categorySelect = document.getElementById('category_id');
data.forEach(category => {
const option = document.createElement('option');
option.value = category.id;
option.textContent = category.name;
categorySelect.appendChild(option);
});
});
document.getElementById('edit-product-form').addEventListener('submit',
function(event) {
event.preventDefault();
const formData = new FormData(this);
const jsonData = {};
formData.forEach((value, key) => {
jsonData[key] = value;
});
fetch(`/webbanhang/api/product/${jsonData.id}`, {
method: 'PUT',
headers: {
'Content-Type': 'application/json'
},
body: JSON.stringify(jsonData)
})
.then(response => response.json())
.then(data => {
if (data.message === 'Product updated successfully') {
location.href = '/webbanhang/Product';
} else {
alert('Cập nhật sản phẩm thất bại');
}
});
});
});
</script>   