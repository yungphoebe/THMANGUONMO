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

    <div class="card shadow border-0">

        <?php if (!empty($imagePath)): ?>

            <img
                src="<?php echo h($imagePath); ?>"
                class="card-img-top"
                style="height:400px; object-fit:cover;"
            >

        <?php endif; ?>

        <div class="card-body">

            <h1 class="fw-bold mb-3">
                <?php echo h($product->name); ?>
            </h1>

            <p class="text-muted">
                <?php echo h($product->description); ?>
            </p>

            <h3 class="text-danger fw-bold">
                <?php echo number_format((float)$product->price, 0); ?> VND
            </h3>

            <div class="mt-4">

                <a
                    href="/THMANGUONMO/Product/addToCart/<?php echo h($product->id); ?>"
                    class="btn btn-primary"
                >
                    Thêm vào giỏ hàng
                </a>

                <a
                    href="/THMANGUONMO/Product/list"
                    class="btn btn-secondary"
                >
                    Quay lại
                </a>

            </div>

        </div>

    </div>

</div>

<?php include 'app/views/shares/footer.php'; ?>