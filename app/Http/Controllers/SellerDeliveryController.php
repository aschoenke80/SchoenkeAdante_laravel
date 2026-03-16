<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SellerDeliveryController extends Controller
{
    private function getSellerOrderIds()
    {
        $user = auth()->user();
        $sellerProductIds = Product::query()->where('user_id', $user->id)->pluck('id');
        return OrderItem::query()->whereIn('product_id', $sellerProductIds)->pluck('order_id')->unique();
    }

    public function index()
    {
        $orderIds = $this->getSellerOrderIds();

        $deliveries = Delivery::query()
            ->whereIn('order_id', $orderIds)
            ->with(['order.user', 'order.items.product'])
            ->latest()
            ->paginate(12);

        $pendingOrders = Order::query()
            ->whereIn('id', $orderIds)
            ->whereDoesntHave('delivery')
            ->whereIn('status', ['paid', 'pending'])
            ->with('user')
            ->latest()
            ->get();

        return view('seller.deliveries.index', [
            'deliveries' => $deliveries,
            'pendingOrders' => $pendingOrders,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'tracking_number' => ['nullable', 'string', 'max:100'],
            'carrier' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $orderIds = $this->getSellerOrderIds();
        if (!$orderIds->contains($validated['order_id'])) {
            return back()->with('error', 'You can only create deliveries for orders containing your products.');
        }

        Delivery::query()->create($validated);

        Order::query()->find($validated['order_id'])->update(['status' => 'shipped']);

        return back()->with('success', 'Delivery created.');
    }

    public function update(Request $request, Delivery $delivery): RedirectResponse
    {
        $orderIds = $this->getSellerOrderIds();
        if (!$orderIds->contains($delivery->order_id)) {
            return back()->with('error', 'You can only update deliveries for orders containing your products.');
        }

        $validated = $request->validate([
            'tracking_number' => ['nullable', 'string', 'max:100'],
            'carrier' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:pending,in_transit,out_for_delivery,delivered,failed'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        if ($validated['status'] === 'in_transit' && !$delivery->shipped_at) {
            $validated['shipped_at'] = now();
        }

        if ($validated['status'] === 'delivered' && !$delivery->delivered_at) {
            $validated['delivered_at'] = now();
            $delivery->order->update(['status' => 'completed']);
        }

        $delivery->update($validated);

        return back()->with('success', 'Delivery updated.');
    }

    public function destroy(Delivery $delivery): RedirectResponse
    {
        $orderIds = $this->getSellerOrderIds();
        if (!$orderIds->contains($delivery->order_id)) {
            return back()->with('error', 'You can only delete deliveries for orders containing your products.');
        }

        $delivery->delete();

        return back()->with('success', 'Delivery deleted.');
    }
}
