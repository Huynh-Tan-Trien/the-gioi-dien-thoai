<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contacts extends Model
{

    protected $table = 'contacts'; // tên bảng
    public $timestamps = true; // vì bạn chỉ có created_at, không có updated_at

}
