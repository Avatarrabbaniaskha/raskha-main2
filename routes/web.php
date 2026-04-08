<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\CartController;

Route::get('/login', [AuthController::class, 'loginForm']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'registerForm']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', function () {
    if (!session('user')) {
        return redirect('/login');
    }
    $products = \App\Models\Product::all();
    return view('dashboard.index', compact('products'));
})->name('dashboard');

Route::get('/profile', function () {
    if (!session('user')) {
        return redirect('/login');
    }
    $user = \App\Models\User::find(session('user'));
    $addresses = $user ? $user->addresses()->orderByDesc('is_default')->get() : collect();
    return view('dashboard.profile', compact('user', 'addresses'));
})->name('profile');

Route::post('/profile/addresses', function (Request $request) {
    if (!session('user')) {
        return redirect('/login');
    }

    $request->validate([
        'label' => 'nullable|string|max:100',
        'name' => 'required|string|max:255',
        'phone' => 'required|string|max:25',
        'postal' => 'required|string|max:100',
        'street' => 'required|string|max:255',
        'detail' => 'nullable|string|max:255',
        'is_default' => 'nullable|boolean',
    ]);

    $user = \App\Models\User::find(session('user'));
    if (!$user) {
        return redirect('/login');
    }

    if ($request->filled('is_default')) {
        $user->addresses()->update(['is_default' => false]);
    }

    $user->addresses()->create([
        'label' => $request->label ?: 'Alamat Baru',
        'name' => $request->name,
        'phone' => $request->phone,
        'postal' => $request->postal,
        'street' => $request->street,
        'detail' => $request->detail,
        'is_default' => $request->filled('is_default'),
    ]);

    return redirect()->back()->with('success', 'Alamat pengiriman tersimpan.');
})->name('profile.address.add');

Route::post('/profile/addresses/{address}/delete', function (\App\Models\UserAddress $address) {
    if (!session('user')) {
        return redirect('/login');
    }

    if ($address->user_id !== session('user')) {
        return redirect()->back()->with('error', 'Akses ditolak.');
    }

    $address->delete();
    return redirect()->back()->with('success', 'Alamat berhasil dihapus.');
})->name('profile.address.delete');

Route::post('/profile', function (Request $request) {
    if (!session('user')) {
        return redirect('/login');
    }
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . session('user'),
        'phone' => 'nullable|string|max:25',
        'postal' => 'nullable|string|max:255',
        'street' => 'nullable|string|max:255',
        'detail' => 'nullable|string|max:255',
    ]);
    $user = \App\Models\User::find(session('user'));
    $user->update($request->only(['name', 'email', 'phone', 'postal', 'street', 'detail']));
    return redirect()->back()->with('success', 'Profile updated successfully');
})->name('profile.update');

Route::get('/cart', function () {
    if (!session('user')) {
        return redirect('/login');
    }
    // Ambil data keranjang dari session atau database
    $cartItems = session('cart', []);
    $subtotal = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cartItems));
    $total = $subtotal; // Tambahkan pajak/ongkir jika perlu
    
    return view('dashboard.cart', compact('cartItems', 'subtotal', 'total'));
})->name('cart');

Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{itemId}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{itemId}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

Route::get('/admin/login', [AdminAuthController::class, 'loginForm']);
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::get('/admin/logout', [AdminAuthController::class, 'logout']);

Route::get('/admin/dashboard', [App\Http\Controllers\AdminDashboardController::class, 'index'])->name('admin.dashboard');

Route::get('/petugas/login', function () {
    return view('petugas.login');
})->name('petugas.login');

Route::post('/petugas/login', function (Request $request) {
    if (
        $request->username === 'petugas' &&
        $request->password === 'petugas123'
    ) {
        session(['petugas_login' => true]);
        return redirect('/petugas/dashboard');
    }
    return back()->with('error', 'Username atau Password salah');
})->name('petugas.login.process');

