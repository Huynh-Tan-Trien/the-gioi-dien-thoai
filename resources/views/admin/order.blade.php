@include('admin/templates/header')

<div class="container my-4">
    <h4>📦 Đơn hàng của tôi</h4>

    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>Mã</th>
                <th>Ngày đặt</th>
                <th>Trạng thái</th>
                <th>Chi tiết</th>
                @if(session('user_role') == 1)
                    <th>Tùy chọn</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse($orders as $order)
            <tr>
                <td>#{{ $order->order_id }}</td>
                <td>{{ $order->order_date }}</td>
                <td>
                    @if($order->order_status == 0) Mới đặt
                    @elseif($order->order_status == 1) Đã xử lý
                    @else Đã huỷ
                    @endif
                </td>
                <td>
                    <a href="/don-hang/{{ $order->order_id }}" class="btn btn-sm btn-primary">Xem</a>
                </td>

                @if(session('user_role') == 1)
                <td>
                    <a href="/xoa-don-hang/{{ $order->order_id }}" 
                       onclick="return confirm('Bạn có chắc chắn muốn xóa đơn hàng này?');"
                       class="btn btn-sm btn-danger">Xóa</a>
                </td>
                @endif
            </tr>
            @empty
            <tr>
                <td colspan="{{ session('user_role') == 1 ? 5 : 4 }}" class="text-danger fw-bold">
                    Chưa có đơn hàng nào được đặt
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@include('admin/templates/footer')