<?php

use App\Models\Notification;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

test('katalog menampilkan produk aktif untuk guest', function () {
    Product::factory()->create(['name' => 'Galon 19L', 'is_active' => true]);
    Product::factory()->inactive()->create(['name' => 'Produk Nonaktif']);

    $this->get('/products')
        ->assertOk()
        ->assertSee('Galon 19L')
        ->assertDontSee('Produk Nonaktif');
});

test('pelanggan dapat memesan galon sampai checkout', function () {
    $pelanggan = User::factory()->create(['role' => User::ROLE_PELANGGAN, 'address' => 'Jl. Rumah 1']);
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $product = Product::factory()->create(['price' => 6000, 'stock' => 10]);

    $this->actingAs($pelanggan)
        ->post('/cart', ['product_id' => $product->id, 'qty' => 3])
        ->assertSessionHas('success');

    $this->actingAs($pelanggan)
        ->post('/checkout', [
            'delivery_address' => 'Jl. Pengiriman 2',
            'phone' => '08999',
            'payment_method' => 'cod',
        ])
        ->assertRedirectContains('/orders/');

    $order = Order::first();

    expect($order)->not->toBeNull()
        ->and($order->user_id)->toBe($pelanggan->id)
        ->and($order->total)->toBe(18000)
        ->and($order->status)->toBe(Order::STATUS_MENUNGGU)
        ->and($order->items->first()->qty)->toBe(3);

    // stok berkurang
    expect($product->fresh()->stock)->toBe(7);

    // admin mendapat notifikasi pesanan baru
    expect(Notification::where('user_id', $admin->id)->where('title', 'Pesanan Baru')->exists())->toBeTrue();
});

test('checkout transfer memberi notifikasi pembayaran ke admin', function () {
    $pelanggan = User::factory()->create(['role' => User::ROLE_PELANGGAN]);
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $product = Product::factory()->create(['price' => 8000, 'stock' => 10]);

    $this->actingAs($pelanggan)->post('/cart', ['product_id' => $product->id, 'qty' => 1]);
    $this->actingAs($pelanggan)->post('/checkout', [
        'delivery_address' => 'Jl. X',
        'phone' => '0899',
        'payment_method' => 'transfer',
    ]);

    expect(Notification::where('user_id', $admin->id)->where('title', 'Pembayaran Baru')->exists())->toBeTrue();
});

test('checkout dengan keranjang kosong ditolak', function () {
    $pelanggan = User::factory()->create(['role' => User::ROLE_PELANGGAN]);

    $this->actingAs($pelanggan)
        ->post('/checkout', [
            'delivery_address' => 'Jl. X',
            'phone' => '08999',
            'payment_method' => 'cod',
        ])
        ->assertRedirect(route('cart.show'));

    expect(Order::count())->toBe(0);
});

test('pelanggan tidak bisa melihat pesanan orang lain', function () {
    $pelanggan = User::factory()->create(['role' => User::ROLE_PELANGGAN]);
    $owner = User::factory()->create(['role' => User::ROLE_PELANGGAN]);
    $product = Product::factory()->create();

    $this->actingAs($owner)->post('/cart', ['product_id' => $product->id, 'qty' => 1]);
    $this->actingAs($owner)->post('/checkout', [
        'delivery_address' => 'Jl. X',
        'phone' => '0899',
        'payment_method' => 'cod',
    ]);

    $order = Order::first();

    $this->actingAs($pelanggan)->get('/orders/'.$order->id)->assertForbidden();
});
