<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('items.product.category');

        // Non-admin users see only their own orders
        if ($request->user() && $request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }

        $orders = $query->latest()->get();

        return OrderResource::collection($orders);
    }

    public function store(StoreOrderRequest $request)
    {
        $data = $request->validated();

        $order = DB::transaction(function () use ($data, $request) {
            // Calculate total from items
            $total = 0;
            $itemsData = [];

            foreach ($data['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                $price = (float) ($item['price'] ?? $product->price);
                $subtotal = $price * $item['quantity'];
                $total += $subtotal;

                $itemsData[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $price,
                ];
            }

            $order = Order::create([
                'user_id' => $request->user()?->id,
                'total_amount' => $total,
                'status' => 'pending',
                'delivery_address' => $data['delivery_address'],
                'client_name' => $data['client_name'],
                'client_phone' => $data['client_phone'],
                'notes' => $data['notes'] ?? null,
            ]);

            $order->items()->createMany($itemsData);

            return $order;
        });

        $order->load('items.product.category');

        return new OrderResource($order);
    }

    public function show(Order $order)
    {
        // Non-admin users can only see their own orders
        if (request()->user() && request()->user()->role !== 'admin') {
            if ($order->user_id !== request()->user()->id) {
                return response()->json(['message' => 'Non autorisé.'], 403);
            }
        }

        $order->load('items.product.category');

        return new OrderResource($order);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order)
    {
        $order->update(['status' => $request->status]);

        return new OrderResource($order->load('items.product.category'));
    }
}
