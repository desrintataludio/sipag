<?php

use App\Models\Notification;
use App\Models\User;

test('pelanggan bisa melihat halaman notifikasi', function () {
    $pelanggan = User::factory()->create(['role' => User::ROLE_PELANGGAN]);

    Notification::create([
        'user_id' => $pelanggan->id,
        'title' => 'Pesanan Disetujui',
        'message' => 'Pesanan anda disetujui.',
    ]);

    $this->actingAs($pelanggan)->get('/notifikasi')
        ->assertOk()
        ->assertSee('Pesanan Disetujui');
});

test('user tidak bisa membaca notifikasi user lain', function () {
    $pelanggan = User::factory()->create(['role' => User::ROLE_PELANGGAN]);
    $other = User::factory()->create(['role' => User::ROLE_PELANGGAN]);

    $notification = Notification::create([
        'user_id' => $other->id,
        'title' => 'Judul',
        'message' => 'Pesan',
    ]);

    $this->actingAs($pelanggan)->patch('/notifikasi/'.$notification->id.'/baca')->assertForbidden();
});

test('menandai semua notifikasi sudah dibaca', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

    Notification::create(['user_id' => $admin->id, 'title' => 'A', 'message' => 'x']);
    Notification::create(['user_id' => $admin->id, 'title' => 'B', 'message' => 'y']);

    $this->actingAs($admin)->patch('/notifikasi/baca-semua')->assertSessionHas('success');

    expect($admin->notifications()->whereNull('read_at')->count())->toBe(0);
});

test('pengguna bisa memperbarui profil', function () {
    $pelanggan = User::factory()->create(['role' => User::ROLE_PELANGGAN]);

    $this->actingAs($pelanggan)->put('/profil', [
        'name' => 'Nama Baru',
        'phone' => '08111111',
        'address' => 'Alamat Baru',
    ])->assertSessionHas('success');

    expect($pelanggan->fresh()->name)->toBe('Nama Baru');
});
