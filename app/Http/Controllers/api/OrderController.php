<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class OrderController extends Controller
{
    /**
     * Display a paginated list of orders with search, filter, and sort.
     */
    public function index(Request $request): JsonResponse
    {
        $orders = Order::with(['user', 'items', 'items.book'])
            ->status($request->status ?? null)
            ->search($request->term ?? null)
            ->sort($request->sort_by ?? 'created_at', $request->direction ?? 'desc')
            ->paginate(15);

        return response()->json($orders);
    }

    /**
     * Display a single order with its items.
     */
    public function show(int $id): JsonResponse
    {
        $order = Order::with(['user', 'items', 'items.book'])->findOrFail($id);
        return response()->json($order);
    }

    /**
     * Update an order's status or other allowed fields.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $order = Order::findOrFail($id);

        // Validate input
        $validated = $request->validate([
            'status' => 'sometimes|in:await,completed,canceled',
        ]);

        $order->update($validated);

        return response()->json([
            'message' => 'Order updated successfully',
            'order' => $order->load('items', 'items.book', 'user')
        ]);
    }

    /**
     * Delete an order.
     */
    public function destroy(int $id): JsonResponse
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return response()->json(['message' => 'Order deleted successfully']);
    }
}
