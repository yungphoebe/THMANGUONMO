<?php include 'app/views/shares/header.php'; ?>

<h1>Sửa sản phẩm</h1>

<form
    method="POST"
    action="/THMANGUONMO/Product/update"
    enctype="multipart/form-data"
>

    <input
        type="hidden"
        name="id"
        value="<?php echo $product->id; ?>"
    >

    <input
        type="hidden"
        name="existing_image"
        value="<?php echo htmlspecialchars($product->image); ?>"
    >

    <div class="mb-3">

        <label>Tên sản phẩm</label>

        <input
            type="text"
            name="name"
            class="form-control"
            value="<?php echo htmlspecialchars($product->name); ?>"
        >
    </div>

    <div class="mb-3">

        <label>Mô tả</label>

        <textarea
            name="description"
            class="form-control"
        ><?php echo htmlspecialchars($product->description); ?></textarea>
    </div>

    <div class="mb-3">

        <label>Giá</label>

        <input
            type="number"
            name="price"
            class="form-control"
            value="<?php echo $product->price; ?>"
        >
    </div>

    <div class="mb-3">

        <label>Danh mục</label>

        <select
            name="category_id"
            class="form-control"
        >

            <?php foreach ($categories as $category): ?>

                <option
                    value="<?php echo $category->id; ?>"
                    <?php echo ($category->id == $product->category_id) ? 'selected' : ''; ?>
                >

                    <?php echo htmlspecialchars($category->name); ?>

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

        <div class="mt-2">

            <?php if (!empty($product->image)): ?>

                <img
                    src="/THMANGUONMO/<?php echo htmlspecialchars($product->image); ?>"
                    style="width:150px;"
                >

            <?php endif; ?>

        </div>

    </div>

    <button type="submit" class="btn btn-primary">
        Lưu thay đổi
    </button>

</form>

<?php include 'app/views/shares/footer.php'; ?>