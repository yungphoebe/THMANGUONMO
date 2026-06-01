<?php include 'app/views/shares/header.php'; ?>

<section class="vh-100 d-flex align-items-center bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-5">

                        <div class="text-center mb-4">
                            <h2 class="fw-bold">Đăng ký tài khoản</h2>
                            <p class="text-muted">Tạo tài khoản để tiếp tục sử dụng</p>
                        </div>

                        <?php
                        if (isset($errors)) {
                            echo "<div class='alert alert-danger'>";
                            foreach ($errors as $err) {
                                echo "<div>$err</div>";
                            }
                            echo "</div>";
                        }
                        ?>

                        <form action="/THMANGUONMO/account/save" method="post">

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Tên đăng nhập</label>
                                <input
                                    type="text"
                                    class="form-control form-control-lg rounded-3"
                                    name="username"
                                    placeholder="Nhập tên đăng nhập"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Mật khẩu</label>
                                <input
                                    type="password"
                                    class="form-control form-control-lg rounded-3"
                                    name="password"
                                    placeholder="Nhập mật khẩu"
                                    required
                                >
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">Xác nhận mật khẩu</label>
                                <input
                                    type="password"
                                    class="form-control form-control-lg rounded-3"
                                    name="confirmpassword"
                                    placeholder="Nhập lại mật khẩu"
                                    required
                                >
                            </div>

                            <button type="submit" class="btn btn-dark w-100 py-3 rounded-3 fw-bold">
                                Đăng ký
                            </button>

                        </form>

                        <div class="text-center mt-4">
                            <span class="text-muted">Đã có tài khoản?</span>
                            <a href="/THMANGUONMO/account/login" class="fw-bold text-dark text-decoration-none">
                                Đăng nhập
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'app/views/shares/footer.php'; ?>