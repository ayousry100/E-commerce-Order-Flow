<?php

namespace App\Http\Controllers;

use App\Contracts\RefundServiceInterface;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class AdminOrderController extends Controller
{
    protected $refundService;

    public function __construct(RefundServiceInterface $refundService)
    {
        $this->refundService = $refundService;
    }

    #[OA\Post(
        path: '/admin/orders/{id}/refund',
        summary: 'Refund an order',
        tags: ['Admin']
    )]
    #[OA\Parameter(
        name: 'id',
        in: 'path',
        required: true,
        description: 'Order ID',
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Response(
        response: 200,
        description: 'Order refunded successfully'
    )]
    #[OA\Response(
        response: 400,
        description: 'Bad request'
    )]
    public function refund(int $id): JsonResponse
    {
        try {
            $order = $this->refundService->refund($id);

            return response()->json([
                'status' => 'success',
                'message' => 'Order refunded successfully',
                'data' => $order
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
