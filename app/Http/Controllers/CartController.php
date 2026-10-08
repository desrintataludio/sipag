<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'qty' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $product = Product::where('is_active', true)->findOrFail($validated['product_id']);

        if ($product->stock < 1) {
            return back()->with('error', 'Stok '.$product->name.' habis.');
        }

        $this->cart->add($product, (int) $validated['qty']);

        return back()->with('success', $product->name.' ditambahkan ke keranjang.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'qty' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $this->cart->update($product, (int) $validated['qty']);

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->cart->remove($product);

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function show(): View
    {
        return view('cart.show', [
            'items' => $this->cart->items(),
            'total' => $this->cart->total(),
        ]);
    }
}
