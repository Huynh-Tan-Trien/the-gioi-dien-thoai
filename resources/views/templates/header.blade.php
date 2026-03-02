<!DOCTYPE html>
<html lang="vi"> <head>
    <title>Thế Giới Điện Thoại</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        .fakeimg {
            height: 200px;
            background: #aaa;
            }
        /* Giảm cỡ chữ navbar */
        .navbar {
            font-size: 14px; /* mặc định Bootstrap là ~16px */
        }

        /* Link trong navbar */
        .navbar .nav-link {
            font-size: 14px;
            padding: 6px 10px;
        }

        .navbar .nav-link.active {
            color: #ffc107 !important;
            font-weight: bold;
        }


        /* Brand (Dashboard / logo) */
        .navbar-brand {
            font-size: 16px;
        }

        /* Select + search trong navbar */
        .navbar .form-select,
        .navbar .form-control,
        .navbar .btn {
            font-size: 14px;
            padding: 4px 10px;
        }

        /* Dropdown user */
        .navbar .dropdown-menu {
            font-size: 14px;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
</head>
<body class="bg-light">

<div class="p-5 bg-primary text-white text-center">
    <h1>THẾ GIỚI ĐIỆN THOẠI</h1>
    <p>Chào mừng quý khách đã đến với cửa hàng của chúng tôi</p>
</div>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
    <div class="collapse navbar-collapse" id="navbarNav">
        <img src="{{ asset('admin/img/logo.jfif') }}"
                    class="img-fluid rounded shadow"
                    style="max-width: 70px">
        @if (session('user_role')==1)
            <a class="navbar-brand fw-bold text-warning" href="/admin/dashboard">
                <i class="fa-solid fa-shop me-2"></i>Dashboard
            </a>
        @endif
        <ul class="navbar-nav me-auto">
            
        <li class="nav-item">
            <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">
                <i class="fa-solid fa-house me-1"></i>Trang Chủ
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->is('danh-sach-san-pham*') ? 'active' : '' }}" href="/danh-sach-san-pham">
                <i class="fa-solid fa-box me-1"></i>Sản phẩm
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->is('lien-he') ? 'active' : '' }}" href="/lien-he">
                <i class="fa-solid fa-phone me-1"></i>Liên hệ
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->is('don-hang*') ? 'active' : '' }}" href="/don-hang">
                <i class="fa-solid fa-box me-1"></i>Đơn hàng
            </a>
        </li>

        </ul>

        <form class="d-flex me-3" id="filter-form" action="/danh-sach-san-pham" method="GET">

            <select name="category" class="form-select me-2 auto-submit">
                <option value="">Tất cả</option>
                @foreach ($categories as $cat)
                <option value="{{ $cat->category_id }}"
                    @if(request()->get('category') == $cat->category_id) selected @endif>
                    {{ $cat->category_name }}
                </option>
                @endforeach
            </select>
            
            <select name="sort_price" class="form-select me-2 auto-submit">
                <option value="">Giá</option>
                <option value="asc" @if(request()->get('sort_price') == 'asc') selected @endif>Giá thấp → cao</option>
                <option value="desc" @if(request()->get('sort_price') == 'desc') selected @endif>Giá cao → thấp</option>
            </select>

            <input class="form-control me-2" type="search" name="keyword" placeholder="Tìm sản phẩm..." value="{{ request('keyword') }}">
            
            <button class="btn btn-warning" type="submit">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </form>

        <ul class="navbar-nav align-items-center">

            <li class="nav-item">
                <a class="nav-link" href="/gio-hang">
                    🛒
                    {{ session()->has('cart.products') ? count(session('cart.products')) : 0 }}
                </a>
            </li>

            @if (Session::has('user_id'))
                <li class="nav-item dropdown ms-3">
                    <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fa-solid fa-user-check"></i>
                        {{ Session::get('user_fullname') }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark">
                        <li>
                            <a class="dropdown-item" href="/profile">
                                Tài khoản
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="/dang-xuat">
                                Đăng xuất
                            </a>
                        </li>
                    </ul>
                </li>
            @else
                <li class="nav-item ms-3">
                    <a class="btn btn-outline-warning" href="/dang-nhap">
                        Đăng nhập
                    </a>
                </li>
            @endif

        </ul>
    </div>

</nav>
<script>
    // Lấy tất cả select cần auto submit
    const autoSubmitSelects = document.querySelectorAll('.auto-submit');
    const filterForm = document.getElementById('filter-form');

    autoSubmitSelects.forEach(select => {
        select.addEventListener('change', () => {
            filterForm.submit();
        });
    });
</script>

<div class="container mt-5">