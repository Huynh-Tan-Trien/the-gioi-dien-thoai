@include('admin.templates.header')

<div class="container mt-5" style="max-width: 800px;">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0 fw-bold">Danh sách danh mục</h4>
            <a href="them-danh-muc" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Thêm danh mục
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0 align-middle">
                <thead class="table-secondary">
                    <tr>
                        <th class="fw-bold">Tên danh mục</th>
                        <th class="text-center fw-bold">Xóa</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td class="fw-semibold">{{ $category->category_name }}</td>
                            <td class="text-center">
                                <a href="xoa-danh-muc/{{ $category->category_id }}" class="btn btn-outline-danger btn-sm"
                                   onclick="return confirm('Bạn có chắc muốn xóa danh mục này?')">
                                    <img src="{{ asset('admin/img/delete.png') }}" width="22">
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@include('admin.templates.footer')
