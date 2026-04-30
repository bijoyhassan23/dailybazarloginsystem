<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Collection;

class ProductService
{
    /**
     * Get all products with filtering
     */
    public function getAllProducts(?int $vendorId = null, ?int $categoryId = null, bool $active = true, int $perPage = 15)
    {
        $query = Product::query();

        if ($vendorId) {
            $query->where('vendor_id', $vendorId);
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        if ($active) {
            $query->where('is_active', true);
        }

        return $query->paginate($perPage);
    }

    /**
     * Get product by SKU
     */
    public function getProductBySku(string $sku): ?Product
    {
        return Product::where('sku', $sku)->first();
    }

    /**
     * Create product
     */
    public function createProduct(array $data): Product
    {
        return Product::create($data);
    }

    /**
     * Update product
     */
    public function updateProduct(Product $product, array $data): Product
    {
        $product->update($data);
        return $product;
    }

    /**
     * Delete product
     */
    public function deleteProduct(Product $product): bool
    {
        return $product->delete();
    }

    /**
     * Get low stock products
     */
    public function getLowStockProducts(): Collection
    {
        return Product::whereRaw('stock_quantity <= min_stock_level')
            ->where('is_active', true)
            ->get();
    }

    /**
     * Get vendor products
     */
    public function getVendorProducts(int $vendorId, int $perPage = 15)
    {
        return Product::where('vendor_id', $vendorId)
            ->where('is_active', true)
            ->paginate($perPage);
    }

    /**
     * Check stock availability
     */
    public function checkStockAvailability(int $productId, int $quantity): bool
    {
        $product = Product::find($productId);
        return $product && $product->stock_quantity >= $quantity;
    }

    /**
     * Update stock quantity
     */
    public function updateStock(Product $product, int $quantity, string $operation = 'decrease'): bool
    {
        if ($operation === 'decrease') {
            return $product->decreaseStock($quantity);
        } else {
            return $product->increaseStock($quantity);
        }
    }

    /**
     * Search products
     */
    public function searchProducts(string $query, int $perPage = 15)
    {
        return Product::where('name', 'like', "%{$query}%")
            ->orWhere('sku', 'like', "%{$query}%")
            ->where('is_active', true)
            ->paginate($perPage);
    }
}
