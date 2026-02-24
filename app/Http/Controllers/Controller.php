<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;


#[OA\Info(
    title: "E-commerce Order Flow API",
    version: "1.0.0",
    description: "API documentation for the E-commerce Order Flow module"
)]
#[OA\Server(
    url: "/api",
    description: "Main API Server"
)]
abstract class Controller
{
    //
}