Route::get('/petugas/logout', function () {
    session()->forget('petugas_login');
    return redirect('/petugas/login');
})->name('petugas.logout');

Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\AdminDashboardController::class, 'index'])->name('admin.dashboard');
    
    Route::get('/product', [App\Http\Controllers\AdminProductController::class, 'index'])->name('admin.product');
    Route::post('/product', [App\Http\Controllers\AdminProductController::class, 'store'])->name('admin.product.store');
    Route::put('/product/{id}', [App\Http\Controllers\AdminProductController::class, 'update'])->name('admin.product.update');
    Route::delete('/product/{id}', [App\Http\Controllers\AdminProductController::class, 'destroy'])->name('admin.product.destroy');
    Route::get('/customer', [App\Http\Controllers\AdminCustomerController::class, 'index'])->name('admin.customer');
    Route::get('/orders', function () {
        if (!session('admin')) {
            return redirect('/admin/login');
        }
        $orders = \App\Models\Order::with(['items', 'payment'])->get();
        return view('admin.orders', compact('orders'));
    })->name('admin.orders');

    Route::delete('/orders/{order}', function (\App\Models\Order $order) {
        if (!session('admin')) {
            return redirect('/admin/login');
        }

        // Hapus payment terkait jika ada
        if ($order->payment) {
            $order->payment->delete();
        }

        $order->items()->delete();
        $order->delete();

        return redirect()->route('admin.orders');
    })->name('admin.orders.destroy');

    Route::get('/pembayaran', [App\Http\Controllers\AdminPaymentController::class, 'index'])->name('admin.pembayaran');
    Route::put('/pembayaran/{id}', [App\Http\Controllers\AdminPaymentController::class, 'updateStatus'])->name('admin.pembayaran.update');
    Route::delete('/pembayaran/{id}', [App\Http\Controllers\AdminPaymentController::class, 'destroy'])->name('admin.pembayaran.destroy');
    Route::get('/pengiriman', [App\Http\Controllers\AdminShippingController::class, 'index'])->name('admin.pengiriman');
    Route::put('/pengiriman/{shipping}', [App\Http\Controllers\AdminShippingController::class, 'updateStatus'])->name('admin.pengiriman.update');
    Route::delete('/pengiriman/{shipping}', [App\Http\Controllers\AdminShippingController::class, 'destroy'])->name('admin.pengiriman.destroy');

    Route::get('/verifikasi-produk', function () {
        return view('admin.verifikasi-produk');
    })->name('admin.verifikasi.produk');

    Route::get('/verifikasi-penjual', function () {
        return view('admin.verifikasi_penjual');
    });
});

Route::prefix('petugas')->group(function() {
    Route::get('/dashboard', [App\Http\Controllers\PetugasDashboardController::class, 'index'])->name('petugas.dashboard');

    Route::get('/verifikasi-produk', [App\Http\Controllers\PetugasDashboardController::class, 'showVerificationProducts'])->name('petugas.verifikasi.produk');
    Route::post('/verifikasi-produk/{product}/verify', [App\Http\Controllers\PetugasDashboardController::class, 'verifyProduct'])->name('petugas.verifikasi.produk.verify');

    Route::get('/verifikasi-penjual', [App\Http\Controllers\PetugasDashboardController::class, 'showVerificationPenjual'])->name('petugas.verifikasi.penjual');
    Route::post('/verifikasi-penjual/{seller}/verify', [App\Http\Controllers\PetugasDashboardController::class, 'verifySeller'])->name('petugas.verifikasi.penjual.verify');

    Route::get('/komplain-user', [App\Http\Controllers\PetugasDashboardController::class, 'showComplaints'])->name('petugas.komplain.user');
    Route::post('/komplain-user/{complaint}/respond', [App\Http\Controllers\PetugasDashboardController::class, 'respondComplaint'])->name('petugas.komplain.user.respond');

    Route::get('/refund', [App\Http\Controllers\PetugasDashboardController::class, 'showRefunds'])->name('petugas.refund');
    Route::post('/refund/{refund}/process', [App\Http\Controllers\PetugasDashboardController::class, 'processRefund'])->name('petugas.refund.process');
});

Route::get('/', function () {
    return view('welcome');
});

Route::get('/checkout', function () {
    if (!session('user')) {
        return redirect('/login');
    }
    $checkoutItem = session('checkout_item');
    $cartItems = $checkoutItem ? [$checkoutItem] : session('cart', []);
    if (empty($cartItems)) {
        return redirect()->route('cart')->with('error', 'Keranjang kosong. Tambahkan produk terlebih dahulu.');
    }
    $subtotal = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cartItems));
    $shippingCost = 10000; // Rp. 10,000
    $total = $subtotal + $shippingCost; // Subtotal + Ongkir
    $backRoute = $checkoutItem ? route('dashboard') : route('cart');
    $user = \App\Models\User::find(session('user'));
    $addresses = $user ? $user->addresses()->orderByDesc('is_default')->get() : collect();
    $defaultAddress = $addresses->firstWhere('is_default', true);
    $shippingSource = $defaultAddress ?: $user;
    return view('dashboard.checkout', compact('cartItems', 'subtotal', 'total', 'shippingCost', 'backRoute', 'user', 'addresses', 'defaultAddress', 'shippingSource'));
})->name('checkout');

