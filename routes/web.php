<?php

// file routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\PreventBackHistory;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\UserController;


Route::get('/', [\App\Http\Controllers\HomeController::class, 'home_view']);

Route::get('/lien-he',function () {
    return view('contact');
});
Route::post('/lien-he/gui', [\App\Http\Controllers\ContactController::class, 'send']);
Route::get('/admin/danh-gia', [\App\Http\Controllers\ContactController::class, 'index']);


Route::get('/profile', [\App\Http\Controllers\UserController::class, 'profile'])->name('profile');
Route::post('/profile/update', [\App\Http\Controllers\UserController::class, 'updateProfile'])->name('profile.update');
Route::get('/danh-sach-san-pham', [\App\Http\Controllers\CartController::class, 'get_all']);
Route::get('/them-gio-hang/{id}', [\App\Http\Controllers\CartController::class, 'add_Cart']);
Route::get('/gio-hang', [\App\Http\Controllers\CartController::class, 'cart']);
Route::post('/cap-nhat-gio-hang', [\App\Http\Controllers\CartController::class, 'update_Cart']);
Route::get('/xoa-gio-hang/{id}', [\App\Http\Controllers\CartController::class, 'del_Cart']);
Route::post('/thanh-toan', [\App\Http\Controllers\CartController::class, 'order']);
Route::get('/don-hang', [\App\Http\Controllers\OrderController::class, 'myOrders']);
Route::get('/don-hang/{id}', [\App\Http\Controllers\OrderController::class, 'orderDetail']);
Route::put('/sua-don-hang/{id}', [\App\Http\Controllers\OrderController::class, 'update']);
Route::get('/xoa-don-hang/{id}', [\App\Http\Controllers\OrderController::class, 'delete']);

Route::get('/dang-nhap',[\App\Http\Controllers\UserController::class, 'login'])->name('login');
Route::get('/dang-ky',[\App\Http\Controllers\UserController::class, 'register'])->name('register');
Route::post('/xu-ly-dang-ky',[\App\Http\Controllers\UserController::class, 'handleRegister']);
Route::post('/xu-ly-dang-nhap', [App\Http\Controllers\UserController::class, 'handleLogin']);
Route::get('/dang-xuat', [App\Http\Controllers\UserController::class, 'handleLogout']);
Route::get('/admin/dashboard', [\App\Http\Controllers\admin\AdminController::class, 'dashboard']);



Route::middleware([PreventBackHistory::class])->group(function () {
    Route::get('/admin/them-nguoi-dung', [\App\Http\Controllers\UserController::class, 'insert_form']);
    Route::post('/admin/xu-ly-them-nguoi-dung', [\App\Http\Controllers\UserController::class, 'action_insert']);
    Route::get('/admin/danh-sach-nguoi-dung', [\App\Http\Controllers\UserController::class, 'get_all_user']);
    Route::get('/admin/xoa-nguoi-dung/{id}', [\App\Http\Controllers\UserController::class, 'del']);
    Route::get('/admin/thong-tin-nguoi-dung/{id}', [\App\Http\Controllers\UserController::class, 'info']);
    Route::post('/admin/xu-ly-cap-nhat-nguoi-dung', [\App\Http\Controllers\UserController::class, 'action_update']);

    Route::get('admin/them-san-pham', [\App\Http\Controllers\admin\ProductController::class, 'insert_form']);
    Route::post('admin/xu-ly-them-san-pham', [\App\Http\Controllers\admin\ProductController::class, 'action_insert']);
    Route::get('admin/danh-sach-san-pham', [\App\Http\Controllers\admin\ProductController::class, 'get_all_products']);
    Route::get('admin/xoa-san-pham/{id}', [\App\Http\Controllers\admin\ProductController::class, 'del']);
    Route::get('admin/thong-tin-san-pham/{id}', [\App\Http\Controllers\admin\ProductController::class, 'info']);
    Route::post('admin/xu-ly-cap-nhat-san-pham', [\App\Http\Controllers\admin\ProductController::class, 'action_update']);

    Route::get('admin/them-danh-muc', [\App\Http\Controllers\CategoryController::class, 'insert_form']);
    Route::post('admin/xu-ly-them-danh-muc-san-pham', [\App\Http\Controllers\CategoryController::class, 'action_insert']);
    Route::get('admin/danh-sach-danh-muc', [\App\Http\Controllers\CategoryController::class, 'get_all_category']);
    Route::get('admin/xoa-danh-muc/{id}', [\App\Http\Controllers\CategoryController::class, 'del']);

    Route::get('laydulieu', function () {
        $data = DB::table('user')->get();
        print_r($data);
    });
});





