<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\CategoryService;
use Illuminate\Validation\Rule;


class CategoryController extends Controller
{
    protected $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    public function index(Request $request)
    {
        $perPage = $request->query('perPage', 10);
        $search = $request->query('q');

        if ($search) {
            $categories = $this->categoryService->searchPaginatedWithProducts($search, $perPage);
        } else {
            $categories = $this->categoryService->getPaginatedWithProducts($perPage);
        }

        return response()->json($categories);
    }




    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        $category = $this->categoryService->create($data);
        return response()->json($category, 201);
    }

    public function show($id)
    {
        $category = $this->categoryService->findById($id, ['products']);
    
        if (!$category) {
            return response()->json(['message' => 'Catégorie non trouvée'], 404);
        }
    
        return response()->json($category);
    }
    

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => [
            'sometimes',
            'required',
            'string',
            'max:255',
            Rule::unique('categories')->ignore($id),
        ],
        ]);

        $category = $this->categoryService->update($id, $data);
        return response()->json($category);
    }

    public function destroy($id)
    {
        $this->categoryService->delete($id);
        return response()->json(['message' => 'Catégorie supprimée avec succès.']);
    }
    public function searchPaginatedWithProducts(string $term, int $perPage = 10)
    {
        return Category::with('products')
            ->where('name', 'LIKE', "%{$term}%")
            ->paginate($perPage);
    }
}
