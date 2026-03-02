@include('admin/templates/header')
<style>
    .order-product-img {
        width: 70px;
        height: 70px;
        object-fit: contain;
        border-radius: 8px;
        background: #f8f9fa;
        padding: 5px;
    }
</style>

<div class="container my-4">
    <h4>📦 Chi tiết đơn hàng #{{ $order->order_id }}</h4>

    <p>Ngày đặt: {{ $order->order_date }}</p>
    <p><strong>Khách hàng:</strong> {{ $customer->user_fullname }}</p>
    <p><strong>Địa chỉ:</strong> {{ $customer->user_address }}</p>
    <p><strong>Ghi chú:</strong> {{ $order->order_note }}</p>

    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>Hình ảnh</th>
                <th>Tên sản phẩm</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($details as $d)
                @php $subtotal = $d->order_product_quantity * $d->product_price; $total += $subtotal; @endphp
                <tr>
                    <td>
                        <img src="{{ asset('images/'.$d->product_img) }}" class="order-product-img" alt="{{ $d->product_name }}">
                    </td>
                    <td>{{ $d->product_name }}</td>
                    <td>{{ number_format($d->product_price,0) }}₫</td>
                    <td>{{ $d->order_product_quantity }}</td>
                    <td>{{ number_format($subtotal,0) }}₫</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="4" class="text-end fw-bold">Tổng cộng:</td>
                <td class="fw-bold text-danger">{{ number_format($total,0) }}₫</td>
            </tr>
        </tbody>
    </table>

    {{-- Chỉ admin mới chỉnh sửa --}}
    @if($role == 1)
        <h5 class="mt-4">✏️ Chỉnh sửa đơn hàng</h5>
        <form action="{{ url('/sua-don-hang/'.$order->order_id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label>Trạng thái</label>
                <select name="order_status" class="form-select">
                    <option value="0" {{ $order->order_status==0?'selected':'' }}>Mới đặt</option>
                    <option value="1" {{ $order->order_status==1?'selected':'' }}>Đã xử lý</option>
                    <option value="2" {{ $order->order_status==2?'selected':'' }}>Đã huỷ</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Ghi chú</label>
                <textarea name="order_note" class="form-control">{{ $order->order_note }}</textarea>
            </div>
            <button type="submit" class="btn btn-success">Cập nhật</button>
            <a href="/admin/danh-sach-san-pham" class="btn btn-outline-secondary">
                Quay lại
            </a>
        </form>
    @endif
</div>

@include('admin/templates/footer')
