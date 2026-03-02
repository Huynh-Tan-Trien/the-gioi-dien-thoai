@include('admin.templates.header')

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold text-primary">Danh sách người dùng</h3>
        <a href="them-nguoi-dung" class="btn btn-primary">
            <i class="bi bi-person-plus"></i> Thêm người dùng
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle shadow-sm">
            <thead class="table-primary text-center">
                <tr>
                    <th>Tài khoản</th>
                    <th>Họ tên</th>
                    <th>Địa chỉ</th>
                    <th>Chi tiết</th>
                    <th>Xóa</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                <tr>
                    <td>{{ $user->user_usename }}</td>
                    <td>{{ $user->user_fullname }}</td>
                    <td>{{ $user->user_address }}</td>
                    <td class="text-center">
                        <a href="thong-tin-nguoi-dung/{{ $user->user_id}}" class="btn btn-outline-info btn-sm">
                            <i class="bi bi-eye"></i> Sửa
                        </a>
                    </td>
                    <td class="text-center">
                        <a href="xoa-nguoi-dung/{{ $user->user_id}}"
                           class="btn btn-outline-danger btn-sm"
                           onclick="return confirm('Bạn có chắc muốn xóa người dùng này không?')">
                            <i class="bi bi-trash"></i> Xóa
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@include('admin.templates.footer')
