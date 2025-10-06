<?php

namespace App\Services;

use App\Repositories\Interfaces\ProductRepositoryInterface;

class ProductService
{
    protected $productRepo;

    public function __construct(ProductRepositoryInterface $productRepo)
    {
        $this->productRepo = $productRepo;
    }

    public function getAll(array $with = [])
    {
        return $this->productRepo->getAll($with);
    }

    public function find($id)
    {
        return $this->productRepo->find($id);
    }

    public function findById($id, array $with = [])
    {
        return $this->productRepo->findById($id, $with);
    }

    public function create(array $data)
    {
        if ($data['price'] <= 0) {
            throw new \Exception('Le prix doit être supérieur à 0.');
        }

        return $this->productRepo->create($data);
    }

    public function update($id, array $data)
    {
        return $this->productRepo->update($id, $data);
    }

    public function delete($id)
    {
        return $this->productRepo->delete($id);
    }

    public function increaseQuantity($id, $amount)
    {
        $product = $this->productRepo->find($id);

        if (!$product) return null;

        $newQuantity = $product->quantity + $amount;

        return $this->productRepo->update($id, ['quantity' => $newQuantity]);
    }

    public function decreaseQuantity($id, $amount)
    {
        $product = $this->productRepo->find($id);

        if (!$product || $product->quantity < $amount) return null;

        $newQuantity = $product->quantity - $amount;

        return $this->productRepo->update($id, ['quantity' => $newQuantity]);
    }
    public function getPaginatedWithSearch($perPage, $page, $search = null, array $with = [])
    {
        return $this->productRepo->getPaginatedWithSearch($perPage, $page, $search, $with);
    }
    
}
