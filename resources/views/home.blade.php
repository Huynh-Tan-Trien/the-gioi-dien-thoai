@include('templates.header')

<style>
    .category-btn {
        font-size: 15px;
        font-weight: 500;
        padding: 8px 16px;
        border-radius: 6px;
    }
    .product-card img {
    height: 180px;
    object-fit: contain;
    padding: 10px;
    background: #fff;
    }

    .product-card {
        transition: all 0.3s ease;
    }

    .product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
</style>

<div class="container mt-5">
    <h3 class="fw-bold text-center mb-4 text-primary">
        🔥 Sản Phẩm Nổi Bật
    </h3>

    <!-- Danh sách sản phẩm -->
    <div class="row g-4">
        @foreach ($products as $product)
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card product-card shadow-sm h-100">

                    <img src="{{ asset('images/'.$product->product_img) }}"
                         class="card-img-top"
                         alt="{{ $product->product_name }}">

                    <div class="card-body d-flex flex-column">

                        <span class="badge bg-primary mb-2 align-self-start">
                            {{ $product->category_name }}
                        </span>

                        <h6 class="fw-bold">
                            {{ $product->product_name }}
                        </h6>

                        <p class="text-danger fw-bold mb-2">
                            {{ number_format($product->product_price, 0, ',', '.') }} đ
                        </p>

                        {{-- mô tả ngắn --}}
                        <p class="text-muted small flex-grow-1">
                            {{ Str::limit($product->product_description, 60) }}
                        </p>

                        <a href="/them-gio-hang/{{ $product->product_id }}"
                           class="btn btn-primary mt-auto">
                            <i class="fa-solid fa-cart-plus"></i>
                            Thêm giỏ hàng
                        </a>

                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Giới thiệu -->
    <div class="row mt-5 align-items-center">
        <div class="col-md-6 text-center">
            <img src="{{ asset('admin/img/logo.jfif') }}"
                 class="img-fluid rounded shadow"
                 style="max-width: 220px">
        </div>

        <div class="col-md-6">
            <h4 class="fw-bold text-secondary">Về Chúng Tôi</h4>
            <p>
                <strong>Thế Giới Điện Thoại</strong> chuyên cung cấp
                điện thoại chính hãng từ iPhone, Samsung, Xiaomi, Oppo...
            </p>
            <ul class="list-unstyled">
                <li>✔ Giá tốt – cạnh tranh</li>
                <li>✔ Hàng chính hãng 100%</li>
                <li>✔ Bảo hành uy tín</li>
            </ul>
        </div>
    </div>

</div>


@include('templates.footer')
