<?php 

namespace App\Http\Repositories;


use App\Models\Product;
use Exception;

class ProductRepository
{
    public function getAllProducts(){
       return Product::whereNull('deleted_at')->get();
    }

    public function store(array $data){
        Product::create($data);
    }

    public function findOrThrowException($id){
        $product = Product::where('id', $id)->first();

        if(!is_null($product)){
            return $product;
        }
        return throw new Exception('Product not found');

    }

    public function update($data,$product){
        
        $product=$this->findOrThrowException($product->id);

        // $product->name = isset($data['name']) ? $data['name'] : $product->name;
        // $product->description = isset($data['description']) ? $data['description'] : $product->description;
        // $product->price = isset($data['price']) ? $data['price'] : $product->price;
        // $product->stock_quantity = isset($data['stock_quantity']) ? $data['stock_quantity'] : $product->stock_quantity;
        // $product->sku = isset($data['sku']) ? $data['sku'] : $product->sku;
        // $product->is_active = isset($data['is_active']) ? $data['is_active'] : $product->is_active;

        // return $product->save();

        $product->update($data);
    }

    public function delete($id){
        
        $product = $this->findOrThrowException($id);

        $product->delete();
    }
} 
