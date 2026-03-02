@include('admin\templates\header')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Thêm sản phẩm mới</h4>
        </div>
        <div class="card-body">
            <form action="/admin/xu-ly-them-san-pham" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Tên sản phẩm</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Nhập tên sản phẩm..." required>
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label fw-semibold">Giá</label>
                    <input type="number" id="price" name="price" class="form-control" placeholder="Nhập giá sản phẩm..." required>
                </div>

                <div class="mb-3">
                    <label for="img" class="form-label fw-semibold">Hình ảnh</label>
                    <input type="file" id="img" name="img" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="category" class="form-label fw-semibold">Danh mục</label>
                    <select name="category" id="category" class="form-select">
                        @foreach ($categories as $category)
                            <option value="{{ $category->category_id }}">{{ $category->category_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label fw-semibold">Mô tả</label>
                    <textarea name="description" id="description" class="form-control" rows="5" placeholder="Nhập mô tả chi tiết sản phẩm..."></textarea>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-plus-circle"></i> Thêm sản phẩm
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@include('admin\templates\footer')
            