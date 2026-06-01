<?php include 'app/views/shares/header.php'; ?>

<?php
function h($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<<<<<<< HEAD
<form
    method="POST"
    action="/THMANGUONMO/Product/update"
    enctype="multipart/form-data"
>
=======
<div class="container mt-5">
>>>>>>> origin/bai2

    <h1 class="mb-4 fw-bold">
        Sửa sản phẩm
    </h1>

    <form
        method="POST"
        action="/project2/Product/update"
        enctype="multipart/form-data"
    >

        <input
            type="hidden"
            name="id"
            value="<?php echo h($product->id); ?>"
        >

        <input
            type="hidden"
            name="existing_image"
            value="<?php echo h($product->image); ?>"
        >

        <div class="mb-3">

            <label class="form-label">
                Tên sản phẩm
            </label>

            <input
                type="text"
                name="name"
                class="form-control"
                value="<?php echo h($product->name); ?>"
            >

        </div>

        <div class="mb-3">

            <label class="form-label">
                Mô tả
            </label>

            <textarea
                name="description"
                class="form-control"
                rows="4"
            ><?php echo h($product->description); ?></textarea>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Giá
            </label>

            <input
                type="number"
                name="price"
                class="form-control"
                value="<?php echo h($product->price); ?>"
            >

        </div>

        <div class="mb-3">

            <label class="form-label">
                Danh mục
            </label>

            <select
                name="category_id"
                class="form-control"
            >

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

            <label class="form-label">
                Hình ảnh
            </label>

            <input
                type="file"
                name="image"
                class="form-control"
            >

            <?php if (!empty($product->image)): ?>

<<<<<<< HEAD
                <img
                    src="/THMANGUONMO/<?php echo htmlspecialchars($product->image); ?>"
                    style="width:150px;"
                >
=======
                <div class="mt-3">

                    <p class="fw-bold">
                        Ảnh hiện tại:
                    </p>

                    <img
                        src="/<?php echo h($product->image); ?>"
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
>>>>>>> origin/bai2

            <?php endif; ?>

        </div>

        <button type="submit" class="btn btn-primary">
            Lưu thay đổi
        </button>

        <a
            href="/project2/Product/list"
            class="btn btn-secondary"
        >
            Quay lại
        </a>

    </form>

</div>

<?php include 'app/views/shares/footer.php'; ?>