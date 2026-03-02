<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\Products;
use App\Models\Categories;

class CategoryController extends Controller
{
    public function insert_form(){
        return view('admin/category_insert_form');
    }
    public function action_insert(Request $request){
        $name=$request->input('name');
        $result=['category_name'=>$name,];
        Categories::insert($result);
        return redirect()->to('admin/danh-sach-danh-muc');
    }
    public function action_update(REQUEST $request){
        $name= $request->input("name");
        $result=['category_name'=>$name,];
        Categories::where('category_id',$id)->update($result);
        return redirect()->to('admin/danh-sach-danh-muc');
    }
    public function get_all_category(){
        $categories=Categories::get();
        return view('admin/category_list',['categories'=>$categories]);
    }
    public function del($id){
        $categories=Categories::where('category_id',$id)->delete();
        return redirect()->to('admin/danh-sach-danh-muc');
    }

}