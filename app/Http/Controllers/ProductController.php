<?php

namespace App\Http\Controllers;

use App\Http\Repositories\ProductRepository;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class ProductController extends Controller
{
    protected $productRepository;
    public function __construct(ProductRepository $productRepository)
    {
       $this->productRepository = $productRepository;
    }
    public function index(){
        return view('Product.index');
    }

    public function getProducts(){

        $product = $this->productRepository->getAllProducts();
        return DataTables::of($product)
        ->addColumn('is_active', function($data){
             return $data->is_active === 1 ? '<span class="badge bg-success ">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
        })
        ->addColumn('action', function($data){
            return $data->action_buttons;
        })
        ->escapeColumns([])
        ->make(true);

    }

    public function create(){
        return view('Product.create');
    }
}
