<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Refund;
use App\Models\Seller;
use Illuminate\Http\Request;

class PetugasDashboardController extends Controller
{
    private function ensurePetugasLoggedIn()
    {
        if (!session('petugas_login')) {
            return redirect('/petugas/login');
        }
    }

    public function index()
    {
        if ($redirect = $this->ensurePetugasLoggedIn()) {
            return $redirect;
        }

        $totalCustomers = Customer::count();
        $activeCustomers = Customer::where('orders_count', '>', 0)->count();
        $totalOrders = Order::count();
        $totalSales = Order::sum('amount');

        $orders = Order::all();
        $totalProductsSold = $orders->sum(function ($order) {
            if (empty($order->product_name)) {
                return 0;
            }
            return count(array_filter(array_map('trim', explode(',', $order->product_name))));
        });

        $orderNew = Order::orderBy('created_at', 'desc')->take(5)->get();
        $orderAll = Order::orderBy('created_at', 'desc')->take(8)->get();

        $paymentToday = Order::whereDate('created_at', now()->toDateString())->get();
        $paymentDone = $paymentToday->where('status', 'Berhasil')->count();
        $paymentPending = $paymentToday->where('status', 'Dikirim')->count();
        $paymentFailed = $paymentToday->where('status', 'Batal')->count();
        
        // Get products for verification tab (hanya 12 produk pertama)
        $products = Product::orderBy('created_at', 'desc')->take(12)->get();

        
        // Get sellers for penjual verification tab
        $sellers = Seller::orderBy('registered_at', 'desc')->get();
        
        // Get complaints for komplain tab
        $complaints = Complaint::orderBy('reported_at', 'desc')->get();
        
        // Get refunds for refund tab
        $refunds = Refund::orderBy('requested_at', 'desc')->get();
        
        // Get customers for complain tab
        $customers = Customer::take(8)->get();

        return view('petugas.dashboard', compact(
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
            'products',
            'customers',
            'sellers',
            'complaints',
            'refunds'
        ));
    }

    public function verifyProduct(Product $product)
    {
        if ($redirect = $this->ensurePetugasLoggedIn()) {
            return $redirect;
        }

        $product->verified = true;
        $product->save();

        return redirect()->back()->with('success', 'Produk berhasil diverifikasi.');
    }

    public function showVerificationProducts()
    {
        if ($redirect = $this->ensurePetugasLoggedIn()) {
            return $redirect;
        }

        // Hanya tampilkan 12 produk pertama untuk menghilangkan baris 13-20
        $products = Product::orderBy('created_at', 'desc')->take(12)->get();
        return view('petugas.verifikasi-produk', compact('products'));
    }

    public function showVerificationPenjual()
    {
        if ($redirect = $this->ensurePetugasLoggedIn()) {
            return $redirect;
        }

        $sellers = Seller::orderBy('registered_at', 'desc')->get();
        return view('petugas.verifikasi-penjual', compact('sellers'));
    }

    public function verifySeller(Seller $seller)
    {
        if ($redirect = $this->ensurePetugasLoggedIn()) {
            return $redirect;
        }

        $seller->verified = true;
        $seller->save();

        return redirect()->back()->with('success', 'Penjual berhasil diverifikasi.');
    }

    public function showComplaints()
    {
        if ($redirect = $this->ensurePetugasLoggedIn()) {
            return $redirect;
        }

        $complaints = Complaint::orderBy('reported_at', 'desc')->get();
        return view('petugas.komplain-user', compact('complaints'));
    }

    public function respondComplaint(Request $request, Complaint $complaint)
    {
        if ($redirect = $this->ensurePetugasLoggedIn()) {
            return $redirect;
        }

        $request->validate([
            'response' => 'required|string|max:1000',
        ]);

        $complaint->response = $request->response;
        $complaint->status = 'Direspon';
        $complaint->save();

        return redirect()->back()->with('success', 'Komplain berhasil direspons.');
    }

    public function showRefunds()
    {
        if ($redirect = $this->ensurePetugasLoggedIn()) {
            return $redirect;
        }

        $refunds = Refund::orderBy('requested_at', 'desc')->get();
        return view('petugas.refund', compact('refunds'));
    }

    public function processRefund(Request $request, Refund $refund)
    {
        if ($redirect = $this->ensurePetugasLoggedIn()) {
            return $redirect;
        }

        $request->validate([
            'status' => 'required|in:Dikonfirmasi,Ditolak',
        ]);

        $refund->status = $request->status;
        $refund->save();

        return redirect()->back()->with('success', 'Status refund berhasil diperbarui.');
    }
}
