<?php

namespace App\Services\admin;

use App\Exceptions\ProductException;
use App\Interfaces\ProductRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Exception;

class ProductService
{
    public function __construct(
        protected ProductRepositoryInterface $productRepository
    ) {}

    public function createProduct(array $data, $image = null)
    {
        DB::beginTransaction();

        try {

            $data['slug'] = Str::slug($data['name']);

            if ($data['price'] <= 0) {
                throw ProductException::invalidPrice();
            }

            if ($data['stock'] < 0) {
                throw ProductException::invalidStock();
            }

            $data['status'] = $data['status'] ?? true;

            $product = $this->productRepository->create($data);

            if ($image) {
                $product
                    ->addMedia($image)
                    ->toMediaCollection('products');
            }

            Log::info('Product Created', [
                'product_id' => $product->id,
                'name' => $product->name,
            ]);

            DB::commit();

            return $product;

        } catch (Exception $e) {

            DB::rollBack();

            Log::error($e->getMessage());

            throw $e;
        }
    }

    public function updateProduct(
        int $id,
        array $data,
        $image = null
) {
        DB::beginTransaction();

        try {

            $product = $this->productRepository->find($id);

            if (!$product) {
                throw ProductException::notFound();
            }

            if (isset($data['name'])) {
                $data['slug'] = Str::slug($data['name']);
            }

            if (
                isset($data['price']) &&
                $data['price'] <= 0
            ) {
                throw ProductException::invalidPrice();
            }

            if (
                isset($data['stock']) &&
                $data['stock'] < 0
            ) {
                throw ProductException::invalidStock();
            }

            $product = $this->productRepository->update(
                $id,
                $data
            );

            if ($image) {

                $product->clearMediaCollection(
                    'products'
                );

                $product
                    ->addMedia($image)
                    ->toMediaCollection('products');
            }

            Log::info('Product Updated', [
                'product_id' => $product->id,
            ]);

            DB::commit();

            return $product;

        } catch (Exception $e) {

            DB::rollBack();

            Log::error($e->getMessage());

            throw $e;
        }
    }

    public function deleteProduct(int $id)
    {
        DB::beginTransaction();

        try {

            $product = $this->productRepository->find($id);

            if (!$product) {
                throw ProductException::notFound();
            }

            $product->clearMediaCollection(
                'products'
            );

            $this->productRepository->delete($id);

            Log::info('Product Deleted', [
                'product_id' => $id,
            ]);

            DB::commit();

            return true;

        } catch (Exception $e) {

            DB::rollBack();

            Log::error($e->getMessage());

            throw $e;
        }
    }
}
