<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Services\admin\CategoryService;
use App\Exceptions\CategoryAlreadyExistsException;

class CategoryController extends Controller
{
    public function __construct(
        protected CategoryService $categoryService
    ) {}

        public function index()
        {
            $categories = $this->categoryService->getAll();

            return Inertia::render('admin/Category/Index', [
                'categories' => $categories
            ]);
        }

    public function create()
    {
        return Inertia::render('admin/Category/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        try {
            $this->categoryService->createCategory($request->all());

            return redirect()
                ->route('categories.index')
                ->with('success', 'Category created successfully');
        } catch (CategoryAlreadyExistsException $e) {

            return back()->withErrors([
                'name' => $e->getMessage()
            ]);
        }
    }

    public function edit($id)
    {
        $category = $this->categoryService->getCategory($id);

        return Inertia::render('admin/Category/Edit', [
            'category' => $category
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        try {
            $this->categoryService->updateCategory($id, $request->all());

            return redirect()
                ->route('categories.index')
                ->with('success', 'Category updated successfully');

        } catch (CategoryAlreadyExistsException $e) {

            return back()->withErrors([
                'name' => $e->getMessage()
            ]);
        }
    }

    public function destroy($id)
    {
        try {
            $this->categoryService->deleteCategory($id);

            return redirect()
                ->route('categories.index')
                ->with('success', 'Category deleted successfully');

        } catch (CategoryAlreadyExistsException $e) {

            return back()->withErrors([
                'error' => $e->getMessage()
            ]);
        }
    }
}


