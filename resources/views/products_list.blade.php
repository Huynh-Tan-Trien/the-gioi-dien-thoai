@include('templates.header')

<style>
    .category-btn {
        font-size: 15px;
        font-weight: 500;
        padding: 8px 16px;
        border-radius: 6px;
    }

    /* Card */
    .product-card {
        transition: all .3s ease-in-out;
        border-radius: 12px;
        overflow: hidden;
    }

    .product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 .5rem 1.5rem rgba(0,0,0,.15);
    }

    /* Image */
    .product-card img {
        height: 200px;
        object-fit: contain;
        padding: 10px;
        background: #fff;
        transition: transform .3s ease;
    }

    .product-card:hover img {
        transform: scale(1.05);
    }

    /* Title */
    .product-card:hover .card-title {
        color: var(--bs-primary);
    }

    /* Button */
    .product-card .btn {
        transition: all .3s ease;
    }

    .product-card:hover .btn {
        transform: scale(1.05);
    }
</style>

<div class="container mt-5">

    <h2 class="fw-bold text-primary text-center mb-4">
        Các Sản Phẩm Của Chúng Tôi
    </h2>

    <div class="row mb-4">
        <div class="col-md-12 row g-4">

            @foreach ($products as $product)
                <div class="col-sm-6 col-lg-4">
                    <div class="card product-card shadow-sm h-100 border-0">

                        <img src="{{ asset('images/'.$product->product_img) }}"
                             class="card-img-top"
                             alt="{{ $product->product_name }}">

                        <div class="card-body d-flex flex-column">

                            <span class="badge bg-primary align-self-start mb-2">
                                {{ $product->category_name }}
                            </span>

                            <h5 class="card-title fw-bold">
                                {{ $product->product_name }}
                            </h5>

                            <p class="text-danger fw-bold mb-1">
                                {{ number_format($product->product_price, 0, ',', '.') }} đ
                            </p>

                            <p class="text-muted small flex-grow-1">
                                {{ $product->product_description }}
                            </p>

                            <a href="/them-gio-hang/{{$product->product_id}}"
                               class="btn btn-primary w-100 mt-2">
                                <i class="fa-solid fa-cart-plus me-1"></i>
                                Thêm vào giỏ
                            </a>

                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</div>

@include('templates.footer')
