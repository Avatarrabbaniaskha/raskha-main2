<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminCustomerController extends Controller
{
    public function index()
    {
        if (!session('admin')) {
            return redirect('/admin/login');
        }

        $customers = Customer::all();

        $orderStats = Order::selectRaw('customer_name, COUNT(*) as orders_count, SUM(amount) as spent_amount')
            ->groupBy('customer_name')
            ->pluck('spent_amount', 'customer_name');

        $orderCounts = Order::selectRaw('customer_name, COUNT(*) as orders_count')
            ->groupBy('customer_name')
            ->pluck('orders_count', 'customer_name');

        foreach ($customers as $customer) {
            $name = $customer->name;
            if ($orderCounts->has($name)) {
                $customer->orders_count = $orderCounts[$name];
            }
            if ($orderStats->has($name)) {
                $customer->spent_amount = $orderStats[$name];
            }
        }

        return view('admin.customer', compact('customers'));
    }
}
