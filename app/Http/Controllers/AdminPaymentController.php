<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class AdminPaymentController extends Controller
{
    public function index()
    {
        if (!session('admin')) {
            return redirect('/admin/login');
        }

        $payments = Payment::all();
        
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

        return view('admin.pembayaran', compact('payments', 'paymentSuccess', 'paymentPending', 'paymentFailed'));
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
