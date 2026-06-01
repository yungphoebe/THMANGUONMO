<?php include 'app/views/shares/header.php'; ?>

<section class="vh-100 d-flex align-items-center bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-5">

                        <div class="text-center mb-4">
                            <h2 class="fw-bold">Quên mật khẩu</h2>
                            <p class="text-muted">Nhập tên đăng nhập và mật khẩu mới</p>
                        </div>

                        <form action="/THMANGUONMO/account/resetPassword" method="post">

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

                            <div class="mb-4">
                                <label class="form-label fw-semibold">Mật khẩu mới</label>
                                <input
                                    type="password"
                                    name="newpassword"
                                    class="form-control form-control-lg rounded-3"
                                    placeholder="Nhập mật khẩu mới"
                                    required
                                >
                            </div>

                            <button type="submit" class="btn btn-dark w-100 py-3 rounded-3 fw-bold">
                                Đổi mật khẩu
                            </button>

                        </form>

                        <div class="text-center mt-4">
                            <a href="/THMANGUONMO/account/login" class="fw-bold text-dark text-decoration-none">
                                Quay lại đăng nhập
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'app/views/shares/footer.php'; ?>