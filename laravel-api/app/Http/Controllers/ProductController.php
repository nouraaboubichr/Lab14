<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

/**
 * @OA\Info(title="Product API – Laravel", version="1.0")
 * @OA\Schema(schema="ProductInput", required={"name","price"},
 *   @OA\Property(property="name", type="string"),
 *   @OA\Property(property="price", type="number"))
 * @OA\Schema(schema="Product", allOf={@OA\Schema(ref="#/components/schemas/ProductInput")},
 *   @OA\Property(property="id", type="integer"))
 */
class ProductController extends Controller
{
    /**
     * @OA\Get(path="/api/products", summary="Liste des produits",
     *   @OA\Response(response=200, description="Succès",
     *     @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Product"))))
     */
    public function index()
    {
        return Product::all();
    }

    /**
     * @OA\Get(path="/api/products/{id}", summary="Détail d'un produit",
     *   @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *   @OA\Response(response=200, description="Succès"),
     *   @OA\Response(response=404, description="Introuvable"))
     */
    public function show(Product $product)
    {
        return $product;
    }

    /**
     * @OA\Post(path="/api/products", summary="Créer un produit",
     *   @OA\RequestBody(required=true, @OA\JsonContent(ref="#/components/schemas/ProductInput")),
     *   @OA\Response(response=201, description="Produit créé"),
     *   @OA\Response(response=422, description="Requête invalide"))
     */
    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:255', 'price' => 'required|numeric|min:0']);

        return response()->json(Product::create($data), 201);
    }
}
