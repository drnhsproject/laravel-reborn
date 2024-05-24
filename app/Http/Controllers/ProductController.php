<?php

namespace App\Http\Controllers;

use App\Classes\ApiResponseClass;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Interfaces\ProductRepositoryInterface;
use App\Models\Product;

class ProductController extends Controller
{

    // private $productRepositoryInterface;
    
    // public function __construct(ProductRepositoryInterface $productRepositoryInterface)
    // {
    //     $this->productRepositoryInterface = $productRepositoryInterface;
    // }
    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $repoProduct = app(ProductRepositoryInterface::class);
        $data = $repoProduct->index();
        return ApiResponseClass::sendResponse(ProductResource::collection($data), 'Data retrieved', 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //
    }
}
