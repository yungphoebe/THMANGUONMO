<?php include 'app/views/shares/header.php'; ?>

<h1>Thêm sản phẩm</h1>

<form
    method="POST"
    action="/THMANGUONMO/Product/save"
    enctype="multipart/form-data"
>

    <div class="mb-3">
        <label>Tên sản phẩm</label>

        <input
            type="text"
            name="name"
            class="form-control"
            required
        >
    </div>

    <div class="mb-3">
        <label>Mô tả</label>

        <textarea
            name="description"
            class="form-control"
            rows="4"
        ></textarea>
    </div>

    <div class="mb-3">
        <label>Giá</label>

        <input
            type="number"
            name="price"
            class="form-control"
            step="0.01"
        >
    </div>

    <div class="mb-3">
        <label>Danh mục</label>

        <select
            name="category_id"
            class="form-control"
        >

            <?php foreach ($categories as $category): ?>

                <option value="<?php echo $category->id; ?>">
                    <?php echo $category->name; ?>
                </option>

            <?php endforeach; ?>

        </select>
    </div>

    <div class="mb-3">
        <label>Hình ảnh</label>

        <input
            type="file"
            name="image"
            class="form-control"
        >
    </div>

    <button type="submit" class="btn btn-primary">
        Thêm sản phẩm
    </button>
</form>

<?php include 'app/views/shares/footer.php'; ?>