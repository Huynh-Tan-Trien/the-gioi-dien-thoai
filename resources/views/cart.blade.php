@include('templates.header')

<div class="container py-5">

    <h2 class="mb-4 fw-bold text-center text-primary">
        🛒 Giỏ hàng của bạn
    </h2>

    {{-- Thông báo --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @php 
        $cart = Session::get('cart.products', []); 
    @endphp

    @if(count($cart) > 0)

        <div class="card shadow-lg border-0 mb-4">
            <div class="card-body p-0">

                <form action="/cap-nhat-gio-hang" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="card shadow-lg border-0 mb-4">
                        <div class="card-body p-0">

                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-dark text-white">
                                        <tr>
                                            <th class="text-center">Hình ảnh</th>
                                            <th>Tên sản phẩm</th>
                                            <th class="text-center">Giá</th>
                                            <th class="text-center">Số lượng</th>
                                            <th class="text-center">Tổng</th>
                                            <th class="text-center">Xóa</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @php $total = 0; @endphp

                                        @foreach($cart as $key => $item)
                                            @php 
                                                $subtotal = $item['price'] * $item['item']; 
                                                $total += $subtotal; 
                                            @endphp

                                            <tr>
                                                <td class="text-center">
                                                    <img src="{{ asset('images/'.$item['img']) }}" 
                                                        class="img-fluid rounded border"
                                                        style="max-height: 80px;">
                                                </td>

                                                <td class="fw-semibold">{{ $item['name'] }}</td>

                                                <td class="text-center text-primary fw-bold">
                                                    {{ number_format($item['price']) }} đ
                                                </td>

                                                {{-- Ô chỉnh số lượng --}}
                                                <td class="text-center">
                                                    <input type="number"
                                                        name="quantity[{{ $item['id'] }}]"
                                                        value="{{ $item['item'] }}"
                                                        min="1"
                                                        class="form-control text-center"
                                                        style="width: 80px; margin: auto;">
                                                </td>

                                                <td class="text-center fw-bold text-success">
                                                    {{ number_format($subtotal) }} đ
                                                </td>

                                                <td class="text-center">
                                                    <a href="/xoa-gio-hang/{{$item['id']}}"
                                                        class="btn btn-outline-danger btn-sm rounded-circle">
                                                        ✖
                                                    </a>
                                                </td>
                                            </tr>

                                        @endforeach

                                        <tr class="bg-light">
                                            <td colspan="4" class="text-end fw-bold fs-5">Tổng tiền:</td>
                                            <td colspan="2" class="fw-bold fs-4 text-danger">
                                                {{ number_format($total) }} đ
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>

                    {{-- Nút cập nhật giỏ hàng --}}
                    <div class="mb-3">
                        <button type="submit" class="btn btn-warning px-3 py-1 shadow-sm">
                            🔄 Cập nhật giỏ hàng
                        </button>
                    </div>

                    {{-- Thông tin giao hàng --}}
                    <div class="card shadow border-0 mb-3">
                        <div class="card-header bg-primary text-white fw-bold">
                            Thông tin giao hàng
                        </div>

                        <div class="card-body">
                            <div class="row g-2">

                                {{-- Họ và tên --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Họ và tên</label>
                                    <input type="text" name="customer_name" class="form-control form-control-sm" placeholder="Nhập họ tên..." required>
                                </div>

                                {{-- Số điện thoại --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Số điện thoại</label>
                                    <input type="text" name="customer_phone" class="form-control form-control-sm" placeholder="Nhập số điện thoại..." required>
                                </div>

                                {{-- Địa chỉ giao hàng --}}
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Địa chỉ</label>
                                    <textarea name="customer_address" class="form-control form-control-sm" rows="2" placeholder="Nhập địa chỉ..." required></textarea>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Nút thanh toán --}}
                    <div class="text-end">
                        <button formaction="/thanh-toan" class="btn btn-success px-3 py-1 shadow-sm">
                            Thanh toán →
                        </button>
                    </div>


                </form>


            </div>
        </div>
    @else
        <div class="alert alert-info text-center shadow-sm fs-5 py-4">
            Giỏ hàng của bạn đang trống 😢  
            <br><br>
            <a href="/danh-sach-san-pham" class="btn btn-primary px-4">
                ← Quay lại mua hàng
            </a>
        </div>
    @endif
</div>

@include('templates.footer')
