<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\Users;
use App\Models\Categories;
use App\Models\Orders;
use App\Models\OrderDetail;
use App\Models\Products;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class CartController extends Controller
{
    // Thêm sản phẩm vào giỏ hàng
    public function add_Cart( Request $request,$id)
    {
        if($request->session()->has('user_id'))
        {
            $product = Products::join('category','product_category','=','category_id')
            ->where('product_id',$id)
            ->first();

            // Lấy giỏ hàng hiện tại (nếu chưa có thì là mảng rỗng)
            $cart = Session::get('cart.products', []);

            $found = false;

            // Kiểm tra sản phẩm đã có trong giỏ hàng chưa
            foreach ($cart as &$item) {
                if ($item['id'] == $id) {
                    $item['item']++;   // Tăng số lượng
                    $found = true;
                    break;
                }
            }

            // Nếu chưa có thì thêm mới
            if (!$found) {
                $cart[] = [
                    'id' => $id,
                    'item' => 1,
                    'img' => $product->product_img,
                    'name' => $product->product_name,
                    'price' => $product->product_price
                ];
            }

            // Lưu lại vào session
            Session::put('cart.products', $cart);

            return redirect()->to('/danh-sach-san-pham');
        }
        else{
            return redirect()->to('/dang-nhap')->with('error', 'Bạn phải đăng nhập để mua hàng!');
        }
    }

    // Xóa sản phẩm khỏi giỏ hàng
    public function del_Cart($id)
    {
        $cart = Session::get('cart.products', []);

        foreach ($cart as $key => $item) {
            if ($item['id'] == $id) {
                unset($cart[$key]);   // xóa đúng phần tử
                break;
            }
        }

        $cart = array_values($cart);

        Session::put('cart.products', $cart);

        return redirect()->back()->with('success', 'Xóa sản phẩm thành công!');
    }

    public function update_Cart(Request $request)
    {
        $quantities = $request->quantity; // mảng id => số lượng

        $cart = Session::get('cart.products', []);

        foreach ($cart as $key => $item) {
            if (isset($quantities[$item['id']])) {
                $qty = (int)$quantities[$item['id']];
                $cart[$key]['item'] = max(1, $qty); // số lượng tối thiểu là 1
            }
        }

        Session::put('cart.products', $cart);

        return redirect()->back()->with('success', 'Cập nhật giỏ hàng thành công!');
    }

    public function get_all(Request $request){
        $query = Products::join(
            'category',
            'products.product_category',
            '=',
            'category.category_id'
        );
        
        // Tìm kiếm
        if ($request->filled('keyword')) {
            $query->where('products.product_name', 'like', '%' . $request->keyword . '%');
        }
        
        // Lọc danh mục
        if ($request->filled('category')) {
            $query->where('products.product_category', $request->category);
        }
        
        // Sắp xếp giá
        if ($request->filled('sort_price')) {
            if (in_array($request->sort_price, ['asc', 'desc'])) {
                $query->orderBy('products.product_price', $request->sort_price);
            }
        }
        
        $products = $query->select('products.*', 'category.category_name')->get();
        $categories = Categories::all();
        
        return view('products_list', [
            'products' => $products,
            'categories' => $categories,
            'sort_price' => $request->sort_price ?? ''
        ]);        
    }

    public function cart(Request $request){
        if($request->session()->has('user_id')){
            return view('cart');
        }
        return redirect()->to('/dang-nhap')->with('error', 'Bạn phải đăng nhập để xem giỏ hàng!');   
    }
    public function order(Request $request)
    {
        // Lấy thông tin từ form
        $customer_name = $request->input('customer_name');
        $customer_phone = $request->input('customer_phone');
        $customer_address = $request->input('customer_address');

        // Kiểm tra nếu thông tin chưa nhập
        if (!$customer_name || !$customer_phone || !$customer_address) {
            return redirect()->back()->with('error', 'Vui lòng nhập đầy đủ thông tin giao hàng!');
        }

        $user = session()->get('user_id');

        $result = [
            'order_date' => Carbon::now(),
            'order_customer' => $user,
            'order_status' => 1,
            'order_note' => "Khách hàng: $customer_name, SDT: $customer_phone, Địa chỉ: $customer_address"
        ];

        // Tạo đơn hàng
        $order_id = Orders::insertGetId($result);

        $arr = session()->get('cart.products', []);

        // Lưu chi tiết đơn hàng
        foreach ($arr as $item) {
            OrderDetail::insert([
                'order_id' => $order_id,
                'order_product_id' => $item['id'],
                'order_product_quantity' => $item['item'],
                'order_product_price' => $item['price'],
            ]);
        }

        // Xóa giỏ hàng sau khi đặt
        session()->forget('cart.products');

        return redirect()->to('/danh-sach-san-pham')->with('success', 'Đặt hàng thành công!');
    }
}