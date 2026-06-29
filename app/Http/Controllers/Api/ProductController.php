<?php

namespace App\Http\Controllers\Api;
use Illuminate\Http\Request;
use App\Http\Requests\ProductStoreRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Interfaces\CategoryRepositoryInterface;
use App\Interfaces\ProductRepositoryInterface;
use App\Services\admin\ProductService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use App\Models\Category;
use Inertia\Response;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService $productService,
        protected ProductRepositoryInterface $productRepository,
        protected CategoryRepositoryInterface $categoryRepository
    ) {}

    public function index()
    {
    return Inertia::render('admin/Products/Index');

}
public function data(Request $request)
{
    $products = $this->productRepository->all();

    return DataTables::of($products)
        ->addIndexColumn()

        ->addColumn('category', function ($row) {
            return $row->category?->name;
        })

        ->addColumn('image', function ($row) {
            return '<img src="'.$row->image_url.'" width="60" height="60">';
        })

        ->editColumn('status', function ($row) {
            return $row->status
                ? '<span class="badge bg-success">Active</span>'
                : '<span class="badge bg-danger">Inactive</span>';
        })

        ->addColumn('action', function ($row) {
            return '
                <a href="/admin/products/'.$row->id.'/edit"
                   class="btn btn-sm btn-primary me-2">
                    Edit
                </a>

                <button
                    class="btn btn-sm btn-danger delete-product"
                    data-id="'.$row->id.'">
                    Delete
                </button>
            ';
        })

        ->rawColumns(['image', 'status', 'action'])

        ->make(true);
}

    public function create()
    {

        return Inertia::render('admin/Products/Create', [
            'categories' => Category::select('id', 'name')->get(),
        ]);
    }


    public function store(
        ProductStoreRequest $request
    ): RedirectResponse {

        $this->productService->createProduct(
            $request->validated(),
            $request->file('image')
        );
        return redirect()
            ->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    public function edit(int $id): Response
    {
        $product = $this->productRepository->find($id);

        // abort_if(!$product, 404);

        return Inertia::render('admin/Products/Edit', [
            'product' => $this->productRepository->find($id),
            'categories' => Category::select('id', 'name')->get(),
        ]);
    }

    public function update(
        ProductUpdateRequest $request,
        int $id
    ): RedirectResponse {

        $this->productService->updateProduct(
            $id,
            $request->validated(),
            $request->file('image')
        );

        return redirect()
            ->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->productService->deleteProduct($id);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }
}
