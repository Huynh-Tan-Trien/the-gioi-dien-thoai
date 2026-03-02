@include('admin.templates.header')

<div class="container my-5">
    <h2 class="mb-4 text-center text-primary">Danh sách đánh giá từ khách hàng</h2>

    @if(count($contacts) > 0)
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark text-white">
                    <tr>
                        <th>#</th>
                        <th>Họ và tên</th>
                        <th>Email</th>
                        <th>Nội dung đánh giá</th>
                        <th>Ngày gửi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($contacts as $index => $contact)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $contact->custumer_name }}</td>
                            <td>{{ $contact->custumer_email }}</td>
                            <td>{{ $contact->custumer_message }}</td>
                            <td>{{ \Carbon\Carbon::parse($contact->created_at)->format('d/m/Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-info text-center">
            Chưa có đánh giá nào từ khách hàng.
        </div>
    @endif
</div>

@include('admin.templates.footer')
