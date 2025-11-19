<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Root / welcome for guests
Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();
        return redirect()->route($user && isset($user->role) && $user->role === 'admin' ? 'admin.dashboard' : 'buyer.home');
    }
    return view('landing.welcome');
});

// === Auth ===
Route::get('/register', [AuthController::class, 'registerView'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'loginView'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// === Admin & Buyer ===
Route::middleware('auth')->group(function () {
    Route::get('/home', [ProductController::class, 'buyerView'])->name('buyer.home');
    Route::get('/product/{product}', [ProductController::class, 'show'])->name('buyer.product');
    Route::get('/admin', [ProductController::class, 'adminView'])->name('admin.dashboard');
    // Buyer pages
    Route::get('/search', [ProductController::class, 'search'])->name('buyer.search');
    Route::get('/cart', function () { return view('buyer.cart'); })->name('buyer.cart');
    // Cart actions (session-based)
    Route::post('/cart/add/{product}', function (\App\Models\Product $product) {
        $cart = session()->get('cart', []);
        $id = $product->id;
        if (isset($cart[$id])) {
            $cart[$id]['qty']++;
        } else {
            $cart[$id] = [
                'id' => $product->id,
                'nama_produk' => $product->nama_produk,
                'harga' => $product->harga,
                'gambar' => $product->gambar,
                'qty' => 1,
            ];
        }
        session()->put('cart', $cart);
        return redirect()->route('buyer.cart');
    })->name('cart.add');

    // Buy-now: start an ephemeral checkout for a single product (does NOT add to persistent cart)
    Route::post('/buy-now/{product}', function (\App\Models\Product $product) {
        $item = [
            [
                'id' => $product->id,
                'nama_produk' => $product->nama_produk,
                'harga' => $product->harga,
                'gambar' => $product->gambar,
                'qty' => 1,
            ]
        ];
        session()->put('checkout_now', $item);
        return redirect()->route('checkout');
    })->name('buy.now');

    // Checkout cancel (clear ephemeral buy-now)
    Route::post('/checkout/cancel', function () {
        session()->forget('checkout_now');
        return redirect()->route('buyer.cart')->with('info', 'Pembelian dibatalkan');
    })->name('checkout.cancel');

    Route::post('/cart/remove/{product}', function (\App\Models\Product $product) {
        $cart = session()->get('cart', []);
        $id = $product->id;
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->route('buyer.cart');
    })->name('cart.remove');

    // Checkout (show): prefer ephemeral buy-now payload, otherwise use session cart
    Route::get('/checkout', function () {
        $checkoutNow = session()->get('checkout_now');
        $cart = session()->get('cart', []);

        if ($checkoutNow) {
            $cart = $checkoutNow; // reuse view variable name 'cart' used by blade
        }

        if (empty($cart)) {
            return redirect()->route('buyer.cart')->with('error', 'Keranjang kosong. Tambahkan barang terlebih dahulu.');
        }
        $user = Auth::user();
        return view('buyer.checkout', compact('cart','user'));
    })->name('checkout');

    // Process checkout: persist order (if tables exist) + notify admin; clear both cart and checkout_now
    Route::post('/checkout', function (\Illuminate\Http\Request $request) {
        $checkoutNow = session()->get('checkout_now');
        $cart = session()->get('cart', []);

        if ($checkoutNow) {
            $items = $checkoutNow;
        } else {
            $items = array_values($cart);
        }

        if (empty($items)) {
            return redirect()->route('buyer.cart')->with('error', 'Keranjang kosong.');
        }

        $total = array_sum(array_map(function($i){ return $i['harga'] * $i['qty']; }, $items));
        // Validate stock availability (if column exists)
        try {
            if (\Illuminate\Support\Facades\Schema::hasColumn('products','stock')) {
                foreach ($items as $it) {
                    $prod = \App\Models\Product::find($it['id']);
                    if ($prod && $prod->stock !== null && $prod->stock < $it['qty']) {
                        return redirect()->route('buyer.cart')->with('error', 'Stok untuk "'.$prod->nama_produk.'" tidak cukup');
                    }
                }
            }
        } catch (\Throwable $e) { /* ignore */ }
        $user = Auth::user();
        $order = [
            'id' => 'ORD' . time(),
            'items' => $items,
            'total' => $total,
            'shipping' => 30000,
            'created_at' => date('d F Y'),
            'address' => $request->input('address', $user ? ($user->name . ' - Jl. Contoh No. 1, Jakarta') : 'Alamat tidak tersedia'),
        ];

        // store minimal order in session (legacy)
        session()->put('last_order', $order);

        // Persist order & items if schema is present
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('orders') && \Illuminate\Support\Facades\Schema::hasTable('order_items')) {
                $persisted = \App\Models\Order::create([
                    'user_id' => $user->id,
                    'code' => 'ORD' . time(),
                    'total' => $total,
                    'shipping' => 30000,
                    'address' => $order['address'] ?? null,
                ]);
                foreach ($items as $it) {
                    \App\Models\OrderItem::create([
                        'order_id' => $persisted->id,
                        'product_id' => $it['id'] ?? null,
                        'nama_produk' => $it['nama_produk'],
                        'harga' => $it['harga'],
                        'qty' => $it['qty'],
                    ]);
                    // Decrement stock & increment sold
                    try {
                        $prod = \App\Models\Product::find($it['id']);
                        if ($prod) {
                            if (\Illuminate\Support\Facades\Schema::hasColumn('products','stock')) {
                                $prod->stock = max(0, (int)$prod->stock - (int)$it['qty']);
                            }
                            if (\Illuminate\Support\Facades\Schema::hasColumn('products','sold')) {
                                $prod->sold = (int)$prod->sold + (int)$it['qty'];
                            }
                            $prod->save();
                        }
                    } catch (\Throwable $e2) { /* ignore stock errors */ }
                }
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Order persistence failed: ' . $e->getMessage());
        }

        // create an admin notification if the notifications table exists
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('notifications')) {
                \App\Models\Notification::create([
                    'title' => 'Pesanan baru',
                    'body' => 'Pesanan baru dengan total Rp ' . number_format($total,0,',','.'),
                    'is_read' => false,
                ]);
            } else {
                // optionally log that notifications table is missing so we can see why no notif was created
                \Illuminate\Support\Facades\Log::info('Checkout processed but notifications table missing; notification skipped.');
            }
        } catch (\Throwable $e) {
            // log any DB errors to storage/logs/laravel.log for debugging
            \Illuminate\Support\Facades\Log::error('Failed to create admin notification: ' . $e->getMessage());
        }

        // clear ephemeral and persistent cart
        session()->forget('checkout_now');
        session()->forget('cart');

        // If invoice route available and order persisted, redirect there
        if (isset($persisted)) {
            return redirect()->route('buyer.invoice', $persisted->code)->with('success', 'Pesanan berhasil dibuat.');
        }
        return redirect()->route('buyer.home')->with('success', 'Pesanan berhasil dibuat. Terima kasih!');
    })->name('checkout.process');

    // Invoice display
    Route::get('/invoice/{code}', function ($code) {
        $order = null;
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('orders')) {
                $order = \App\Models\Order::where('code', $code)->with('items')->first();
            }
        } catch (\Throwable $e) { $order = null; }
        if (!$order) {
            return redirect()->route('buyer.home')->with('error', 'Invoice tidak ditemukan');
        }
        return view('buyer.invoice', compact('order'));
    })->name('buyer.invoice');
    // Profile (controller powered)
    Route::get('/profile', [ProfileController::class, 'show'])->name('buyer.profile');
    Route::post('/profile/update', [ProfileController::class, 'updateProfile'])->name('buyer.profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('buyer.profile.password');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('buyer.profile.avatar');

    // Admin notifications (guarded: avoid querying missing table)
    Route::get('/admin/notifications', function () {
        $notes = collect();
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('notifications')) {
                $notes = \App\Models\Notification::orderBy('created_at', 'desc')->get();
            }
        } catch (\Throwable $e) {
            // DB might be unavailable or migrations not run — fallback to empty collection
            $notes = collect();
        }
        return view('admin.notifications', compact('notes'));
    })->name('admin.notifications');

    Route::post('/admin/notifications/{id}/read', function ($id) {
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('notifications')) {
                $n = \App\Models\Notification::find($id);
                if ($n) {
                    $n->is_read = true;
                    $n->save();
                }
            }
        } catch (\Throwable $e) {
            // ignore
        }
        return back();
    })->name('admin.notifications.read');

    // Admin product management
    Route::get('/admin/products/create', [ProductController::class, 'create'])->name('admin.products.create');
    Route::post('/admin/products', [ProductController::class, 'store'])->name('admin.products.store');
    Route::get('/admin/products/{product}/edit', [ProductController::class, 'edit'])->name('admin.products.edit');
    Route::match(['put','patch'],'/admin/products/{product}', [ProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/admin/products/{product}', [ProductController::class, 'destroy'])->name('admin.products.destroy');
});