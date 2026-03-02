@include('templates.header')

<div class="container">
    <div class="row justify-content-center" style="margin-top: 100px;">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header">
                    <h3 class="text-center">Đăng Nhập</h3>
                </div>
                <div class="card-body">

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="xu-ly-dang-nhap" method="POST">
                        
                        @csrf 

                        <div class="form-floating mb-3">
                            <input class="form-control" id="username" type="text" 
                                name="username" placeholder="Tên đăng nhập" />
                            <label for="username">Tên đăng nhập</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input class="form-control" id="password" type="password" 
                                name="password" placeholder="Mật khẩu" />
                            <label for="password">Mật khẩu</label>
                        </div>
                        
                        <div class="d-grid mt-4">
                            <button class="btn btn-primary btn-lg" type="submit">Đăng nhập</button>
                        </div>
                        <div class="text-center mt-4">
                            <span class="text-muted">Chưa có tài khoản?</span>
                            <a href="/dang-ky" class="fw-bold text-primary ms-1">
                                Đăng ký
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@include('templates\footer')