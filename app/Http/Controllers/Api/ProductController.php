<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\ProductService;

class ProductController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function index(Request $request)
    {
        try {
            $search = $request->query('search'); 
            $perPage = $request->query('perPage', 10); 
            $page = $request->query('page', 1);
        
            $products = $this->productService->getPaginatedWithSearch(
                $perPage,
                $page,
                $search,
                ['category']
            );
        
            return response()->json($products);
        } catch (\Throwable $e) {
            
            \Log::error("Erreur dans ProductController@index : " . $e->getMessage());
        
            
            return response()->json([
                'message' => 'Erreur serveur',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    


    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'quantity' => 'required|integer|min:0',
        ]);

        $product = $this->productService->create($data);

        return response()->json($product, 201);
    }

    public function show($id)
    {
        $product = $this->productService->find($id, ['category']);

        if (!$product) {
            return response()->json(['message' => 'Produit non trouvé'], 404);
        }

        return response()->json($product);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric|min:0',
            'category_id' => 'sometimes|required|exists:categories,id',
            'quantity' => 'sometimes|required|integer|min:0',
        ]);

        $product = $this->productService->update($id, $data);

        if (!$product) {
            return response()->json(['message' => 'Produit non trouvé'], 404);
        }

        return response()->json($product);
    }

    public function destroy($id)
    {
        $this->productService->delete($id);
        return response()->json(['message' => 'Produit supprimé avec succès.']);
    }

    //  Augmenter stock
    public function increaseStock(Request $request, $id)
    {
        $request->validate(['amount' => 'required|integer|min:1']);

        $product = $this->productService->increaseQuantity($id, $request->amount);

        return response()->json($product);
    }

    //  Diminuer stock
    public function decreaseStock(Request $request, $id)
    {
        $request->validate(['amount' => 'required|integer|min:1']);

        $product = $this->productService->decreaseQuantity($id, $request->amount);

        if (!$product) {
            return response()->json(['message' => 'Quantité insuffisante ou produit introuvable.'], 400);
        }

        return response()->json($product);
    }

    //  Vider stock
    public function clearStock($id)
    {
        $product = $this->productService->update($id, ['quantity' => 0]);

        if (!$product) {
            return response()->json(['message' => 'Produit non trouvé'], 404);
        }

        return response()->json(['message' => 'Stock remis à zéro', 'product' => $product]);
    }
}
