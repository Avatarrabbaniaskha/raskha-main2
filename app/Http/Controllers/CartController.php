<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        if (!session('user')) {
            return redirect('/login');
        }
        
        session()->forget('checkout_item');
        $cartItems = session('cart', []);
        $subtotal = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cartItems));
        $total = $subtotal;
        
        return view('dashboard.cart', compact('cartItems', 'subtotal', 'total'));
    }

    public function add(Request $request)
    {
        // Check authentication
        if (!session('user')) {
            return redirect('/login')->with('error', 'Silahkan login terlebih dahulu');
        }

        $product = [
            'id' => $request->product_id,
            'name' => $request->product_name,
            'price' => $request->product_price,
            'image' => $request->product_image,
            'quantity' => $request->quantity ?? 1
        ];

        if ($request->action === 'buy') {
            session(['checkout_item' => $product]);
            return redirect()->route('checkout')->with('success', 'Produk dipilih untuk checkout langsung');
        }

        $cart = session('cart', []);
        
        // Cek apakah produk sudah ada di cart
        $found = false;
        foreach ($cart as &$item) {
            if ($item['id'] == $product['id']) {
                $item['quantity'] += $product['quantity'];
                $found = true;
                break;
            }
        }
        
        // Jika tidak ada, tambahkan produk baru
        if (!$found) {
            $cart[] = $product;
        }
        
        session(['cart' => $cart]);
        session()->forget('checkout_item');
        
        return redirect('/cart')->with('success', 'Produk ditambahkan ke keranjang');
    }

    public function update(Request $request, $itemId)
    {
        $cart = session('cart', []);
        $quantity = $request->quantity ?? 1;
        
        foreach ($cart as &$item) {
            if ($item['id'] == $itemId) {
                if ($quantity <= 0) {
                    // Remove item jika quantity 0 atau negatif
                    break;
                }
                $item['quantity'] = max(1, $quantity);
                break;
            }
        }
        
        session(['cart' => $cart]);
        
        return redirect()->back()->with('success', 'Keranjang diperbarui');
    }

    public function remove($itemId)
    {
        $cart = session('cart', []);
        
        $cart = array_filter($cart, fn($item) => $item['id'] != $itemId);
        
        session(['cart' => array_values($cart)]);
        
        return redirect()->back()->with('success', 'Produk dihapus dari keranjang');
    }

    public function clear()
    {
        session()->forget('cart');
        
        return redirect()->back()->with('success', 'Keranjang dikosongkan');
    }
}
