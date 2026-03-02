@include('admin.templates.header')
<div class="container py-4">

    <h2 class="mb-4">📊 Admin Dashboard</h2>

    <div class="row g-3 justify-content-center">

        <div class="col-sm-6 col-md-3 col-xl-2">
            <a class="nav-link text-decoration-none" href="/admin/danh-sach-nguoi-dung">
                <div class="card shadow p-3 text-center bg-primary text-white h-100">
                    <h4 class="mb-1">{{ $totalUsers }}</h4>
                    <p class="mb-0">Người dùng</p>
                </div>
            </a>
        </div>

        <div class="col-sm-6 col-md-3 col-xl-2">
            <a class="nav-link text-decoration-none" href="/admin/danh-sach-san-pham">
                <div class="card shadow p-3 text-center bg-success text-white h-100">
                    <h4 class="mb-1">{{ $totalProducts }}</h4>
                    <p class="mb-0">Sản phẩm</p>
                </div>
            </a>
        </div>

        <div class="col-sm-6 col-md-3 col-xl-2">
            <a class="nav-link text-decoration-none" href="/don-hang">
                <div class="card shadow p-3 text-center bg-warning text-dark h-100">
                    <h4 class="mb-1">{{ $totalOrders }}</h4>
                    <p class="mb-0">Đơn hàng</p>
                </div>
            </a>
        </div>

        <div class="col-sm-6 col-md-3 col-xl-2">
            <a class="nav-link text-decoration-none" href="/admin/danh-gia">
                <div class="card shadow p-3 text-center bg-info text-white h-100">
                    <h4 class="mb-1">{{ $totalContacts }}</h4>
                    <p class="mb-0">Đánh giá</p>
                </div>
            </a>
        </div>

        <!-- Ngắt dòng để card Doanh thu xuống hàng mới -->
        <div class="w-100"></div>

        <div class="col-sm-6 col-md-3 col-xl-2">
            <div class="card shadow p-3 text-center bg-danger text-white h-100">
                <h4 class="mb-1">{{ number_format($revenue) }} VNĐ</h4>
                <p class="mb-0">Doanh thu</p>
            </div>
        </div>

    </div>



    <hr class="my-4">

    <h4>📈 Doanh thu theo tháng</h4>
    <canvas id="revenueChart" height="120"></canvas>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('revenueChart').getContext('2d');

    const labels = [
        @foreach ($chartData as $item)
            "Tháng {{ $item->month }}",
        @endforeach
    ];

    const data = [
        @foreach ($chartData as $item)
            {{ $item->total }},
        @endforeach
    ];

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Doanh thu',
                data: data,
                borderWidth: 2,
                tension: 0.3
            }]
        }
    });
</script>

@include('admin.templates.footer')