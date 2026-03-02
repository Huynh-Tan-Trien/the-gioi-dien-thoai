@include('admin.templates.header')

<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0 fw-bold">Thêm Danh Mục Sản Phẩm</h4>
        </div>

        <form action="/admin/xu-ly-them-danh-muc-san-pham" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">

            <div class="card-body">
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Tên Danh Mục:</label>
                    <input type="text"
                           id="name"
                           name="name"
                           class="form-control"
                           placeholder="Nhập tên danh mục..."
                           required>
                </div>
            </div>

            <div class="card-footer d-flex justify-content-end">
                <button type="submit" class="btn btn-primary px-4 fw-semibold">
                    <i class="bi bi-plus-circle"></i> Thêm Danh Mục
                </button>
            </div>
        </form>
    </div>
</div>

@include('admin.templates.footer')
