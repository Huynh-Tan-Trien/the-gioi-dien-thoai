<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\Products;
use App\Models\Categories;


class HomeController extends Controller
{   
    // public function index()
    // {
    //     // Lấy 3 sản phẩm mới nhất cho carousel
    //     $product = ProductModel::orderBy('product_id', 'desc')->take(3)->get();
    //     return view('header', compact('carouselProducts'));
    // }
    public function home_view()
    {
        $products=Products::join('category','product_category','=','category_id')->get();
        return view('home',['products'=>$products]);
    }

}
