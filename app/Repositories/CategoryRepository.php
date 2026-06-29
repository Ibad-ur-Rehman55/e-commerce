<?php

namespace App\Repositories;

use App\Models\Category;
use App\Interfaces\CategoryRepositoryInterface;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function all()
    {
        return Category::latest()->get();
    }

    public function find($id)
    {
        return Category::findOrFail($id);
    }

    public function create(array $data)
    {
        return Category::create($data);
    }

    public function update($id,  $data)
    {
        $category = $this->find($id);
        $category->update($data);
    }

    public function delete($id)
    {
        $category = $this->find($id);
        $category->delete();
    }


public function existsByNameExceptId($name, $id)
{
    return Category::where('name', $name)
        ->where('id', '!=', $id)
        ->exists();
}
}
