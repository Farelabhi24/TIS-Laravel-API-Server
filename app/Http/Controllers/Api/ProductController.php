<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @tags Products
 */
class ProductController extends Controller
{
    /**
     * List semua produk
     *
     * Mengembalikan daftar produk dengan pagination.
     */
    public function index(): AnonymousResourceCollection
    {
        $products = Product::latest()->paginate(10);
        return ProductResource::collection($products);
    }

    /**
     * Buat produk baru
     *
     * Menyimpan produk baru ke database.
     */
    public function store(StoreProductRequest $request): ProductResource
    {
        $product = Product::create($request->validated());
        return new ProductResource($product);
    }

    /**
     * Detail produk
     *
     * Menampilkan data satu produk berdasarkan ID.
     */
    public function show(Product $product): ProductResource
    {
        return new ProductResource($product);
    }

    /**
     * Update produk
     *
     * Memperbarui data produk yang ada.
     */
    public function update(UpdateProductRequest $request, Product $product): ProductResource
    {
        $product->update($request->validated());
        return new ProductResource($product);
    }

    /**
     * Hapus produk
     *
     * Menghapus produk dari database.
     *
     * @response 200 {"message": "Product deleted successfully."}
     */
    public function destroy(Product $product): JsonResponse
    {
        $product->delete();
        return response()->json(['message' => 'Product deleted successfully.'], 200);
    }
}