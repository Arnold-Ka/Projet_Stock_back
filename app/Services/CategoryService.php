<?php

namespace App\Services;

use App\Repositories\Interfaces\CategoryRepositoryInterface;

class CategoryService
{
    protected $categoryRepo;

    public function __construct(CategoryRepositoryInterface $categoryRepo)
    {
        $this->categoryRepo = $categoryRepo;
    }

    public function getAll()
    {
        return $this->categoryRepo->getAll();
    }

    public function find($id)
    {
        return $this->categoryRepo->find($id);
    }

    public function create(array $data)
    {
        return $this->categoryRepo->create($data);
    }

    public function update($id, array $data)
    {
        return $this->categoryRepo->update($id, $data);
    }

    public function delete($id)
    {
        return $this->categoryRepo->delete($id);
    }
    public function getPaginatedWithProducts(int $perPage = 10)
    {
        return $this->categoryRepo->paginateWithProducts($perPage);
    }
    public function searchPaginatedWithProducts(string $term, int $perPage = 10)
    {
        return $this->categoryRepo->paginateWithProductsAndSearch($perPage, $term);
    }

}