Route::post('/checkout/proceed', function (Request $request) {
    if (!session('user')) {
        return redirect('/login');
    }

    $selectedAddress = null;
    if ($request->filled('address_id')) {
        $selectedAddress = \App\Models\UserAddress::where('id', $request->address_id)
            ->where('user_id', session('user'))
            ->first();
    }

    if ($selectedAddress) {
        $request->merge([
            'name' => $selectedAddress->name,
            'phone' => $selectedAddress->phone,
            'postal' => $selectedAddress->postal,
            'street' => $selectedAddress->street,
            'detail' => $selectedAddress->detail,
        ]);
    }

    $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'required|string|max:25',
        'postal' => 'required|string|max:100',
        'street' => 'required|string|max:255',
        'detail' => 'nullable|string|max:255',
        'payment_method' => 'required|in:e-wallet,bank',
    ]);

    session(['checkout_shipping' => [
        'name' => $request->name,
        'phone' => $request->phone,
        'postal' => $request->postal,
        'street' => $request->street,
        'detail' => $request->detail,
        'payment_method' => $request->payment_method,
    ]]);

    // Set payment deadline (10 minutes from now)
    session(['payment_expired_at' => now()->addMinutes(10)]);

    if ($request->payment_method === 'e-wallet') {
        return redirect()->route('payment.dana');
    }

    return redirect()->route('payment.bca');
})->name('checkout.proceed');

Route::post('/payment/submit', function (Request $request) {
    if (!session('user')) {
        return redirect('/login');
    }

    $request->validate([
        'payment_proof' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        'payment_method' => 'required|in:e-wallet,bank',
    ]);

    $checkoutItem = session('checkout_item');
    $cartItems = $checkoutItem ? [$checkoutItem] : session('cart', []);
    if (empty($cartItems)) {
        return redirect()->back()->with('error', 'Keranjang kosong');
    }

    $checkoutShipping = session('checkout_shipping');
    if (!$checkoutShipping) {
        return redirect()->route('checkout')->with('error', 'Silakan lengkapi alamat pengiriman terlebih dahulu.');
    }

    // Check if payment deadline has expired
    $paymentExpiredAt = session('payment_expired_at');
    if ($paymentExpiredAt && now()->greaterThan($paymentExpiredAt)) {
        return redirect()->back()->with('error', 'Batas waktu pembayaran telah habis. Silakan lakukan checkout ulang.');
    }

    $proofPath = $request->file('payment_proof')->store('payment_proofs', 'public');
    $total = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cartItems));

    $user = \App\Models\User::find(session('user'));
    $customerName = $user ? $user->name : 'Guest';

    $orderModel = \App\Models\Order::create([
        'customer_name' => $customerName,
        'product_name' => implode(', ', array_column($cartItems, 'name')),
        'resi' => 'RESI-' . rand(100000, 999999),
        'status' => 'Berhasil',
        'amount' => $total,
        'payment_method' => $request->payment_method,
        'shipping_status' => 'Sedang Diproses',
        'phone' => $checkoutShipping['phone'] ?? null,
        'postal' => $checkoutShipping['postal'] ?? null,
        'street' => $checkoutShipping['street'] ?? null,
        'detail' => $checkoutShipping['detail'] ?? null,
        'shipping_address' => trim(($checkoutShipping['street'] ?? '') . ' ' . ($checkoutShipping['detail'] ?? '') . ', ' . ($checkoutShipping['postal'] ?? '')),
    ]);

    foreach ($cartItems as $item) {
        \App\Models\OrderItem::create([
            'order_id' => $orderModel->id,
            'product_id' => $item['id'],
            'product_name' => $item['name'],
            'product_image' => $item['image'],
            'price' => $item['price'],
            'quantity' => $item['quantity'],
        ]);

        // Deduct stock from product
        $product = \App\Models\Product::find($item['id']);
        if ($product) {
            $product->stock -= $item['quantity'];
            $product->save();
        }
    }

    \App\Models\Payment::create([
        'order_id' => $orderModel->id,
        'customer_name' => $customerName,
        'method' => $request->payment_method,
        'amount' => $total,
        'date' => now()->toDateString(),
        'expired_at' => now()->addMinutes(10),
        'status' => 'Pending',
        'payment_proof' => $proofPath,
    ]);

    \App\Models\Shipping::create([
        'order_id' => $orderModel->id,
        'customer_name' => $customerName,
        'product_name' => $orderModel->product_name,
        'resi' => $orderModel->resi,
        'status' => 'Sedang Diproses',
    ]);

    session()->forget('checkout_item');
    session()->forget('checkout_shipping');
    session()->forget('payment_expired_at');
    session(['payment_order_id' => $orderModel->id]);

    // Redirect to order history with success message
    return redirect()->route('order.history')->with('success', 'Pembayaran berhasil diunggah! Pesanan Anda sedang diproses.');
})->name('payment.submit');

