<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Category;
use App\Models\orders;


class Products extends Model
{

    use HasFactory;  
    //
        protected $table = 'products';

     // تحديد الحقول القابلة للتعيين جماعيًا
     protected $fillable = [
        'name',
        'description',
        'price',
        'category_id',
         'image',
        'stock_quantity',

      

        
    ];
    // في App\Models\Product
public function store()
{
    return $this->belongsTo(Store::class);
}
 public function orders()
    {
        return $this->belongsToMany(orders::class, 'order_items')
                    ->withPivot(['quantity', 'price', 'totall']);
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id','id');
    }
    public function carts()
{
    return $this->hasMany(Cart::class);
}
    // هاد اسم الجدول  اذا غيرت اسمالجدول
}

                                                                                