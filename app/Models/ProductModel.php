<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductModel extends Model
{
    use HasFactory;

    protected $table = 'products';
    protected $fillable = [
        'name',
        'brand',
        'price',
        'quantity'
    ];

    static public function productCount()
    {
        return self::count();
    }
}
