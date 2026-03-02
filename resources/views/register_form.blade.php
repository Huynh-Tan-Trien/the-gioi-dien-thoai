@include('templates.header')

<div class="container">
    <div class="row justify-content-center" style="margin-top: 100px;">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header">
                    <h3 class="text-center">Đăng Ký</h3>
                </div>

                <div class="card-body">

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="/xu-ly-dang-ky" method="POST">
                        @csrf

                        <div class="form-floating mb-3">
                            <input class="form-control" id="fullname" type="text"
                                name="fullname" placeholder="Họ và tên" required>
                            <label for="fullname">Họ và tên</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input class="form-control" id="address" type="text"
                                name="address" placeholder="Địa chỉ" required>
                            <label for="address">Địa chỉ</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input class="form-control" id="username" type="text"
                                name="username" placeholder="Tên đăng nhập" required>
                            <label for="username">Tên đăng nhập</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input class="form-control" id="password" type="password"
                                name="password" placeholder="Mật khẩu" required>
                            <label for="password">Mật khẩu</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input class="form-control" id="confirm_password" type="password"
                                name="confirm_password" placeholder="Nhập lại mật khẩu" required>
                            <label for="confirm_password">Nhập lại mật khẩu</label>
                        </div>

                        <div class="d-grid mt-4">
                            <button class="btn btn-primary btn-lg" type="submit">
                                Đăng ký
                            </button>
                        </div>

                        <div class="text-center mt-4">
                            <span class="text-muted">Đã có tài khoản?</span>
                            <a href="/dang-nhap" class="fw-bold text-primary ms-1">
                                Đăng nhập
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@include('templates.footer')
