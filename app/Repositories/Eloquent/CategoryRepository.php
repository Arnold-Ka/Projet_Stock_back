<?php

namespace App\Repositories\Eloquent;

use App\Models\Category;
use App\Repositories\Interfaces\CategoryRepositoryInterface;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function getAll(array $with = [])
    {
        return Category::with($with)->get();
    }

    public function find($id, array $with = [])
    {
        return Category::with($with)->find($id);
    }

    public function create(array $data)
    {
        return Category::create($data);
    }

    public function update($id, array $data)
    {
        $category = Category::findOrFail($id);
        $category->update($data);
        return $category;
    }

    public function delete($id)
    {
        $category = Category::findOrFail($id);
        return $category->delete();
    }
    public function paginateWithProducts(int $perPage = 10)
    {
        return Category::with('products')->paginate($perPage);
    }
    public function searchPaginatedWithProducts(string $term, int $perPage = 10)
    {
        return Category::with('products')
            ->where('name', 'LIKE', "%{$term}%")
            ->paginate($perPage);
    }


}
