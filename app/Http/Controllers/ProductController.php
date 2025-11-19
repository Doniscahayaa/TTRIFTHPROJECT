<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    // Halaman admin
    public function adminView()
    {
        $q = request('q');
        $products = Product::query()
            ->when($q, function($query, $q){
                $query->where('nama_produk', 'like', "%".$q."%")
                      ->orWhere('deskripsi', 'like', "%".$q."%");
            })
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.index', compact('products', 'q'));
    }

    // Halaman pembeli
    public function buyerView()
    {
        // Build home sections similar to marketplace layout
        $latest = Product::orderByDesc('created_at')->limit(12)->get();

        // Popular by sold (guard column existence)
        try {
            if (\Illuminate\Support\Facades\Schema::hasColumn('products', 'sold')) {
                $popular = Product::orderByDesc('sold')->limit(12)->get();
            } else {
                $popular = $latest;
            }
        } catch (\Throwable $e) {
            $popular = $latest;
        }

        // Flash sale like: latest and in-stock if stock column exists
        try {
            if (\Illuminate\Support\Facades\Schema::hasColumn('products', 'stock')) {
                $flash = Product::orderByDesc('created_at')->limit(8)->get();
                // filter in PHP to avoid complex guards
                $flash = $flash->filter(function($p){ return ($p->stock === null) ? true : ((int)$p->stock > 0); })->values();
            } else {
                $flash = $latest->take(8);
            }
        } catch (\Throwable $e) {
            $flash = $latest->take(8);
        }

        // Distinct category groups for the icons row (guard columns)
        $categories = collect();
        try {
            if (\Illuminate\Support\Facades\Schema::hasColumn('products','category_group')) {
                $categories = Product::select('category_group')
                    ->whereNotNull('category_group')
                    ->groupBy('category_group')
                    ->limit(12)
                    ->pluck('category_group');
            }
        } catch (\Throwable $e) {
            $categories = collect();
        }

        return view('buyer.index', [
            'latest' => $latest,
            'popular' => $popular,
            'flash' => $flash,
            'categories' => $categories,
        ]);
    }

    // Detail produk (pembeli)
    public function show(Product $product)
    {
        return view('buyer.product', compact('product'));
    }

    // Show create form (admin)
    public function create()
    {
        // only allow admin
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }
        return view('admin.products.create');
    }

    // Store new product (admin)
    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $data = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric',
            'stock' => 'required|integer|min:0',
            'category_group' => 'required|string|max:50',
            'category_sub' => 'required|string|max:60',
            'gambar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('products', 'public');
            $data['gambar'] = $path;
        }

        Product::create($data);

        return redirect()->route('admin.dashboard')->with('success', 'Produk berhasil ditambahkan');
    }

    // Edit form
    public function edit(Product $product)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        return view('admin.products.edit', compact('product'));
    }

    // Update product
    public function update(Request $request, Product $product)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $data = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric',
            'stock' => 'required|integer|min:0',
            'category_group' => 'required|string|max:50',
            'category_sub' => 'required|string|max:60',
            'gambar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('products', 'public');
            $data['gambar'] = $path;
        }

        $product->update($data);

        return redirect()->route('admin.dashboard')->with('success', 'Produk berhasil diperbarui');
    }

    // Delete product
    public function destroy(Product $product)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $product->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Produk berhasil dihapus');
    }

    // Buyer search page
    public function search(Request $request)
    {
        $q = $request->get('q');
        $results = collect();
        if ($q) {
            $results = Product::query()
                ->where(function($query) use ($q){
                    $query->where('nama_produk', 'like', "%".$q."%")
                          ->orWhere('deskripsi', 'like', "%".$q."%");
                })
                ->orderByDesc('created_at')
                ->paginate(12)
                ->withQueryString();
        }
        return view('buyer.search', [
            'q' => $q,
            'results' => $results,
        ]);
    }
}
