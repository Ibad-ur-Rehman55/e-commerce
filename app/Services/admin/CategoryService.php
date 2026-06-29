<?php

namespace App\Services\admin;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Interfaces\CategoryRepositoryInterface;
use App\Models\Category;
use App\Exceptions\CategoryAlreadyExistsException;
class CategoryService {


    public function __construct(protected CategoryRepositoryInterface $categoryRepository){}


    public function getAll()
    {
    return $this->categoryRepository->all();
    }

    public function getCategory($id)
    {
    return $this->categoryRepository->find($id);
    }

    public function createCategory(array $data){

        $exist = Category::where('name' , $data['name'])->  exists();

        if($exist){
                        throw new CategoryAlreadyExistsException('Category already exists.');
        }
             $data['slug'] = Str::slug($data['name']);

             return $this->categoryRepository->create($data);
    }


    public function updateCategory($id, $data){

        if (
            isset($data['name']) &&
            $this->categoryRepository->existsByNameExceptId($data['name'], $id)
        )
        {
            throw new CategoryAlreadyExistsException('Category name already exists.');
        }

        if(isset($data['name'])
        ){

            $data['name'] = Str::slug($data['name']);


        }

        return $this->categoryRepository->update($id,$data);
}

public function deleteCategory($id)
{
    $category = $this->categoryRepository->find($id);

    if ($category->products()->exists()) {
        throw new CategoryAlreadyExistsException(
            'Cannot delete category because products exist.'
        );
    }

    return $this->categoryRepository->delete($id);
}
}
