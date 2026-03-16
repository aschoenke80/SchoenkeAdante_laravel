<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminDeliveryController extends Controller
{
    public function index()
    {
        $deliveries = Delivery::query()
            ->with(['order.user'])
            ->latest()
            ->paginate(12);

        $pendingOrders = Order::query()
            ->whereDoesntHave('delivery')
            ->whereIn('status', ['paid', 'pending'])
            ->with('user')
            ->latest()
            ->get();

        return view('admin.deliveries.index', [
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

        Delivery::query()->create($validated);

        Order::query()->find($validated['order_id'])->update(['status' => 'shipped']);

        return back()->with('success', 'Delivery created.');
    }

    public function update(Request $request, Delivery $delivery): RedirectResponse
    {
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
        $delivery->delete();

        return back()->with('success', 'Delivery deleted.');
    }
}
