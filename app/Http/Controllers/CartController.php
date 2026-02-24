<?php

namespace App\Http\Controllers;

use App\Contracts\CartServiceInterface;
use App\Http\Requests\AddToCartRequest;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartServiceInterface $cartService)
    {
        $this->cartService = $cartService;
    }

    private function getSessionId(Request $request): string
    {
        return $request->header('X-Session-ID') ?: $request->session()->getId();
    }

    #[OA\Get(
        path: '/cart',
        summary: 'View cart contents',
        tags: ['Cart']
    )]
    #[OA\Response(
        response: 200,
        description: 'Successful operation'
    )]
    public function index(Request $request): JsonResponse
    {
        $sessionId = $this->getSessionId($request);
        $items = $this->cartService->getItems($sessionId);
        $total = $this->cartService->getTotal($sessionId);

        return response()->json([
            'status' => 'success',
            'data' => [
                'items' => $items,
                'total' => $total
            ]
        ]);
    }

    #[OA\Post(
        path: '/cart/items',
        summary: 'Add product to cart',
        tags: ['Cart']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'product_id', type: 'integer', example: 1),
                new OA\Property(property: 'quantity', type: 'integer', example: 1)
            ]
        )
    )]
    #[OA\Response(
        response: 200,
        description: 'Product added to cart'
    )]
    #[OA\Response(
        response: 400,
        description: 'Bad request'
    )]
    public function store(AddToCartRequest $request): JsonResponse
    {
        try {
            $sessionId = $this->getSessionId($request);
            $product = Product::findOrFail($request->product_id);
            $this->cartService->addItem($sessionId, $product, $request->quantity);

            return response()->json([
                'status' => 'success',
                'message' => 'Product added to cart'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'description' => 'Failed to add item to cart',
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
