@include('templates.header')

    <div class="p-5 bg-primary text-white text-center">
        <h1>Liên hệ chúng tôi</h1>
        <p>Đội ngũ hỗ trợ luôn sẵn sàng đồng hành cùng bạn</p>
    </div>

    <div class="container my-5">
        <div class="row g-4">

            <!-- Thông tin liên hệ -->
            <div class="col-md-5">
                <div class="contact-box">
                    <h4 class="text-warning fw-bold mb-3">Thông tin liên hệ</h4>
                    <p><i class="fas fa-home me-2"></i> 33 Vĩnh Viễn, phường Vườn Lài, TP.HCM</p>
                    <p><i class="fas fa-envelope me-2"></i> thegioidienthoai@gmail.com.vn</p>
                    <p><i class="fas fa-phone me-2"></i> +84 123 456 789</p>
                    <p><i class="fas fa-print me-2"></i> +84 987 654 321</p>

                    <h5 class="text-warning mt-4">Mạng xã hội</h5>
                    <a href="#" class="text-dark me-3 fs-4"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-dark me-3 fs-4"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-dark me-3 fs-4"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-dark me-3 fs-4"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <!-- Form liên hệ -->
            <div class="col-md-7">
                <div class="contact-box">
                    <h4 class="fw-bold mb-3">Gửi tin nhắn về trãi nghiệm của bạn cho chúng tôi</h4>

                    {{-- Thông báo thành công --}}
                    @if(session('success'))
                        <div class="alert alert-success mb-3">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Thông báo lỗi --}}
                    @if($errors->any())
                        <div class="alert alert-danger mb-3">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="/lien-he/gui" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Họ và tên</label>
                            <input type="text" name="name" class="form-control" placeholder="Nhập họ tên của bạn" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Nhập email của bạn" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Đánh Giá</label>
                            <textarea name="message" rows="5" class="form-control" placeholder="Nội dung đánh giá..." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fa-solid fa-paper-plane me-1"></i> Gửi đánh giá
                        </button>
                    </form>
                </div>
            </div>


        </div>
    </div>
@include('templates.footer')