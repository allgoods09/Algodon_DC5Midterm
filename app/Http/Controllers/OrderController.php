<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['customer', 'product'])->latest()->paginate(10);
        return Inertia::render('Orders/Index', [
            'orders' => $orders
        ]);
    }

    public function create()
    {
        $customers = Customer::all();
        $products = Product::where('stock', '>', 0)->get();
        
        return Inertia::render('Orders/Create', [
            'customers' => $customers,
            'products' => $products
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        
        if ($product->stock < $validated['quantity']) {
            return back()->withErrors(['quantity' => 'Insufficient stock available.']);
        }

        $validated['total_price'] = $product->price * $validated['quantity'];

        $product->decrement('stock', $validated['quantity']);

        Order::create($validated);

        return redirect()->route('orders.index')
            ->with('success', 'Order created successfully.');
    }

    public function edit(Order $order)
    {
        $customers = Customer::all();
        $products = Product::all();
        
        return Inertia::render('Orders/Edit', [
            'order' => $order->load(['customer', 'product']),
            'customers' => $customers,
            'products' => $products
        ]);
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        
        // Restore old stock
        $oldProduct = Product::findOrFail($order->product_id);
        $oldProduct->increment('stock', $order->quantity);
        
        // Check new stock
        if ($product->stock < $validated['quantity']) {
            return back()->withErrors(['quantity' => 'Insufficient stock available.']);
        }

        $validated['total_price'] = $product->price * $validated['quantity'];
        
        // Decrease new stock
        $product->decrement('stock', $validated['quantity']);

        $order->update($validated);

        return redirect()->route('orders.index')
            ->with('success', 'Order updated successfully.');
    }

    public function destroy(Order $order)
    {
        // Restore stock
        $product = Product::findOrFail($order->product_id);
        $product->increment('stock', $order->quantity);
        
        $order->delete();

        return redirect()->route('orders.index')
            ->with('success', 'Order deleted successfully.');
    }
}