<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\Users;
use App\Models\Products;
use App\Models\Categories;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function insert_form() {
      return view('admin/user_insert_form');
    }
    public function register(){
        return view('register_form');
    }
    public function handleRegister(Request $request){

        // Validate
        if ($request->password !== $request->confirm_password) {
            return back()->with('error', 'Mật khẩu nhập lại không khớp');
        }
    
        // Kiểm tra username tồn tại
        if (Users::where('user_usename', $request->username)->exists()) {
            return back()->with('error', 'Tên đăng nhập đã tồn tại');
        }
    
        $result = [
            'user_usename' => $request->username,
            'user_password' => $request->password,
            'user_fullname' => $request->fullname,
            'user_address'  => $request->address,
            'user_role'     => 0
        ];
    
        Users::insert($result);
        return redirect('/dang-nhap')->with('success', 'Đăng ký thành công, vui lòng đăng nhập');
    }
   public function action_update(REQUEST $request){
      $name= $request->input("username");
      $fullname= $request->input("fullname");
      $id= $request->input("id");
      $address= $request->input("address");
      $result=['user_usename'=>$name,
               'user_fullname'=>$fullname,
               'user_address'=>$address];
      Users::where('user_id',$id)->update($result);
      return redirect()->to('admin/danh-sach-nguoi-dung');
   }
   public function action_insert(REQUEST $request){
    // Validate
    if ($request->password !== $request->confirm_password) {
        return back()->with('error', 'Mật khẩu nhập lại không khớp');
    }

    // Kiểm tra username tồn tại
    if (Users::where('user_usename', $request->username)->exists()) {
        return back()->with('error', 'Tên đăng nhập đã tồn tại');
    }

    $name= $request->input("username");
    $fullname= $request->input("fullname");
    $password= $request->input("password");
    $address= $request->input("address");
    $result=['user_usename'=>$name,
             'user_password'=>$password,
             'user_fullname'=>$fullname,
             'user_address'=>$address,
              'user_role'=>0];
    Users::insert($result);
    return redirect()->to('/admin/danh-sach-nguoi-dung');
 }

   public function del($id){
      $users=Users::where('user_id',$id)->delete();
      return redirect()->to('admin/danh-sach-nguoi-dung');
   }
   public function info($id){
      $users=Users::where('user_id',$id)->get();
      return view('admin/user_info_form',['users'=>$users]);
   }

   public function show(Request $request, $id)
   {
       $value = $request->session()->get('key');

   }


    public function get_all_user(Request $request){ 

      if ($request->session()->has('user_id')) {
          

          $users = Users::get();
          return view('admin/user_list', ['users' => $users]);

      } else {
          
          return redirect()->to('/dang-nhap') 
                           ->with('error', 'Bạn phải đăng nhập để xem trang này!');
      }
  }

   public function login(){
      return view('login_form');
   }

   public function handleLogin(Request $request) {
      $username = $request->input("username");
      $password_from_form = $request->input("password");
  
      $user = Users::where('user_usename', $username)->first();

      if ($user && $user->user_password == $password_from_form) {

          if ($user->user_role == 1) {
              
              $request->session()->put('user_id', $user->user_id);
              $request->session()->put('user_fullname', $user->user_fullname);
              $request->session()->put('user_role', $user->user_role); 
              
              return redirect()->to('/admin/dashboard');
          } else {
                $request->session()->put('user_id', $user->user_id);
              $request->session()->put('user_fullname', $user->user_fullname);
              $request->session()->put('user_role', $user->user_role); 
              return redirect()->to('/');
          }
  
      } else {
          return redirect()->to('/dang-nhap')->with('error', 'Tên đăng nhập hoặc mật khẩu không đúng!');
      }
  }

    public function handleLogout(Request $request) {
      $request->session()->flush(); 
      return redirect()->to('/dang-nhap');
    }


    public function profile()
    {
        $userId = session('user_id'); // Lấy id từ session
        $user = Users::find($userId);

        return view('profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $userId = session('user_id');
        $user = Users::find($userId);

        $name = $request->input('name');
        $usename = $request->input('usename');
        $address = $request->input('address');
        $currentPassword = $request->input('current_password');
        $newPassword = $request->input('password');
        $passwordConfirmation = $request->input('password_confirmation');

        $errors = [];

        // Nếu muốn đổi mật khẩu
        if (!empty($newPassword)) {
            // Kiểm tra mật khẩu hiện tại
            if (empty($currentPassword)) {
                $errors['current_password'] = 'Bạn phải nhập mật khẩu hiện tại để đổi mật khẩu mới.';
            } elseif ($currentPassword !== $user->user_password) { // so sánh trực tiếp
                $errors['current_password'] = 'Mật khẩu hiện tại không đúng.';
            }

            // Kiểm tra xác nhận mật khẩu
            if ($newPassword !== $passwordConfirmation) {
                $errors['password_confirmation'] = 'Xác nhận mật khẩu không khớp.';
            }
        }

        if (!empty($errors)) {
            return back()->withErrors($errors)->withInput();
        }

        $user->user_fullname = $name;
        $user->user_usename = $usename;
        $user->user_address = $address;

        if (!empty($newPassword)) {
            $user->user_password = $newPassword; // lưu trực tiếp
        }

        $user->save();

        return back()->with('success', 'Cập nhật thông tin thành công!');
    }

}
