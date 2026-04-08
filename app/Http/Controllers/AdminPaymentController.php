<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class AdminPaymentController extends Controller
{
    public function index(Request $request)
    {
        if (!session('admin')) {
            return redirect('/admin/login');
        }

        $query = $request->input('search', '');
        
        // Get all payments with order relationship
        $allPayments = Payment::with('order')->get();
        
        $payments = [];
        
        // Filter by product name if search query provided
        if (!empty($query)) {
            foreach ($allPayments as $payment) {
                // Get product name from order
                $productName = $payment->order ? $payment->order->product_name : '';
                
                // Case-insensitive search in product_name
                if (stripos($productName, $query) !== false) {
                    $payments[] = $payment;
                }
            }
        } else {
            $payments = $allPayments->all();
        }
        
        // Convert to collection for easier manipulation
        $payments = collect($payments);
        
        // Format payment_proof path untuk setiap payment
        $payments->each(function ($payment) {
            if ($payment->payment_proof) {
                $path = $payment->payment_proof;
                // Bersihkan path duplik
                $path = str_replace('storage/', '', $path);
                if (strpos($path, 'payment_proofs') === false) {
                    $path = 'payment_proofs/' . $path;
                }
                $payment->payment_proof = $path;
            }
        });
        
        $paymentSuccess = $payments->where('status', 'Berhasil')->count();
        $paymentPending = $payments->where('status', 'Pending')->count();
        $paymentFailed = $payments->where('status', 'Batal')->count();

        return view('admin.pembayaran', compact('payments', 'paymentSuccess', 'paymentPending', 'paymentFailed', 'query'));
    }

    public function updateStatus(Request $request, $id)
    {
        if (!session('admin')) {
            return redirect('/admin/login');
        }

        $payment = Payment::findOrFail($id);
        $payment->status = $request->status;
        $payment->save();

        return redirect()->back()->with('success', 'Status pembayaran berhasil diupdate');
    }

    public function destroy($id)
    {
        if (!session('admin')) {
            return redirect('/admin/login');
        }

        $payment = Payment::findOrFail($id);
        $payment->delete();

        return redirect()->back()->with('success', 'Pembayaran berhasil dihapus');
    }
}
