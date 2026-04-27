<?php

namespace App\Http\Controllers;

use App\Http\Repositories\ProductRepository;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class ProductController extends Controller
{
    protected $productRepository;
    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }
    public function index()
    {
        return view('Product.index');
    }

    public function getProducts()
    {

        $product = $this->productRepository->getAllProducts();
        return DataTables::of($product)
            ->addColumn('is_active', function ($data) {
                return $data->is_active === 1 ? '<span class="badge bg-success ">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
            })
            ->addColumn('action', function ($data) {
                return $data->action_buttons;
            })
            ->escapeColumns([])
            ->make(true);
    }

    public function create()
    {
        return view('Product.create');
    }

    public function store(StoreProductRequest $request)
    {
        $this->productRepository->store($request->all());
        return redirect()->route('Product.index')
            ->with('success', 'Product created successfully');
    }

    public function edit(Product $product)
    {
        $this->productRepository->findOrThrowException($product->id);
        return view('Product.edit', compact('product'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $this->productRepository->update($request->all(), $product);
        return redirect()->route('Product.index')->with('success', 'Product update successfully');
    }

    public function destroy(Product $product)
    {
        $this->productRepository->delete($product->id);
        return redirect()->route('Product.index')->with('danger', 'Product deleted successfully');
    }

    public function checkName(Request $request)
    {
        $exists = Product::where('name', $request->name)->when($request->id, function ($query) use ($request) {
            $query->whereNot('id', $request->id);
        })->exists();
        return response()->json(!$exists);
    }
    public function checkSku(Request $request)
    {
        $exists = Product::where('sku', $request->sku)->when($request->id, function ($query) use ($request) {
            $query->whereNot('id', $request->id);
        })->exists();
        return response()->json(!$exists);
    }
}
