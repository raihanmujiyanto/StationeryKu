<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriProduk;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    // fungsi untuk menampilkan halaman data produk admin
    public function index( Request $request)
    {
        // mengambil data produk beserta kategori produk terkait, dengan filter pencarian jika ada, diurutkan berdasarkan nama produk, dan menampilkan 10 produk per halaman
        $produk = Produk::with('kategoriProduk')
        ->when($request->q, fn ($query, $cari) => $query->where('nama', 'like', "%{$cari}%"))
        ->orderBy('nama')
        ->paginate(10)
        ->withQueryString();

        // mengirim data produk ke view data-produk admin
        return view('admin.data-produk', compact('produk'));
    }

    // fungsi untuk menampilkan halaman form tambah produk
    public function create()
    {
        $kategori = KategoriProduk::orderBy('nama_kategori')->get();
        $produk = new Produk();
        
        // mengirim data kategori dan produk ke view create-produk admin
        return view('admin.produk.create', compact('kategori', 'produk'));
    }

    public function store(Request $request)
    {
        // validasi data yang dikirim dari form tambah produk
        $data = $this->validasi($request);

        // menyimpan data produk baru ke database
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }
        // menyimpan data produk baru ke database
        Produk::create($data);

        // mengalihkan ke halaman data produk dengan pesan sukses
    return redirect()->route('admin.produk.index')
        ->with('success', 'Produk berhasil ditambahkan.');
    }

    // fungsi untuk memvalidasi data produk yang dikirim dari form tambah atau edit produk
    private function validasi(Request $request, ?Produk $produk = null): array
    {
        // aturan validasi untuk kode produk, memastikan unik kecuali untuk produk yang sedang diedit
        $ruleKode = 'required|string|max:50|unique:produk,kode_produk';
        if ($produk) {
            $ruleKode .= ',' . $produk->id;
        }

        // untuk memvalidasi data yang dikirim dari form tambah atau edit produk
        $data = $request->validate([
            'kode_produk'        => $ruleKode,
            'nama'               => 'required|string|max:150',
            'kategori_produk_id' => 'required|exists:kategori_produk,id',
            'harga'              => 'required|integer|min:0',
            'stok'               => 'required|integer|min:0',
            'gambar'             => 'nullable|image|max:2048',
        ], [
            'required' => ':attribute wajib diisi.',
            'string'   => ':attribute harus berupa teks.',
            'integer'  => ':attribute harus berupa angka bulat.',
            'max'      => ':attribute melebihi batas yang diizinkan.',
            'min'      => ':attribute tidak boleh kurang dari :min.',
            'unique'   => ':attribute sudah terdaftar, gunakan kode lain.',
            'exists'   => 'Kategori yang dipilih tidak valid.',
            'gambar'   => 'File yang diunggah harus berupa gambar.',
        ], [
            'kode_produk'        => 'Kode produk',
            'nama'               => 'Nama produk',
            'kategori_produk_id' => 'Kategori',
            'harga'              => 'Harga',
            'stok'               => 'Stok',
            'gambar'             => 'Gambar',
        ]);

        // menghapus data gambar dari array validasi karena tidak divalidasi di sini
        unset($data['gambar']);
        return $data;
    }

    // fungsi untuk menampilkan halaman detail produk
    public function show(Produk $produk)
    {
        // mengirim data produk ke view show-produk admin
        return view('admin.produk.show', compact('produk'));
    }

    // fungsi untuk menampilkan halaman form edit produk
    public function edit(Produk $produk)
    {
        // untuk menampilkan halaman form edit produk, mengambil data kategori produk untuk dropdown
        $kategori = KategoriProduk::orderBy('nama_kategori')->get();

        // mengirim data produk dan kategori ke view edit-produk admin
        return view('admin.produk.edit', compact('produk', 'kategori'));
    }

    // fungsi untuk memperbarui data produk di database
    public function update(Request $request, Produk $produk)
    {
        // memvalidasi data yang dikirim dari form edit produk
        $data = $this->validasi($request, $produk);

        // memeriksa apakah ada file gambar yang diunggah, jika ada, menghapus gambar lama dan menyimpan gambar baru
        if ($request->hasFile('gambar')) {
            // menghapus gambar lama jika ada
            if ($produk->gambar) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }
        // memperbarui data produk di database
        $produk->update($data);

        // mengalihkan ke halaman data produk dengan pesan sukses
        return redirect()->route('admin.produk.index')
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    // fungsi untuk menghapus produk dari database
    public function destroy(Produk $produk)
    {
        // menghapus gambar produk dari storage jika ada
        $this->hapusGambar($produk);
        $produk->delete();

        // mengalihkan ke halaman data produk dengan pesan sukses
        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk "' . $produk->nama . '" berhasil dihapus.');
    }

    // fungsi untuk menghapus gambar produk dari storage
    private function hapusGambar(Produk $produk): void
    {
        // memeriksa apakah produk memiliki gambar yang tersimpan, jika ada, menghapusnya dari storage publik
        if ($produk->gambar) {
            Storage::disk('public')->delete($produk->gambar);
        }
    }
}