<?php

namespace App\Http\Controllers;

use App\Models\Shipping;
use Illuminate\Http\Request;

class AdminShippingController extends Controller
{
    public function index()
    {
        if (!session('admin')) {
            return redirect('/admin/login');
        }

        $skipCustomers = ['Abdul', 'Rashkaa', 'Pahlumi', 'Joseph', 'Jokaro', 'Kalyani'];
        $shippings = Shipping::whereNotIn('customer_name', $skipCustomers)->get();

        return view('admin.pengiriman', compact('shippings'));
    }

    public function updateStatus(Request $request, Shipping $shipping)
    {
        if (!session('admin')) {
            return redirect('/admin/login');
        }

        $request->validate([
            'status' => 'required|in:Sedang diproses,Paket telah diserahkan ke ekspedisi,Paket diterima di gudang asal,Dalam perjalanan,Paket tiba di DC Cakung,Sedang diantar,Paket diterima',
        ]);

        $shipping->status = $request->status;
        $shipping->save();

        return redirect()->back()->with('success', 'Status pengiriman berhasil diupdate');
    }

    public function destroy(Shipping $shipping)
    {
        if (!session('admin')) {
            return redirect('/admin/login');
        }

        $shipping->delete();
        return redirect()->route('admin.pengiriman');
    }
}
