<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Support\Notifier;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Seed dummy orders in various statuses + notifications,
     * so every page and flow is visible.
     */
    public function run(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();
        $kurir = User::where('role', User::ROLE_KURIR)->first();
        $products = Product::where('is_active', true)->get();

        if (! $admin || ! $kurir || $products->isEmpty()) {
            return;
        }

        $customers = User::factory(3)->create(['role' => User::ROLE_PELANGGAN]);

        $addresses = [
            'Jl. Melati No. 12, RT 03/RW 05, Jakarta Selatan',
            'Jl. Anggrek No. 8, Kelurahan Menteng, Jakarta Pusat',
            'Jl. Dahlia No. 21, Cilandak, Jakarta Selatan',
        ];

        $scenarios = [
            // [status, payment_method, payment_status, courier, notes]
            [Order::STATUS_MENUNGGU, Order::PAYMENT_COD, Order::PAYMENT_UNPAID, null, ''],
            [Order::STATUS_MENUNGGU, Order::PAYMENT_TRANSFER, Order::PAYMENT_UNPAID, null, 'Tolong transfer dulu ya'],
            [Order::STATUS_DISETUJUI, Order::PAYMENT_COD, Order::PAYMENT_UNPAID, null, ''],
            [Order::STATUS_DIPROSES, Order::PAYMENT_TRANSFER, Order::PAYMENT_UNPAID, null, ''],
            [Order::STATUS_SIAP_DIANTAR, Order::PAYMENT_COD, Order::PAYMENT_UNPAID, $kurir, 'Titip di pos satpam jika tidak ada orang'],
            [Order::STATUS_DALAM_PERJALANAN, Order::PAYMENT_COD, Order::PAYMENT_UNPAID, $kurir, ''],
            [Order::STATUS_SELESAI, Order::PAYMENT_COD, Order::PAYMENT_PAID, $kurir, ''],
            [Order::STATUS_SELESAI, Order::PAYMENT_TRANSFER, Order::PAYMENT_PAID, $kurir, ''],
        ];

        foreach ($scenarios as $i => [$status, $method, $payStatus, $courier, $notes]) {
            $customer = $customers[$i % $customers->count()];
            $product = $products[$i % $products->count()];
            $qty = ($i % 3) + 1;

            $order = Order::create([
                'code' => 'ORD-'.now()->subDays(count($scenarios) - $i)->format('ymd').'-'.strtoupper(substr(md5((string) $i), 0, 6)),
                'user_id' => $customer->id,
                'courier_id' => $courier?->id,
                'accepted_at' => $courier ? now()->subHours(2) : null,
                'status' => $status,
                'payment_method' => $method,
                'payment_status' => $payStatus,
                'total' => $product->price * $qty,
                'delivery_address' => $addresses[$i % count($addresses)],
                'phone' => '0812'.random_int(1000000, 9999999),
                'notes' => $notes !== '' ? $notes : null,
                'created_at' => now()->subDays(count($scenarios) - $i)->subHours(3),
            ]);

            $order->items()->create([
                'product_id' => $product->id,
                'product_name' => $product->name,
                'price' => $product->price,
                'qty' => $qty,
            ]);

            $product->decrement('stock', $qty);

            // Notifikasi dummy sesuai status
            $adminUrl = route('admin.orders.show', $order);
            $customerUrl = route('orders.show', $order);

            if ($status !== Order::STATUS_SELESAI) {
                Notifier::toAdmins('Pesanan Baru', 'Pesanan '.$order->code.' dari '.$customer->name.' menunggu persetujuan.', $adminUrl);
            }

            if ($method === Order::PAYMENT_TRANSFER && $payStatus === Order::PAYMENT_UNPAID) {
                Notifier::toAdmins('Pembayaran Baru', 'Pembayaran transfer pesanan '.$order->code.' menunggu verifikasi.', $adminUrl);
            }

            $customerNotices = [
                Order::STATUS_DISETUJUI => ['Pesanan Disetujui', 'Pesanan '.$order->code.' telah disetujui dan akan segera diproses.'],
                Order::STATUS_DIPROSES => ['Pesanan Diproses', 'Pesanan '.$order->code.' sedang diproses.'],
                Order::STATUS_SIAP_DIANTAR => ['Pesanan Siap Diantar', 'Pesanan '.$order->code.' siap diantar.'],
                Order::STATUS_DALAM_PERJALANAN => ['Pesanan Dalam Perjalanan', 'Pesanan '.$order->code.' sedang dalam perjalanan ke alamat Anda.'],
                Order::STATUS_SELESAI => ['Pesanan Selesai', 'Pesanan '.$order->code.' telah diterima. Terima kasih!'],
            ];

            foreach ($customerNotices as $statusKey => [$title, $message]) {
                if (array_search($statusKey, Order::flow(), true) <= array_search($status, Order::flow(), true)) {
                    Notifier::toUser($customer, $title, $message, $customerUrl);
                }
            }

            if ($courier) {
                Notifier::toUser($courier, 'Tugas Pengantaran Baru', 'Tugas antar '.$order->code.' untuk '.$customer->name.' ('.$qty.' galon).', route('kurir.tasks.show', $order));
            }
        }
    }
}
