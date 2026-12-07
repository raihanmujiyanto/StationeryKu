<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriProduk;
use Illuminate\Http\Request;

// Controller untuk mengelola kategori produk di sisi admin
class KategoriProdukController extends Controller
{
    // fungsi untuk menampilkan halaman data kategori produk admin
    public function index()
    {
        // mengambil semua kategori produk beserta jumlah produk yang terkait, diurutkan berdasarkan nama kategori
        $kategori = KategoriProduk::withCount('produk')
            ->orderBy('nama_kategori')
            ->get();

        // mengirim data kategori ke view index kategori produk admin
        return view('admin.kategori.index', compact('kategori'));
    }

    // fungsi untuk menampilkan halaman form tambah kategori produk
    public function create()
    {
        // membuat instance baru dari model KategoriProduk untuk form tambah kategori
        $kategori = new KategoriProduk();

        // mengirim data kategori ke view create kategori produk admin
        return view('admin.kategori.create', compact('kategori'));
    }

    // fungsi untuk menyimpan kategori produk baru ke database
    public function store(Request $request)
    {
        // memvalidasi data yang dikirim dari form tambah kategori produk dan menyimpannya ke database
        KategoriProduk::create($this->validasi($request));

        // mengalihkan ke halaman data kategori produk dengan pesan sukses
        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // fungsi untuk menampilkan halaman form edit kategori produk
    public function edit(KategoriProduk $kategori)
    {
        // mengirim data kategori yang akan diedit ke view edit kategori produk admin
        return view('admin.kategori.edit', compact('kategori'));
    }

    // fungsi untuk memperbarui kategori produk yang ada di database
    public function update(Request $request, KategoriProduk $kategori)
    {
        //  memvalidasi data yang dikirim dari form edit kategori produk dan memperbarui data kategori di database
        $kategori->update($this->validasi($request));

        // mengalihkan ke halaman data kategori produk dengan pesan sukses
        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    // fungsi untuk menghapus kategori produk dari database
    public function destroy(KategoriProduk $kategori)
    {
        // menghapus kategori produk dari database
        $kategori->delete();

        // mengalihkan ke halaman data kategori produk dengan pesan sukses
        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori "' . $kategori->nama_kategori . '" berhasil dihapus.');
    }

    // fungsi untuk memvalidasi data kategori produk yang dikirim dari form
    private function validasi(Request $request): array
    {
        // mengembalikan hasil validasi data kategori produk dengan aturan validasi dan pesan kesalahan khusus
        return $request->validate([
            'nama_kategori' => 'required|string|max:100',
        ], [
            'required' => ':attribute wajib diisi.',
            'string'   => ':attribute harus berupa teks.',
            'max'      => ':attribute terlalu panjang.',
        ], [
            'nama_kategori' => 'Nama kategori',
        ]);
    }
}