Route::get('/payment/dana', function () {
    if (!session('user')) {
        return redirect('/login');
    }
    if (!session('checkout_shipping')) {
        return redirect()->route('checkout')->with('error', 'Silakan isi alamat pengiriman terlebih dahulu.');
    }

    // Check if payment deadline has expired
    $paymentExpiredAt = session('payment_expired_at');
    if ($paymentExpiredAt && now()->greaterThan($paymentExpiredAt)) {
        session()->forget(['checkout_shipping', 'payment_expired_at', 'checkout_item', 'cart']);
        return redirect()->route('checkout')->with('error', 'Batas waktu pembayaran telah habis. Silakan lakukan checkout ulang.');
    }

    $checkoutItem = session('checkout_item');
    $cartItems = $checkoutItem ? [$checkoutItem] : session('cart', []);
    $subtotal = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cartItems));
    $shippingCost = 10000; // Rp. 10,000
    $total = $subtotal + $shippingCost;
    return view('dashboard.payment-dana', compact('cartItems', 'total'));
})->name('payment.dana');

Route::get('/payment/bca', function () {
    if (!session('user')) {
        return redirect('/login');
    }
    if (!session('checkout_shipping')) {
        return redirect()->route('checkout')->with('error', 'Silakan isi alamat pengiriman terlebih dahulu.');
    }

    // Check if payment deadline has expired
    $paymentExpiredAt = session('payment_expired_at');
    if ($paymentExpiredAt && now()->greaterThan($paymentExpiredAt)) {
        session()->forget(['checkout_shipping', 'payment_expired_at', 'checkout_item', 'cart']);
        return redirect()->route('checkout')->with('error', 'Batas waktu pembayaran telah habis. Silakan lakukan checkout ulang.');
    }

    $checkoutItem = session('checkout_item');
    $cartItems = $checkoutItem ? [$checkoutItem] : session('cart', []);
    $subtotal = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cartItems));
    $shippingCost = 10000;
    $total = $subtotal + $shippingCost;
    $productName = $checkoutItem ? $checkoutItem['name'] : ($cartItems ? $cartItems[0]['name'] : '');
    $owner = 'Monorow'; // default
    if (count($cartItems) > 1) {
        $owner = null; // hilangkan atas nama jika banyak produk
    } elseif (stripos($productName, 'Annalee') !== false) {
        $owner = 'Annalee';
    } elseif (stripos($productName, 'Coach Monorow') !== false || stripos($productName, 'Monorow') !== false) {
        $owner = 'Monorow';
    } elseif (stripos($productName, 'Coach') !== false) {
        $owner = 'Coach';
    } elseif (stripos($productName, 'Lifework') !== false) {
        $owner = 'Lifework';
    }
    return view('dashboard.payment-bca', compact('cartItems', 'total', 'owner'));
})->name('payment.bca');

Route::get('/payment/complete', function () {
    if (!session('user')) {
        return redirect('/login');
    }

    $orderId = session('payment_order_id');
    if (!$orderId) {
        return redirect('/dashboard');
    }

    $orderModel = \App\Models\Order::find($orderId);
    if (!$orderModel) {
        return redirect('/dashboard');
    }

    session()->forget('payment_order_id');
    return view('dashboard.payment-complete', ['order' => $orderModel]);
})->name('payment.complete');

Route::post('/riwayat-pesanan/{order}/komplain', function (\Illuminate\Http\Request $request, \App\Models\Order $order) {
    if (!session('user')) {
        return redirect('/login');
    }

    $user = \App\Models\User::find(session('user'));
    if (!$user || $user->name !== $order->customer_name) {
        return redirect()->route('order.history')->with('error', 'Akses ditolak.');
    }

    $shippingStatus = $order->shipping->status ?? $order->shipping_status ?? null;
    if ($shippingStatus !== 'Paket diterima') {
        return redirect()->route('order.history')->with('error', 'Komplain hanya bisa diajukan setelah paket diterima.');
    }

    $request->validate([
        'message' => 'required|string|max:1000',
    ]);

    \App\Models\Complaint::create([
        'customer_name' => $user->name,
        'message' => $request->message,
        'status' => 'Menunggu',
        'reported_at' => now(),
        'order_reference' => (string) $order->id,
    ]);

    return redirect()->route('order.history')->with('success', 'Komplain berhasil dikirim ke petugas.');
})->name('order.complaint.submit');

