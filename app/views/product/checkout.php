<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-5">

    <h1 class="fw-bold text-primary mb-4">Thanh toán</h1>

    <form action="/THMANGUONMO/Product/processCheckout" method="POST">

        <div class="mb-3">
            <label class="form-label">Họ tên</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="phone" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Địa chỉ</label>
            <textarea name="address" class="form-control" rows="4" required></textarea>
        </div>

        <button type="submit" class="btn btn-success">
            Xác nhận đặt hàng
        </button>

        <a href="/THMANGUONMO/Product/cart" class="btn btn-secondary">
            Quay lại giỏ hàng
        </a>

    </form>

</div>

<?php include 'app/views/shares/footer.php'; ?>