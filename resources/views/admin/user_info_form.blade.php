@include('admin\templates\header')

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning text-white text-center">
                    <h4 class="mb-0">Thay đổi tài khoản người dùng</h4>
                </div>
                <div class="card-body">
                    <form action="/admin/xu-ly-cap-nhat-nguoi-dung" method="POST">
                        <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">

                        @foreach ($users as $user)
                        <div class="mb-3">
                            <label for="fullname" class="form-label">Tên người dùng:</label>
                            <input type="text" class="form-control" id="fullname" name="fullname"
                                   value="{{ $user->user_fullname }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="username" class="form-label">Tài khoản:</label>
                            <input type="text" class="form-control" id="username" name="username"
                                   value="{{ $user->user_usename }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Địa chỉ:</label>
                            <input type="text" class="form-control" id="address" name="address"
                                   value="{{ $user->user_address }}">
                        </div>

                        <input type="hidden" id="fid" name="id" value="{{ $user->user_id }}">
                        @endforeach

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning text-white">
                                Cập nhật
                            </button>

                            <a href="/admin/danh-sach-nguoi-dung" class="btn btn-outline-secondary">
                                Hủy
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@include('admin\templates\footer')