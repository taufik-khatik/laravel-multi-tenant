<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Http\JsonResponse;

class OrderController extends Controller
{
    public function index(): JsonResponse
    {
        $orders = Order::with('user')->latest()->get();

        return response()->json($orders);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'user_id'      => 'required|exists:users,id',
            'product_name' => 'required|string',
            'total'        => 'required|numeric|min:0',
        ]);

        $order = Order::create($data); // tenant_id auto-set

        return response()->json($order, 201);
    }
}
