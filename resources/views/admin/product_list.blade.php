@include('admin\templates\header')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold text-success">Danh sách sản phẩm</h3>
        <h4>
            <a href="danh-sach-danh-muc" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Danh sách danh mục
            </a>
            <a href="them-san-pham" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Thêm sản phẩm
            </a>
            
        </h4>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle shadow-sm">
            <thead class="table-success text-center">
                <tr>
                    <th scope="col">Tên sản phẩm</th>
                    <th scope="col">Giá</th>
                    <th scope="col">Hình ảnh</th>
                    <th scope="col">Mô tả</th>
                    <th scope="col">Danh mục</th>
                    <th scope="col">Chi tiết</th>
                    <th scope="col">Xóa</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                <tr>
                    <td>{{ $product->product_name }}</td>
                    <td class="text-danger fw-bold">{{ number_format($product->product_price, 0, ',', '.') }} đ</td>
                    <td class="text-center">
                        <img src="{{ asset('images/'.$product->product_img) }}" 
                             alt="{{ $product->product_name }}" width="70" height="70" class="rounded">
                    </td>
                    <td>{{ $product->product_description }}</td>
                    <td>{{ $product->category_name }}</td>
                    <td class="text-center">
                        <a href="thong-tin-san-pham/{{ $product->product_id}}" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-eye"></i> Sửa
                        </a>
                    </td>
                    <td class="text-center">
                        <a href="xoa-san-pham/{{ $product->product_id}}" 
                           class="btn btn-outline-danger btn-sm"
                           onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này không?')">
                            <i class="bi bi-trash"></i> Xóa
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@include('admin\templates\footer')