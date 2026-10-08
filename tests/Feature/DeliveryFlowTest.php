<?php

use App\Models\Notification;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

function makeOrder(array $overrides = []): Order
{
    $product = Product::factory()->create(['price' => 7000, 'stock' => 20]);
    $customer = User::factory()->create(['role' => User::ROLE_PELANGGAN]);

    $order = Order::create(array_merge([
        'code' => 'ORD-TEST-'.uniqid(),
        'user_id' => $customer->id,
        'status' => Order::STATUS_MENUNGGU,
        'payment_method' => Order::PAYMENT_COD,
        'payment_status' => Order::PAYMENT_UNPAID,
        'total' => 14000,
        'delivery_address' => 'Jl. Tes 1',
        'phone' => '08123',
    ], $overrides));

    $order->items()->create([
        'product_id' => $product->id,
        'product_name' => $product->name,
        'price' => 7000,
        'qty' => 2,
    ]);

    return $order;
}

test('alur lengkap: setujui -> proses -> siap diantar -> assign -> terima -> perjalanan -> selesai', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $kurir = User::factory()->create(['role' => User::ROLE_KURIR]);
    $order = makeOrder();

    $this->actingAs($admin)->patch('/admin/orders/'.$order->id.'/approve')->assertSessionHas('success');
    expect($order->fresh()->status)->toBe(Order::STATUS_DISETUJUI);

    $this->actingAs($admin)->patch('/admin/orders/'.$order->id.'/process')->assertSessionHas('success');
    expect($order->fresh()->status)->toBe(Order::STATUS_DIPROSES);

    $this->actingAs($admin)->patch('/admin/orders/'.$order->id.'/ready')->assertSessionHas('success');
    expect($order->fresh()->status)->toBe(Order::STATUS_SIAP_DIANTAR);

    $this->actingAs($admin)->patch('/admin/orders/'.$order->id.'/assign', ['courier_id' => $kurir->id])->assertSessionHas('success');
    expect($order->fresh()->courier_id)->toBe($kurir->id);

    // kurir mendapat notifikasi tugas baru
    expect(Notification::where('user_id', $kurir->id)->where('title', 'Tugas Pengantaran Baru')->exists())->toBeTrue();

    $this->actingAs($kurir)->patch('/kurir/tugas/'.$order->id.'/terima')->assertSessionHas('success');
    expect($order->fresh()->accepted_at)->not->toBeNull();

    $this->actingAs($kurir)->patch('/kurir/tugas/'.$order->id.'/berangkat')->assertSessionHas('success');
    expect($order->fresh()->status)->toBe(Order::STATUS_DALAM_PERJALANAN);

    // pelanggan dapat melihat status dalam perjalanan
    $this->actingAs($order->customer)->get('/orders/'.$order->id)
        ->assertOk()
        ->assertSee('Dalam Perjalanan');

    $this->actingAs($kurir)->patch('/kurir/tugas/'.$order->id.'/selesai')->assertSessionHas('success');

    $order->refresh();
    expect($order->status)->toBe(Order::STATUS_SELESAI)
        ->and($order->payment_status)->toBe(Order::PAYMENT_PAID);

    // pelanggan mendapat notifikasi selesai
    expect(Notification::where('user_id', $order->user_id)->where('title', 'Pesanan Selesai')->exists())->toBeTrue();
});

test('kurir tidak bisa berangkat sebelum menerima tugas', function () {
    $kurir = User::factory()->create(['role' => User::ROLE_KURIR]);
    $order = makeOrder(['status' => Order::STATUS_SIAP_DIANTAR, 'courier_id' => $kurir->id]);

    $this->actingAs($kurir)->patch('/kurir/tugas/'.$order->id.'/berangkat')->assertSessionHas('error');
    expect($order->fresh()->status)->toBe(Order::STATUS_SIAP_DIANTAR);
});

test('admin menolak pesanan mengembalikan stok dan memberi notifikasi', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $order = makeOrder();
    $stockBefore = $order->items->first()->product->stock;

    $this->actingAs($admin)->patch('/admin/orders/'.$order->id.'/reject')->assertSessionHas('success');

    expect($order->fresh()->status)->toBe(Order::STATUS_DITOLAK)
        ->and($order->items->first()->product->fresh()->stock)->toBe($stockBefore + 2);

    expect(Notification::where('user_id', $order->user_id)->where('title', 'Pesanan Ditolak')->exists())->toBeTrue();
});

test('admin tidak bisa lompat status', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $order = makeOrder(); // masih menunggu

    $this->actingAs($admin)->patch('/admin/orders/'.$order->id.'/process')->assertSessionHas('error');
    expect($order->fresh()->status)->toBe(Order::STATUS_MENUNGGU);
});

test('kurir lain tidak bisa mengubah pesanan yang bukan tugasan', function () {
    $kurir = User::factory()->create(['role' => User::ROLE_KURIR]);
    $otherKurir = User::factory()->create(['role' => User::ROLE_KURIR]);
    $order = makeOrder(['status' => Order::STATUS_SIAP_DIANTAR, 'courier_id' => $kurir->id, 'accepted_at' => now()]);

    $this->actingAs($otherKurir)->patch('/kurir/tugas/'.$order->id.'/berangkat')->assertForbidden();
});

test('admin memverifikasi transfer menjadi lunas dan pelanggan diberi tahu', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $order = makeOrder(['payment_method' => Order::PAYMENT_TRANSFER, 'status' => Order::STATUS_DISETUJUI]);

    $this->actingAs($admin)->patch('/admin/pembayaran/'.$order->id.'/verifikasi')
        ->assertSessionHas('success');

    expect($order->fresh()->payment_status)->toBe(Order::PAYMENT_PAID);
    expect(Notification::where('user_id', $order->user_id)->where('title', 'Pembayaran Diverifikasi')->exists())->toBeTrue();
});

test('halaman pembayaran admin hanya menampilkan transfer belum lunas', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $transfer = makeOrder(['payment_method' => Order::PAYMENT_TRANSFER]);
    makeOrder(['payment_method' => Order::PAYMENT_COD]);

    $this->actingAs($admin)->get('/admin/pembayaran')
        ->assertOk()
        ->assertSee($transfer->code)
        ->assertDontSee(Order::where('payment_method', Order::PAYMENT_COD)->first()->code);
});

test('admin bisa mengelola produk', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

    $this->actingAs($admin)->post('/admin/products', [
        'name' => 'Galon 20L',
        'description' => 'Baru',
        'price' => 15000,
        'stock' => 10,
        'is_active' => '1',
    ])->assertRedirect(route('admin.products.index'));

    $product = Product::where('name', 'Galon 20L')->first();
    expect($product)->not->toBeNull()
        ->and($product->price)->toBe(15000);
});

test('halaman pengiriman menampilkan pesanan siap diantar', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $kurir = User::factory()->create(['role' => User::ROLE_KURIR]);
    $order = makeOrder(['status' => Order::STATUS_SIAP_DIANTAR]);

    $this->actingAs($admin)->get('/admin/pengiriman')
        ->assertOk()
        ->assertSee($order->code)
        ->assertSee($kurir->name);
});
