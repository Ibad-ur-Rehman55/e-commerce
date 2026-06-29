<?php

namespace App\Repositories;

use App\Interfaces\ProductRepositoryInterface;
use App\Models\Product;

    class ProductRepository implements ProductRepositoryInterface
    {

        public function all()
        {
            return Product::with('category')->get()->map(function ($product) {
                $product->image_url = $product->getFirstMediaUrl('products');
                return $product;
            });
        }

    public function find(int $id)
    {
        return Product::with('category')->find($id);
    }

    public function create(array $data)
    {
        return Product::create($data);
    }

    public function update(int $id, array $data)
    {
        $product = Product::findOrFail($id);

        $product->update($data);

        return $product->fresh(['category']);
    }

    public function delete(int $id)
    {
        return Product::destroy($id);
    }
}
