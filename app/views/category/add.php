<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-5">

    <h1 class="text-primary fw-bold mb-4">
        Thêm danh mục sản phẩm
    </h1>

    <form action="/project2/Category/save" method="POST">

        <div class="mb-3">
            <label class="form-label">Tên danh mục</label>

            <input
                type="text"
                name="name"
                class="form-control"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Mô tả</label>

            <textarea
                name="description"
                class="form-control"
                rows="4"
            ></textarea>
        </div>

        <button type="submit" class="btn btn-success">
            Lưu danh mục
        </button>

        <a href="/project2/Category" class="btn btn-secondary">
            Quay lại
        </a>

    </form>

</div>

<?php include 'app/views/shares/footer.php'; ?>