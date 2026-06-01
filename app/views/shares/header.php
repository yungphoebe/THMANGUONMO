<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sản phẩm</title>

    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
        rel="stylesheet"
    >

    <style>
        .product-image {
            max-width: 100px;
            height: auto;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container">

        <a class="navbar-brand fw-bold" href="/THMANGUONMO/Product/list">
            Quản lý sản phẩm
        </a>

        <button 
            class="navbar-toggler" 
            type="button" 
            data-bs-toggle="collapse" 
            data-bs-target="#navbarNav"
            aria-controls="navbarNav"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="/THMANGUONMO/Product/list">
                        Danh sách sản phẩm
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/THMANGUONMO/Product/add">
                        Thêm sản phẩm
                    </a>
                </li>

                <?php if(SessionHelper::isLoggedIn()): ?>

                    <li class="nav-item">
                        <a class="nav-link fw-bold">
                            <?php echo $_SESSION['username']; ?>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-danger" href="/THMANGUONMO/account/logout">
                            Logout
                        </a>
                    </li>

                <?php else: ?>

                    <li class="nav-item">
                        <a class="nav-link" href="/THMANGUONMO/account/login">
                            Login
                        </a>
                    </li>

                <?php endif; ?>

            </ul>

        </div>
    </div>
</nav>

<div class="container mt-4">