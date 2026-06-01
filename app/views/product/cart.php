<?php include 'app/views/shares/header.php'; ?>

<?php
function h($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<div class="container mt-5">

    <h1 class="fw-bold text-primary mb-4">
        Giỏ hàng
    </h1>

    <?php if (empty($cart)): ?>

        <div class="alert alert-warning">
            Giỏ hàng đang trống.
        </div>

        <a href="/THMANGUONMO/Product/list" class="btn btn-primary">
            Quay lại mua hàng
        </a>

    <?php else: ?>

        <table class="table table-bordered align-middle">

            <thead class="table-dark">

                <tr>
                    <th>Hình ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                </tr>

            </thead>

            <tbody>

                <?php $total = 0; ?>

                <?php foreach ($cart as $item): ?>

                    <?php

                        $price = $item['price'] ?? 0;
                        $quantity = $item['quantity'] ?? 0;

                        $subtotal = $price * $quantity;

                        $total += $subtotal;

                        $image = $item['image'] ?? '';

                        $imagePath = !empty($image)
                            ? '/' . ltrim($image, '/')
                            : '';

                    ?>

                    <tr>

                        <td width="120">

                            <?php if (!empty($imagePath)): ?>

                                <img
                                     src="<?php echo h($imagePath); ?>"
                                    width="100"
                                    style="height:80px; object-fit:cover;"
                                >

                            <?php else: ?>

                                Không có hình

                            <?php endif; ?>

                        </td>

                        <td>
                            <?php echo h($item['name']); ?>
                        </td>

                        <td>
                            <?php echo number_format((float)$price, 0); ?> VND
                        </td>

                        <td>
                            <?php echo h($quantity); ?>
                        </td>

                        <td class="fw-bold text-danger">
                            <?php echo number_format((float)$subtotal, 0); ?> VND
                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

        <h3 class="text-end text-danger">

            Tổng tiền:
            <?php echo number_format((float)$total, 0); ?> VND

        </h3>

        <div class="text-end mt-3">

            <a href="/THMANGUONMO/Product/list" class="btn btn-secondary">
                Tiếp tục mua hàng
            </a>

            <a href="/THMANGUONMO/Product/checkout" class="btn btn-success">
                Thanh toán
            </a>

        </div>

    <?php endif; ?>

</div>

<?php include 'app/views/shares/footer.php'; ?>