Route::post('/riwayat-pesanan/{order}/refund', function (\Illuminate\Http\Request $request, \App\Models\Order $order) {
    if (!session('user')) {
        return redirect('/login');
    }

    $user = \App\Models\User::find(session('user'));
    if (!$user || $user->name !== $order->customer_name) {
        return redirect()->route('order.history')->with('error', 'Akses ditolak.');
    }

    $shippingStatus = $order->shipping->status ?? $order->shipping_status ?? null;
    if ($shippingStatus !== 'Paket diterima') {
        return redirect()->route('order.history')->with('error', 'Refund hanya bisa diajukan setelah paket diterima.');
    }

    $request->validate([
        'refund_photo' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        'message' => 'nullable|string|max:1000',
    ]);

    $refundPhotoPath = $request->file('refund_photo')->store('refund_photos', 'public');

    \App\Models\Refund::create([
        'customer_name' => $user->name,
        'order_reference' => (string) $order->id,
        'amount' => $order->amount,
        'status' => 'Menunggu',
        'requested_at' => now(),
        'message' => $request->message,
        'refund_photo' => $refundPhotoPath,
    ]);

    return redirect()->route('order.history')->with('success', 'Permintaan refund berhasil dikirim ke petugas.');
})->name('order.refund.submit');

Route::get('/riwayat-pesanan', function () {
    if (!session('user')) {
        return redirect('/login');
    }
    
    // Get customer name from user ID stored in session
    $user = \App\Models\User::find(session('user'));
    $customerName = $user ? $user->name : 'Guest';
    
    // Fetch orders dari database untuk customer saat ini
    $orderModels = \App\Models\Order::with(['items', 'shipping'])
        ->where('customer_name', $customerName)
        ->orderBy('created_at', 'DESC')
        ->get();
    
    // Transform order data untuk compatibility dengan view
    $orders = [];
    foreach ($orderModels as $order) {
        $shipping = $order->shipping;
        $complaint = \App\Models\Complaint::where('order_reference', (string) $order->id)
            ->where('customer_name', $customerName)
            ->whereNotNull('message')
            ->latest('reported_at')
            ->first();
        $refund = \App\Models\Refund::where('order_reference', (string) $order->id)
            ->where('customer_name', $customerName)
            ->latest('requested_at')
            ->first();

        $status = $order->status ?? 'Sedang Diproses';
        if ($shipping && $shipping->status && $shipping->status !== 'Sedang Diproses') {
            $status = $shipping->status;
        }

        $orderData = [
            'id' => '#' . $order->id,
            'id_numeric' => $order->id,
            'date' => $order->created_at->format('d M Y'),
            'total' => $order->amount,
            'status' => $status,
            'resi' => $shipping->resi ?? '-',
            'address' => $order->shipping_address ?? '-',
            'items' => [],
            'complaint_status' => $complaint->status ?? null,
            'complaint_message' => $complaint->message ?? null,
            'complaint_response' => $complaint->response ?? null,
            'refund_status' => $refund->status ?? null,
            'refund_message' => $refund->message ?? null,
            'refund_photo' => $refund->refund_photo ?? null,
        ];
        
        // Get items dari order_items table
        foreach ($order->items as $item) {
            $orderData['items'][] = [
                'name' => $item->product_name,
                'price' => $item->price,
                'quantity' => $item->quantity,
                'image' => $item->product_image,
            ];
        }
        
        $orders[] = $orderData;
    }
    
    return view('dashboard.order-history', compact('orders'));
})->name('order.history');

// API endpoint untuk live status order
Route::get('/api/order/{order}/status', function (\App\Models\Order $order) {
    if (!session('user')) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    $user = \App\Models\User::find(session('user'));
    if (!$user || $user->name !== $order->customer_name) {
        return response()->json(['error' => 'Forbidden'], 403);
    }

    $shipping = $order->shipping;
    $status = $shipping->status ?? $order->shipping_status ?? 'Sedang Diproses';

    return response()->json(['status' => $status]);
})->name('api.order.status');

