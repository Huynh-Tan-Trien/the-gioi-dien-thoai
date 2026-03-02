<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Tổng số user
        $totalUsers = DB::table('user')->count();

        // Tổng sản phẩm
        $totalProducts = DB::table('products')->count();

        // Tổng đơn hàng
        $totalOrders = DB::table('orders')->count();

        $totalContacts = DB::table('contacts')->count();

        // Doanh thu (tổng tiền các đơn hàng)
        $revenue = DB::table('order_details')
            ->select(DB::raw('SUM(order_product_quantity * order_product_price) as total'))
            ->value('total');

        // Doanh thu theo tháng (phục vụ BIỂU ĐỒ)
        $chartData = DB::table('orders')
            ->select(
                DB::raw('MONTH(order_date) as month'),
                DB::raw('SUM(order_details.order_product_quantity * order_details.order_product_price) as total')
            )
            ->join('order_details', 'orders.order_id', '=', 'order_details.order_id')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin/dashboard', [
            'totalUsers' => $totalUsers,
            'totalProducts' => $totalProducts,
            'totalOrders' => $totalOrders,
            'totalContacts' => $totalContacts,
            'revenue' => $revenue,
            'chartData' => $chartData
        ]);
    }
}
