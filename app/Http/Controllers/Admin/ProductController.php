<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang as Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use App\Models\StokUkuran;
use App\Models\Kategori; // <--- PENTING: Import Model Kategori

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search_term = $request->input('search');

        $query = Produk::query()
                        ->with('stokUkuran') 
                        ->withSum('stokUkuran as total_stok', 'stok'); 

        $query->when($search_term, function ($q) use ($search_term) {
            return $q->where('nama', 'LIKE', "%{$search_term}%");
        });

        $produks = $query->orderBy('id', 'DESC')
                        ->paginate(10)
                        ->withQueryString(); 

        return view('admin.produk.index', compact('produks', 'search_term'));
    }

    public function create()
    {
        // AMBIL SEMUA KATEGORI DARI DB
        $kategoris = Kategori::all();
        return view('admin.produk.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        // NOTE: Jika menambah kategori baru di DB yang butuh ukuran (S,M,L), 
        // tambahkan nama kategorinya ke array $apparel di bawah ini.
        $apparel = ['Kaos', 'Jaket', 'Celana Panjang', 'Celana Pendek', 'Polo', 'Jersey']; 

        // 1. Validasi Input
        $request->validate([
            'nama' => 'required|string|max:255',
            'jenis' => 'required|string|max:100', // Ini akan menerima string dari dropdown
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', 
            'gambar2' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gambar3' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',

            'stok_total' => ['nullable', 'integer', 'min:0', Rule::requiredIf(function () use ($request, $apparel) {
                return !in_array($request->input('jenis'), $apparel);
            })],
            'stok_ukuran' => ['nullable', 'array', Rule::requiredIf(function () use ($request, $apparel) {
                return in_array($request->input('jenis'), $apparel);
            })],
            'stok_ukuran.*' => 'nullable|integer|min:0', 
        ]);

        $produk = new Produk();
        $produk->nama = $request->nama;
        $produk->jenis = $request->jenis;
        $produk->harga = $request->harga;
        $produk->deskripsi = $request->deskripsi;

        // 2. Handle Upload Gambar
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $fileName = time() . '_1_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $fileName);
            $produk->gambar = 'uploads/' . $fileName;
        }
        if ($request->hasFile('gambar2')) {
            $file = $request->file('gambar2');
            $fileName = time() . '_2_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $fileName);
            $produk->gambar2 = 'uploads/' . $fileName;
        }
        if ($request->hasFile('gambar3')) {
            $file = $request->file('gambar3');
            $fileName = time() . '_3_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $fileName);
            $produk->gambar3 = 'uploads/' . $fileName;
        }

        $produk->save();

        // 3. Simpan Stok
        if (in_array($request->jenis, $apparel)) {
            if($request->stok_ukuran) {
                foreach ($request->stok_ukuran as $ukuran => $stok) {
                    StokUkuran::create([
                        'id_barang' => $produk->id,
                        'ukuran' => $ukuran,
                        'stok' => $stok ?? 0, 
                    ]);
                }
            }
        } else {
            StokUkuran::create([
                'id_barang' => $produk->id,
                'ukuran' => 'N/A', 
                'stok' => $request->stok_total ?? 0,
            ]);
        }

        return redirect()->route('admin.produk.index')->with('status', 'Produk baru berhasil ditambahkan!');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(Produk $produk) 
    {
        $produk->load('stokUkuran');
        $stok_map = $produk->stokUkuran->pluck('stok', 'ukuran');
        
        // AMBIL SEMUA KATEGORI DARI DB
        $kategoris = Kategori::all();

        return view('admin.produk.edit', compact('produk', 'stok_map', 'kategoris'));
    }

    public function update(Request $request, Produk $produk)
    {
        // NOTE: Array ini harus sinkron dengan JavaScript di View
        $apparel = ['Kaos', 'Jaket', 'Celana Panjang', 'Celana Pendek', 'Polo', 'Jersey'];

        $request->validate([
            'nama' => ['required','string','max:255'],
            'jenis' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gambar2' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gambar3' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',

            'stok_total' => ['nullable', 'integer', 'min:0', Rule::requiredIf(function () use ($request, $apparel) {
                return !in_array($request->input('jenis'), $apparel);
            })],
            'stok_ukuran' => ['nullable', 'array', Rule::requiredIf(function () use ($request, $apparel) {
                return in_array($request->input('jenis'), $apparel);
            })],
            'stok_ukuran.*' => 'nullable|integer|min:0',
        ]);

        $produk->nama = $request->nama;
        $produk->jenis = $request->jenis;
        $produk->harga = $request->harga;
        $produk->deskripsi = $request->deskripsi;

        // Update Gambar
        if ($request->hasFile('gambar')) {
            if ($produk->gambar && File::exists(public_path($produk->gambar))) { File::delete(public_path($produk->gambar)); }
            $file = $request->file('gambar');
            $fileName = time() . '_1_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $fileName);
            $produk->gambar = 'uploads/' . $fileName; 
        }
        if ($request->hasFile('gambar2')) {
            if ($produk->gambar2 && File::exists(public_path($produk->gambar2))) { File::delete(public_path($produk->gambar2)); }
            $file = $request->file('gambar2');
            $fileName = time() . '_2_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $fileName);
            $produk->gambar2 = 'uploads/' . $fileName; 
        }
        if ($request->hasFile('gambar3')) {
            if ($produk->gambar3 && File::exists(public_path($produk->gambar3))) { File::delete(public_path($produk->gambar3)); }
            $file = $request->file('gambar3');
            $fileName = time() . '_3_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $fileName);
            $produk->gambar3 = 'uploads/' . $fileName; 
        }

        $produk->save(); 

        // Update Stok
        $produk->stokUkuran()->delete(); 

        if (in_array($request->jenis, $apparel)) {
            if($request->stok_ukuran) {
                foreach ($request->stok_ukuran as $ukuran => $stok) {
                    StokUkuran::create([
                        'id_barang' => $produk->id,
                        'ukuran' => $ukuran,
                        'stok' => $stok ?? 0,
                    ]);
                }
            }
        } else {
            StokUkuran::create([
                'id_barang' => $produk->id,
                'ukuran' => 'N/A',
                'stok' => $request->stok_total ?? 0,
            ]);
        }

        return redirect()->route('admin.produk.index')->with('status', 'Produk berhasil diperbarui!');
    }

    public function destroy(Produk $produk)
    {
        try {
            $produk->stokUkuran()->delete();
            $produk->wishlist()->delete();
            $produk->ulasan()->delete(); 

            if ($produk->gambar && File::exists(public_path($produk->gambar))) { File::delete(public_path($produk->gambar)); }
            if ($produk->gambar2 && File::exists(public_path($produk->gambar2))) { File::delete(public_path($produk->gambar2)); }
            if ($produk->gambar3 && File::exists(public_path($produk->gambar3))) { File::delete(public_path($produk->gambar3)); }

            $produk->delete();

            return redirect()->route('admin.produk.index')->with('status', 'Produk berhasil dihapus.');

        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors([
                'error' => 'Gagal menghapus produk. Kemungkinan produk ini sudah pernah ada dalam transaksi.'
            ]);
        }
    }
}