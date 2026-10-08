<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'newOrders' => Order::where('status', Order::STATUS_MENUNGGU)->count(),
            'processingOrders' => Order::whereIn('status', [Order::STATUS_DISETUJUI, Order::STATUS_DIPROSES])->count(),
            'readyOrders' => Order::where('status', Order::STATUS_SIAP_DIANTAR)->count(),
            'doneOrders' => Order::where('status', Order::STATUS_SELESAI)->count(),
            'totalRevenue' => Order::where('status', Order::STATUS_SELESAI)->sum('total'),
            'pendingPayments' => Order::where('payment_method', Order::PAYMENT_TRANSFER)
                ->where('payment_status', Order::PAYMENT_UNPAID)
                ->where('status', '!=', Order::STATUS_DITOLAK)
                ->count(),
            'productCount' => Product::where('is_active', true)->count(),
            'customerCount' => User::where('role', User::ROLE_PELANGGAN)->count(),
            'newList' => Order::with('customer')->where('status', Order::STATUS_MENUNGGU)->latest()->limit(5)->get(),
        ]);
    }
}
