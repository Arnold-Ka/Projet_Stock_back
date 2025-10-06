<?php

namespace App\Repositories\Interfaces;

interface CategoryRepositoryInterface
{
    public function getAll();
    public function find($id, array $with = []);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function paginateWithProducts(int $perPage = 10);
    public function searchPaginatedWithProducts(string $term, int $perPage = 10);

}
