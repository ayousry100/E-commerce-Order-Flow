<?php

namespace App\Http\Controllers;

use App\Contracts\OrderServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class CheckoutController extends Controller
{
    protected $orderService;

    public function __construct(OrderServiceInterface $orderService)
    {
        $this->orderService = $orderService;
    }

    private function getSessionId(Request $request): string
    {
        return $request->header('X-Session-ID') ?: $request->session()->getId();
    }

    #[OA\Post(
        path: '/checkout',
        summary: 'Process checkout',
        tags: ['Checkout']
    )]
    #[OA\Response(
        response: 201,
        description: 'Order placed successfully'
    )]
    #[OA\Response(
        response: 400,
        description: 'Bad request'
    )]
    public function store(Request $request): JsonResponse
    {
        try {
            $sessionId = $this->getSessionId($request);
            $order = $this->orderService->checkout($sessionId);

            return response()->json([
                'status' => 'success',
                'message' => 'Order placed successfully',
                'data' => $order
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
