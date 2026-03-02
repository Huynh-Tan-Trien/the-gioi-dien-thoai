<!DOCTYPE html>
<html lang="vi"> <head>
    <title>Quản lý - Thế Giới Điện Thoại</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        .fakeimg {
            height: 200px;
            background: #aaa;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">

<div class="p-5 bg-primary text-white text-center">
    <h1>Administrator</h1>
</div>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-warning" href="/">
            <i class="fa-solid fa-shop me-2"></i>Trang Chủ
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">

            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}"
                href="/admin/dashboard">
                    <i class="fa-solid fa-house me-1"></i>Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/danh-sach-nguoi-dung*') ? 'active' : '' }}"
                href="/admin/danh-sach-nguoi-dung">
                    <i class="fa-solid fa-users me-1"></i>Người dùng
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/danh-sach-san-pham*') ? 'active' : '' }}"
                href="/admin/danh-sach-san-pham">
                    <i class="fa-solid fa-box me-1"></i>Sản phẩm
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('don-hang*') ? 'active' : '' }}"
                href="/don-hang">
                    <i class="fa-solid fa-box me-1"></i>Đơn hàng
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/danh-gia*') ? 'active' : '' }}"
                href="/admin/danh-gia">
                    <i class="fa-solid fa-comment me-1"></i>Đánh giá
                </a>
            </li>

                @if (Session::has('user_id'))
                    <li class="nav-item dropdown ms-lg-3">
                        <a class="nav-link dropdown-toggle text-white" href="#" id="navbarUserDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-user-check me-1"></i>
                            {{ Session::get('user_fullname', 'Admin') }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="navbarUserDropdown">
                            <li>
                                <a class="dropdown-item" href="/dang-xuat">
                                    <i class="fa-solid fa-right-from-bracket me-1"></i>
                                    Đăng xuất
                                </a>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-outline-warning px-3" href="/dang-nhap">
                            <i class="fa-solid fa-right-to-bracket me-1"></i>
                            Đăng nhập
                        </a>
                    </li>
                @endif
                </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">