<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class OrderController extends Controller
{
    public function myOrders()
    {
        $userId = Session::get('user_id');
        $role   = Session::get('user_role');
        $orders = ($role == 1)
            ? DB::table('orders')->orderBy('order_id', 'desc')->get()
            : DB::table('orders')->where('order_customer', $userId)->orderBy('order_id', 'desc')->get();

        if($role == 1){
            return view('admin/order', compact('orders'));
        }
        else
            return view('order', compact('orders'));
    }

    public function orderDetail($id)
    {
        $userId = Session::get('user_id');
        $role   = Session::get('user_role');

        $order = DB::table('orders')->where('order_id', $id)->first();
        if (!$order) return redirect('/don-hang')->with('error', 'Đơn hàng không tồn tại!');

        // Quyền hạn
        if ($role != 1 && $order->order_customer != $userId) {
            return redirect('/don-hang')->with('error', 'Bạn không có quyền xem đơn hàng này!');
        }

        $details = DB::table('order_details')
            ->join('products', 'order_details.order_product_id', '=', 'products.product_id')
            ->where('order_id', $id)
            ->get();

        $customer = DB::table('user')->where('user_id', $order->order_customer)->first();
        
        if($role == 1){
            return view('admin/order_detail', compact('order', 'details', 'customer', 'role'));
        }
        else
            return view('order_detail', compact('order', 'details', 'customer', 'role'));
    }

    public function update(Request $request, $id)
    {
        if (Session::get('user_role') != 1) {
            return redirect('/don-hang')->with('error', 'Bạn không có quyền sửa đơn hàng này!');
        }

        DB::table('orders')->where('order_id', $id)->update([
            'order_status' => $request->input('order_status'),
            'order_note'   => $request->input('order_note')
        ]);

        return redirect('/don-hang')->with('success', 'Cập nhật thành công!');
    }

    public function delete($id)
    {
        if (Session::get('user_role') != 1) {
            return redirect('/don-hang')->with('error', 'Bạn không có quyền xóa đơn hàng!');
        }

        DB::beginTransaction();

        try {
            DB::table('order_details')->where('order_id', $id)->delete();
            DB::table('orders')->where('order_id', $id)->delete();

            DB::commit();
            return redirect('/don-hang')->with('success', 'Xóa đơn hàng thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect('/don-hang')->with('error', 'Lỗi hệ thống!');
        }
    }
}
