@include('templates.header')

<div class="container py-5">
    <h2 class="mb-4 text-center text-primary">Thông tin cá nhân</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body">

                    <!-- Hiển thị thông tin cá nhân -->
                    <div id="profile-view">
                        <p><strong>Họ và tên:</strong> {{ $user->user_fullname }}</p>
                        <p><strong>Tài khoản:</strong> {{ $user->user_usename }}</p>
                        <p><strong>Địa chỉ:</strong> {{ $user->user_address }}</p>

                        <button class="btn btn-primary w-100" id="edit-btn">Sửa thông tin</button>
                    </div>

                    <!-- Form cập nhật thông tin, ẩn mặc định -->
                    <div id="profile-edit" style="display: none;">
                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Họ và tên</label>
                                <input type="text" name="name" class="form-control" value="{{ $user->user_fullname }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tài khoản</label>
                                <input type="text" name="usename" class="form-control" value="{{ $user->user_usename }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Địa chỉ</label>
                                <input type="text" name="address" class="form-control" value="{{ $user->user_address }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Mật khẩu hiện tại</label>
                                <input type="password" name="current_password" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Mật khẩu mới (nếu muốn thay đổi)</label>
                                <input type="password" name="password" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Xác nhận mật khẩu</label>
                                <input type="password" name="password_confirmation" class="form-control">
                            </div>

                            <button type="submit" class="btn btn-success w-100">Cập nhật thông tin</button>
                            <button type="button" class="btn btn-secondary w-100 mt-2" id="cancel-btn">Hủy</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const editBtn = document.getElementById('edit-btn');
    const cancelBtn = document.getElementById('cancel-btn');
    const profileView = document.getElementById('profile-view');
    const profileEdit = document.getElementById('profile-edit');

    editBtn.addEventListener('click', () => {
        profileView.style.display = 'none';
        profileEdit.style.display = 'block';
    });

    cancelBtn.addEventListener('click', () => {
        profileEdit.style.display = 'none';
        profileView.style.display = 'block';
    });
</script>

@include('templates.footer')
