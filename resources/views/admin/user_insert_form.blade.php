@include('admin\templates\header')

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">Đăng Ký Người Dùng</h4>
                </div>
                <div class="card-body">
                    <form action="/admin/xu-ly-them-nguoi-dung" method="POST">
                        <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">

                        <div class="mb-3">
                            <label for="fullname" class="form-label">Họ và Tên:</label>
                            <input type="text" class="form-control" id="fullname" name="fullname" required>
                        </div>

                        <div class="mb-3">
                            <label for="username" class="form-label">Tài khoản:</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Mật khẩu:</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>

                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Nhập lại mật khẩu:</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Địa chỉ:</label>
                            <input type="text" class="form-control" id="address" name="address">
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                Đăng Ký
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@include('admin\templates\footer')
