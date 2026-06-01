<?php include 'app/views/shares/header.php'; ?>

<h1>Thêm danh mục</h1>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
    </div>
<?php endif; ?>

<form method="POST" action="/THMANGUONMO/Category/save">
    <div class="form-group mb-3">
        <label for="name">Tên danh mục:</label>
        <input 
            type="text" 
            id="name" 
            name="name" 
            class="form-control" 
            required
        >
    </div>

    <div class="form-group mb-3">
        <label for="description">Mô tả:</label>
        <textarea 
            id="description" 
            name="description" 
            class="form-control" 
            rows="4"
        ></textarea>
    </div>

    <button type="submit" class="btn btn-primary">
        Thêm danh mục
    </button>

    <a href="/THMANGUONMO/Product/add" class="btn btn-secondary">
        Quay lại thêm sản phẩm
    </a>
</form>

<?php include 'app/views/shares/footer.php'; ?> 