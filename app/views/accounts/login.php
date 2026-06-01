<?php include 'app/views/shares/header.php'; ?>

<section class="vh-100 d-flex align-items-center bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-5">

                        <div class="text-center mb-4">
                            <h2 class="fw-bold">Đăng nhập</h2>
                            <p class="text-muted">Nhập tài khoản và mật khẩu của bạn</p>
                            <?php if (isset($error)) : ?>

                            <div class="alert alert-danger">
                                      <?php echo $error; ?>
                                        </div>

                        <?php endif; ?>
                        </div>

                        <form action="/THMANGUONMO/account/checkLogin" method="post">

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Tên đăng nhập</label>
                                <input
                                    type="text"
                                    name="username"
                                    class="form-control form-control-lg rounded-3"
                                    placeholder="Nhập tên đăng nhập"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Mật khẩu</label>
                                <input
                                    type="password"
                                    name="password"
                                    class="form-control form-control-lg rounded-3"
                                    placeholder="Nhập mật khẩu"
                                    required
                                >
                            </div>

                            <div class="text-end mb-4">
                                <a href="/THMANGUONMO/account/forgotPassword" class="text-decoration-none text-dark">
                                    Quên mật khẩu?
                                </a>
                            </div>

                            <button type="submit" class="btn btn-dark w-100 py-3 rounded-3 fw-bold">
                                Đăng nhập
                            </button>

                        </form>

                        <div class="text-center mt-4">
                            <span class="text-muted">Chưa có tài khoản?</span>
                            <a href="/THMANGUONMO/account/register" class="fw-bold text-dark text-decoration-none">
                                Đăng ký
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'app/views/shares/footer.php'; ?>