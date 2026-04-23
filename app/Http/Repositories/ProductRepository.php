<?php 

namespace App\Http\Repositories;


use App\Models\Product;

class ProductRepository
{
    public function getAllProducts(){
       return Product::select('name','description','price','stock_quantity','sku','is_active')->get();
    }
}
