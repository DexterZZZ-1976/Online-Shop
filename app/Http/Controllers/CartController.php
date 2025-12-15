<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CartController extends Controller
{
    /**
     * Menampilkan Halaman Keranjang
     */
    public function index(Request $request)
    {
        // 1. Ambil Data Keranjang
        $cart = $request->session()->get('cart', []);
        
        // 2. Hitung Total
        $totalHarga = 0;
        foreach ($cart as $item) {
            if (isset($item['harga']) && isset($item['jumlah'])) {
                $totalHarga += $item['harga'] * $item['jumlah'];
            }
        }

        // Catatan: Kita TIDAK LAGI mengirim data $provinces atau $cities disini.
        // Data kota akan diambil secara real-time saat user mengetik (AJAX).
        return view('cart.index', compact('cart', 'totalHarga'));
    }

    /**
     * API untuk Mencari Kota (Autocomplete Select2)
     * Dipanggil saat user mengetik di kolom pencarian
     */
    public function getCities(Request $request)
    {
        $keyword = $request->search; // Kata kunci yang diketik user
        $formattedCities = [];

        if (empty($keyword)) {
            return response()->json([]);
        }

        try {
            $baseUrl = env('RAJAONGKIR_BASE_URL', 'https://rajaongkir.komerce.id/api/v1');
            
            // Panggil API Search Komerce
            $response = Http::withoutVerifying()->withHeaders([
                'key' => env('RAJAONGKIR_API_KEY')
            ])->get($baseUrl . '/destination/domestic-destination', [
                'search' => $keyword, // Wajib ada
                'limit'  => 20        // Batasi 20 hasil biar cepat
            ]);

            if ($response->successful()) {
                $data = $response['data'] ?? [];
                
                // Format ulang data agar sesuai dengan standar Select2
                foreach ($data as $item) {
                    $formattedCities[] = [
                        'id'   => $item['id'], // ID Kecamatan/Kota
                        'text' => $item['label'] // Nama lengkap (Misal: "Tebet, Jakarta Selatan")
                    ];
                }
            }
            
            return response()->json($formattedCities);

        } catch (\Exception $e) {
            return response()->json([], 500);
        }
    }

    /**
     * Hitung Ongkir
     */
    public function checkOngkir(Request $request)
    {
        // 1. Ambil Origin dari ENV atau Hardcode (Fallback)
        $originCityId = env('RAJAONGKIR_ORIGIN');
        if (!$originCityId) {
            $originCityId = 44507; 
        }

        // 2. Validasi Destination
        if (!$request->has('destination') || empty($request->destination)) {
            return response()->json(['error_message' => 'Kota Tujuan Kosong'], 400);
        }

        $baseUrl = env('RAJAONGKIR_BASE_URL', 'https://rajaongkir.komerce.id/api/v1');

        try {
            // Data yang akan dikirim
            $payload = [
                'origin'      => $originCityId,        
                'destination' => $request->destination, 
                'weight'      => $request->weight,
                'courier'     => $request->courier
            ];

            // 3. KIRIM REQUEST SEBAGAI FORM DATA (Perhatikan ->asForm())
            $response = Http::asForm() // <--- INI KUNCINYA!
                ->withoutVerifying()
                ->withHeaders([
                    'key' => env('RAJAONGKIR_API_KEY')
                ])
                ->post($baseUrl . '/calculate/domestic-cost', $payload);

            // Cek Error
            if ($response->failed()) {
                return response()->json([
                    'error_message' => 'Gagal request ke API Komerce',
                    'api_response' => $response->json(),
                    'sent_payload' => $payload
                ], $response->status());
            }

            $json = $response->json();
            $results = $json['data'] ?? [];

            return response()->json($results);
            
        } catch (\Exception $e) {
            return response()->json(['error_message' => $e->getMessage()], 500);
        }
    }

    // --- FUNGSI STANDAR LAINNYA (Jangan Dihapus) ---

    public function store(Request $request)
    {
        // 1. Validasi (Ubah ukuran jadi nullable jika memang boleh kosong)
        $request->validate([
            'id' => 'required', 
            'nama' => 'required', 
            'harga' => 'required', 
            'jumlah' => 'required', 
            'ukuran' => 'nullable' // Ganti 'required' jadi 'nullable' agar tidak error jika kosong
        ]);

        $cart = $request->session()->get('cart', []);

        // --- PERBAIKAN DI SINI ---
        // Gunakan md5() untuk membuat Key unik yang aman (Hanya huruf & angka, tanpa spasi/simbol)
        // Ini mengatasi masalah produk tanpa ukuran atau ukuran dengan spasi (misal "All Size")
        $key = md5($request->id . $request->ukuran);

        if(isset($cart[$key])) { 
            $cart[$key]['jumlah'] += $request->jumlah; 
        } else { 
            $cart[$key] = $request->all(); 
        }

        $request->session()->put('cart', $cart);
        
        return response()->json(['status' => 'success']);
    }

    public function count(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        return response(collect($cart)->sum('jumlah'));
    }

    public function destroy(Request $request, $key)
    {
        $cart = $request->session()->get('cart', []);
        if(isset($cart[$key])) { unset($cart[$key]); }
        $request->session()->put('cart', $cart);
        return back();
    }
}