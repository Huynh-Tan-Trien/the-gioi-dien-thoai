<?php

namespace App\Http\Controllers\admin;
use Illuminate\Http\Request;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\Products;
use App\Models\Categories;

class ProductController extends Controller
{
    public function insert_form(){
        $categories=Categories::all();
        return view('admin/product_insert_form',['categories'=>$categories]);
    }
    public function action_insert(Request $request){
        $name=$request->input('name');
        $price=$request->input('price');
        $description=$request->input('description');
        if($request->hasFile('img')){
            $request->file('img')->move('images',$request->file('img')->getClientOriginalName());
            $img_name=$request->file('img')->getClientOriginalName();
        }
        $categories=$request->input('category');
        $result=['product_name'=>$name,
                'product_price'=>$price,
                'product_description'=>$description,
                'product_img'=>$img_name,
                'product_category'=>$categories,];
        Products::insert($result);
        return redirect()->to('admin/danh-sach-san-pham');
    }
    public function action_update(REQUEST $request){
        $name= $request->input("name");
        $price= $request->input("price");
        $id= $request->input("id");
        if($request->hasFile('img')){
            $request->file('img')->move('images',$request->file('img')->getClientOriginalName());
            $img_name=$request->file('img')->getClientOriginalName();
        }
        else
            $img_name=$request->input('img_old');
        $description= $request->input("description");
        $categories=$request->input('category');

        $result=['product_name'=>$name,
                'product_img'=>$img_name,
                'product_price'=>$price,
                'product_description'=>$description,
                'product_category'=>$categories,];
        Products::where('product_id',$id)->update($result);
        return redirect()->to('admin/danh-sach-san-pham');
    }

    public function get_all_products(){
            $products=Products::join('category','product_category','=','category_id')->get();
            return view('admin/product_list',['products'=>$products]);
    }
    public function del($id){
        $products=Products::where('product_id',$id)->delete();
        return redirect()->to('admin/danh-sach-san-pham');
    }
    public function info($id){
        $products=Products::join('category','product_category','=','category_id')->where('product_id',$id)->get();
        $categories=Categories::all();
        return view('admin/product_info_form',['products'=>$products,'categories'=>$categories]);
    }

}