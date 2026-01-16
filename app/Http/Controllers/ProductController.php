<?php

namespace App\Http\Controllers;

use OpenApi\Annotations as OA;
use App\Interfaces\ProductRepositoryInterface;
use App\Http\Requests\StoreProductRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

/**
 * @OA\Info(
 * version="1.0.0",
 * title="API Backend Prueba",
 * description="Documentación de la API de Productos",
 * @OA\Contact(
 * email="admin@prueba.com"
 * )
 * )
 *
 * @OA\Server(
 * url="http://localhost:8000",
 * description="Servidor Docker Local"
 * )
 */
class ProductController extends Controller
{
    private ProductRepositoryInterface $productRepository;

    public function __construct(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    /**
     * @OA\Get(
     * path="/api/products",
     * tags={"Productos"},
     * summary="Listar productos",
     * description="Obtiene todos los productos registrados",
     * @OA\Response(
     * response=200,
     * description="Operación exitosa"
     * )
     * )
     */
    public function index(): JsonResponse
    {
        return response()->json($this->productRepository->getAll());
    }

    /**
     * @OA\Post(
     * path="/api/products",
     * tags={"Productos"},
     * summary="Crear producto",
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"name","description","price","currency_id","tax_cost","manufacturing_cost"},
     * @OA\Property(property="name", type="string", example="Laptop Gamer"),
     * @OA\Property(property="description", type="string", example="Alta gama"),
     * @OA\Property(property="price", type="number", format="float", example=1500.00),
     * @OA\Property(property="currency_id", type="integer", example=1),
     * @OA\Property(property="tax_cost", type="number", format="float", example=100.00),
     * @OA\Property(property="manufacturing_cost", type="number", format="float", example=800.00)
     * )
     * ),
     * @OA\Response(response=201, description="Producto creado"),
     * @OA\Response(response=422, description="Error de validación")
     * )
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = $this->productRepository->create($request->validated());
        return response()->json($product, 201);
    }

    /**
     * @OA\Get(
     * path="/api/products/{id}",
     * tags={"Productos"},
     * summary="Obtener un producto",
     * @OA\Parameter(
     * name="id",
     * in="path",
     * required=true,
     * @OA\Schema(type="integer")
     * ),
     * @OA\Response(response=200, description="Detalles del producto"),
     * @OA\Response(response=404, description="Producto no encontrado")
     * )
     */
    public function show($id): JsonResponse
    {
        return response()->json($this->productRepository->getById($id));
    }

    /**
     * @OA\Put(
     * path="/api/products/{id}",
     * tags={"Productos"},
     * summary="Actualizar producto",
     * @OA\Parameter(
     * name="id",
     * in="path",
     * required=true,
     * @OA\Schema(type="integer")
     * ),
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * @OA\Property(property="name", type="string", example="Nuevo Nombre"),
     * @OA\Property(property="price", type="number", example=200.00)
     * )
     * ),
     * @OA\Response(response=200, description="Producto actualizado")
     * )
     */
    public function update(Request $request, $id): JsonResponse
    {
        $data = $request->validate([
            'name' => 'string|max:255',
            'description' => 'string',
            'price' => 'numeric',
            'currency_id' => 'exists:currencies,id',
            'tax_cost' => 'numeric',
            'manufacturing_cost' => 'numeric'
        ]);

        return response()->json($this->productRepository->update($id, $data));
    }

    /**
     * @OA\Delete(
     * path="/api/products/{id}",
     * tags={"Productos"},
     * summary="Eliminar producto",
     * @OA\Parameter(
     * name="id",
     * in="path",
     * required=true,
     * @OA\Schema(type="integer")
     * ),
     * @OA\Response(response=204, description="Producto eliminado")
     * )
     */
    public function destroy($id): JsonResponse
    {
        $this->productRepository->delete($id);
        return response()->json(null, 204);
    }

    /**
     * @OA\Get(
     * path="/api/products/{id}/prices",
     * tags={"Precios"},
     * summary="Ver precios en otras divisas",
     * @OA\Parameter(
     * name="id",
     * in="path",
     * required=true,
     * @OA\Schema(type="integer")
     * ),
     * @OA\Response(response=200, description="Lista de precios asociados")
     * )
     */
    public function getPrices($id): JsonResponse
    {
        return response()->json($this->productRepository->getPrices($id));
    }

    /**
     * @OA\Post(
     * path="/api/products/{id}/prices",
     * tags={"Precios"},
     * summary="Agregar precio en otra divisa",
     * @OA\Parameter(
     * name="id",
     * in="path",
     * required=true,
     * @OA\Schema(type="integer")
     * ),
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"currency_id", "price"},
     * @OA\Property(property="currency_id", type="integer", example=2),
     * @OA\Property(property="price", type="number", example=1400.50)
     * )
     * ),
     * @OA\Response(response=201, description="Precio registrado")
     * )
     */
    public function storePrice(Request $request, $id): JsonResponse
    {
        $validated = $request->validate([
            'currency_id' => 'required|exists:currencies,id',
            'price' => 'required|numeric|min:0'
        ]);

        return response()->json(
            $this->productRepository->addPrice($id, $validated),
            201
        );
    }
}