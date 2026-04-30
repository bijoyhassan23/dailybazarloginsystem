<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function index(Request $request)
    {
        try {
            $products = $this->productService->getAllProducts(
                vendorId: $request->query('vendor_id'),
                categoryId: $request->query('category_id'),
                active: $request->query('active', true) === 'true',
                perPage: $request->query('per_page', 15)
            );

            return response()->json(['success' => true, 'data' => $products], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 422);
        }
    }

    public function show(Product $product)
    {
        try {
            $this->authorize('view', $product);
            return response()->json(['success' => true, 'data' => $product->load(['category', 'vendor'])], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 422);
        }
    }

    public function store(Request $request)
    {
        try {
            $this->authorize('create', Product::class);

            $validated = $request->validate([
                'name' => 'required|string',
                'sku' => 'required|unique:products,sku',
                'description' => 'nullable|string',
                'category_id' => 'required|exists:categories,id',
                'vendor_id' => 'required|exists:vendors,id',
                'price' => 'required|numeric|min:0',
                'stock_quantity' => 'required|integer|min:0',
                'min_stock_level' => 'required|integer|min:0',
            ]);

            $product = $this->productService->createProduct($validated);

            return response()->json(['success' => true, 'message' => 'Product created', 'data' => $product], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 422);
        }
    }

    public function update(Request $request, Product $product)
    {
        try {
            $this->authorize('update', $product);

            $validated = $request->validate([
                'name' => 'sometimes|string',
                'sku' => 'sometimes|unique:products,sku,' . $product->id,
                'description' => 'nullable|string',
                'category_id' => 'sometimes|exists:categories,id',
                'price' => 'sometimes|numeric|min:0',
                'stock_quantity' => 'sometimes|integer|min:0',
                'min_stock_level' => 'sometimes|integer|min:0',
            ]);

            $product = $this->productService->updateProduct($product, $validated);

            return response()->json(['success' => true, 'message' => 'Product updated', 'data' => $product], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 422);
        }
    }

    public function destroy(Product $product)
    {
        try {
            $this->authorize('delete', $product);
            $this->productService->deleteProduct($product);
            return response()->json(['success' => true, 'message' => 'Product deleted'], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 422);
        }
    }

    public function lowStock()
    {
        try {
            $products = $this->productService->getLowStockProducts();
            return response()->json(['success' => true, 'data' => $products], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 422);
        }
    }

    public function search(Request $request)
    {
        try {
            $products = $this->productService->searchProducts($request->query('q', ''));
            return response()->json(['success' => true, 'data' => $products], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 422);
        }
    }
}
