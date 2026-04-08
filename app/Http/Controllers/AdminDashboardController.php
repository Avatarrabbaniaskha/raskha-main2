<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Payment;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        if (!session('admin')) {
            return redirect('/admin/login');
        }

        // Calculate from orders table
        $totalCustomers = Order::distinct('customer_name')->count('customer_name');
        $activeCustomers = Order::distinct('customer_name')->count('customer_name');
        $totalOrders = Order::count();
        $totalSales = Order::sum('amount');

        // Calculate total products sold from order_items
        $totalProductsSold = OrderItem::sum('quantity');

        $orderNew = Order::with('items')->orderBy('created_at', 'desc')->take(5)->get();
        $orderAll = Order::with('items')->orderBy('created_at', 'desc')->take(8)->get();

        // Calculate payment status from payments table
        $paymentToday = Payment::whereDate('created_at', now()->toDateString())->get();
        $paymentDone = $paymentToday->where('status', 'Berhasil')->count();
        $paymentPending = $paymentToday->where('status', 'Pending')->count();
        $paymentFailed = $paymentToday->where('status', 'Batal')->count();

        // Get sales data for last 7 days for chart
        $salesByDay = [];
        $maxSales = 0;
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $daySales = Order::whereDate('created_at', $date)->sum('amount');
            $salesByDay[] = [
                'date' => $date,
                'dayName' => now()->subDays($i)->format('D'),
                'amount' => $daySales,
                'orderCount' => Order::whereDate('created_at', $date)->count()
            ];
            if ($daySales > $maxSales) {
                $maxSales = $daySales;
            }
        }

        return view('admin.dashboard', compact(
            'totalCustomers',
            'activeCustomers',
            'totalOrders',
            'totalProductsSold',
            'totalSales',
            'orderNew',
            'orderAll',
            'paymentDone',
            'paymentPending',
            'paymentFailed',
            'salesByDay',
            'maxSales'
        ));
    }
}
