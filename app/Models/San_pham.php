<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class San_pham extends Model
{
    use HasFactory;

    protected $table = 'san_pham';
    protected $fillable = ['name', 'slug', 'description', 'price', 'category_id'];

    public function category()
    {
        return $this->belongsTo(Danh_muc::class, 'category_id');
    }
}