<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1 class="fw-bold text-primary">
            Danh sách sản phẩm
        </h1>

        <a href="/THMANGUONMO/Product/add" class="btn btn-success">
            + Thêm sản phẩm mới
        </a>

    </div>

    <div class="row">

        <?php foreach ($products as $product): ?>

            <?php
                $imagePath = '/' . $product->image;
            ?>

            <div class="col-md-4 mb-4">

                <div class="card shadow-sm h-100 border-0">

                    <?php if (!empty($product->image)): ?>

                        <img
                            src="<?php echo $imagePath; ?>"
                            class="card-img-top"
                            style="
                                height: 220px;
                                object-fit: cover;
                            "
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
                            <?php echo htmlspecialchars($product->name); ?>
                        </h4>

                        <p class="text-muted">
                            <?php echo htmlspecialchars($product->description); ?>
                        </p>

                        <p class="fw-bold text-danger fs-5">

                            <?php echo number_format($product->price, 0); ?> VND

                        </p>

                        <p>
                            <span class="badge bg-primary">

                                <?php echo htmlspecialchars($product->category_name); ?>

                            </span>
                        </p>

                    </div>

                    <div class="card-footer bg-white border-0">

                        <a
                            href="/THMANGUONMO/Product/edit/<?php echo $product->id; ?>"
                            class="btn btn-warning"
                        >
                            Sửa
                        </a>

                        <a
                            href="/THMANGUONMO/Product/delete/<?php echo $product->id; ?>"
                            class="btn btn-danger"
                            onclick="return confirm('Bạn có chắc muốn xóa?')"
                        >
                            Xóa
                        </a>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>

<?php include 'app/views/shares/footer.php'; ?>