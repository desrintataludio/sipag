<?php

use App\Models\User;

test('pelanggan dapat mendaftar dan langsung login', function () {
    $this->post('/register', [
        'name' => 'Budi',
        'email' => 'budi@example.com',
        'phone' => '08123456789',
        'address' => 'Jl. Kenanga No. 5',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect(route('products.index'));

    $this->assertAuthenticated();

    expect(User::where('email', 'budi@example.com')->first()->role)->toBe(User::ROLE_PELANGGAN);
});

test('login berhasil dan diarahkan sesuai role', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

    $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
        ->assertRedirect('/admin');

    $kurir = User::factory()->create(['role' => User::ROLE_KURIR]);

    $this->post('/logout');
    $this->post('/login', ['email' => $kurir->email, 'password' => 'password'])
        ->assertRedirect('/kurir');

    $pelanggan = User::factory()->create(['role' => User::ROLE_PELANGGAN]);

    $this->post('/logout');
    $this->post('/login', ['email' => $pelanggan->email, 'password' => 'password'])
        ->assertRedirect('/products');
});

test('login dengan password salah ditolak', function () {
    $user = User::factory()->create();

    $this->post('/login', ['email' => $user->email, 'password' => 'salah'])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});
