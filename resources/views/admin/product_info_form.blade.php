@include('admin\templates\header')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Thay đổi thông tin sản phẩm</h4>
        </div>

        <div class="card-body">
            <form action="/admin/xu-ly-cap-nhat-san-pham" method="POST" enctype="multipart/form-data">
                @csrf
                @foreach ($products as $product)
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Tên sản phẩm</label>
                        <input type="text" id="name" name="name" class="form-control"
                               value="{{ $product->product_name }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label fw-semibold">Giá</label>
                        <input type="number" id="price" name="price" class="form-control"
                               value="{{ $product->product_price }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="category" class="form-label fw-semibold">Danh mục</label>
                        <select name="category" id="category" class="form-select">
                            @foreach ($categories as $category)
                                <option value="{{ $category->category_id }}"
                                    @if ($category->category_id == $product->product_category) selected @endif>
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="img" class="form-label fw-semibold">Ảnh mới (tùy chọn)</label>
                        <input type="file" id="img" name="img" class="form-control">
                        <input type="hidden" id="img_old" name="img_old" value="{{ $product->product_img }}">

                        <div class="mt-2">
                            <p class="text-muted mb-1">Ảnh hiện tại:</p>
                            <img src="{{ asset('images/'.$product->product_img) }}" alt="Ảnh hiện tại" width="100" height="100" class="rounded border">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Chi tiết</label>
                        <textarea id="description" name="description" class="form-control" rows="5">{{ $product->product_description }}</textarea>
                    </div>

                    <input type="hidden" id="id" name="id" value="{{ $product->product_id }}">
                @endforeach

                <div class="text-end">
                    <button type="submit" class="btn btn-warning px-4">
                        <i class="bi bi-save"></i> Cập nhật
                    </button>
                    <a href="/admin/danh-sach-san-pham" class="btn btn-outline-secondary">
                        Hủy
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@include('admin\templates\footer')