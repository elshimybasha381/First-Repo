<?php

namespace App\Http\Controllers;

use App\Http\Requests\Api\StoreProductRequest;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProductController extends Controller
{
    public function list(Request $request): JsonResponse
    {
        $min = $request->min_price;
        $max = $request->max_price;
        
        $products = Product::when($request->min_price, function($query)use($min){
            $query->where('price', '>=', $min);
        })->when($max, function($query) use($max){
            $query->where('price', '<=', $max);
        })->simplePaginate(10);

        return response()->json([
            'data' => $products
        ], Response::HTTP_OK);
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = new Product();
        $product->name = $request->name;
        $product->stock = $request->stock;
        $product->price = $request->price;
        $product->save();

        return response()->json($product, Response::HTTP_CREATED);
    }

    public function update(StoreProductRequest $request, Product $product): JsonResponse
    {
        $product->name = $request->name;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->save();

        return response()->json([
            'product' => $product
        ], Response::HTTP_CREATED);
        
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'product deleted successfully!'
        ], Response::HTTP_CREATED);
    }



}
