<?php

use App\Models\User;

test('guest tidak bisa akses halaman keranjang', function () {
    $this->get('/cart')->assertRedirect(route('login'));
});

test('pelanggan tidak bisa akses area admin', function () {
    $pelanggan = User::factory()->create(['role' => User::ROLE_PELANGGAN]);

    $this->actingAs($pelanggan)->get('/admin')->assertForbidden();
    $this->actingAs($pelanggan)->get('/admin/products')->assertForbidden();
    $this->actingAs($pelanggan)->get('/kurir')->assertForbidden();
});

test('kurir tidak bisa akses area admin', function () {
    $kurir = User::factory()->create(['role' => User::ROLE_KURIR]);

    $this->actingAs($kurir)->get('/admin')->assertForbidden();
    $this->actingAs($kurir)->get('/orders')->assertForbidden();
});

test('admin tidak bisa pakai keranjang', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

    $this->actingAs($admin)->get('/cart')->assertForbidden();
});
