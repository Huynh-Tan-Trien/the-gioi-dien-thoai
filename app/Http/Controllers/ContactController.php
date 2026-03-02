<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contacts;

class ContactController extends Controller
{
    public function send(Request $request)
    {

        $name = $request->input('name');
        $email = $request->input('email');
        $message = $request->input('message');

        // Lưu vào database
        Contacts::insert([
            'custumer_name'    => $name,
            'custumer_email'   => $email,
            'custumer_message' => $message,
            'created_at'       => now(),
        ]);
        return redirect()->back()->with('success', 'Cảm ơn bạn! Chúng tôi đã nhận được đánh giá.');
    }

    public function index()
    {
        // Lấy tất cả contact, sắp xếp theo mới nhất
        $contacts = Contacts::orderBy('created_at', 'desc')->get();

        return view('admin/contact_list', compact('contacts'));
    }
}
