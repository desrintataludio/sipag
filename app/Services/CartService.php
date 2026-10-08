<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class CartService
{
    /**
     * Get cart items as a collection of {product, qty}.
     *
     * @return Collection<int, array{product: Product, qty: int}>
     */
    public function items(): Collection
    {
        $cart = session('cart', []);

        return collect($cart)
            ->map(function (int $qty, int $productId) {
                $product = Product::find($productId);

                return $product ? ['product' => $product, 'qty' => $qty] : null;
            })
            ->filter()
            ->values();
    }

    public function add(Product $product, int $qty): void
    {
        $cart = session('cart', []);
        $cart[$product->id] = min(($cart[$product->id] ?? 0) + $qty, $product->stock);

        session(['cart' => $cart]);
    }

    public function update(Product $product, int $qty): void
    {
        $cart = session('cart', []);

        if ($qty <= 0) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = min($qty, $product->stock);
        }

        session(['cart' => $cart]);
    }

    public function remove(Product $product): void
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);

        session(['cart' => $cart]);
    }

    public function clear(): void
    {
        session()->forget('cart');
    }

    public function count(): int
    {
        return $this->items()->sum(fn (array $item) => $item['qty']);
    }

    public function total(): int
    {
        return $this->items()->sum(fn (array $item) => $item['product']->price * $item['qty']);
    }
}
