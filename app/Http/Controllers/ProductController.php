<?php

namespace App\Http\Controllers;

use App\Models\Product; // Mengimpor Model Product agar bisa diakses di sini

class ProductController extends Controller
{
    // Method index() akan dipanggil saat halaman daftar produk dibuka
    public function index()
    {
        // Product::all() mengambil SEMUA baris data dari tabel 'products'
        // Hasilnya berbentuk Collection (mirip array, tapi lebih canggih)
        $products = Product::all();

        // view('products.index', ...) artinya:
        // "Tampilkan file resources/views/products/index.blade.php"
        // Data $products dikirim ke view dengan nama variabel 'products'
        return view('products.index', [
            'products' => $products
        ]);
    }
}