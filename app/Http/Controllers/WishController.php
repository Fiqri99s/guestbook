<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Intervention\Image\Facades\Image;

class WishController extends Controller
{
    // Menampilkan halaman buku tamu di HP
    public function index()
    {
        return view('wishes.index');
    }

    // Memproses input ucapan dan selfie dari tamu
  public function store(Request $request)
{
    $request->validate([
        'nama_tamu'   => 'required|string|max:255',
        'kesan_pesan' => 'required|string',
        'foto'        => 'required|image|mimes:jpeg,png,jpg|max:20480', 
    ]);

    try {
        $file = $request->file('foto');
        
        // 1. STRATEGI BARU: Simpan dulu file aslinya ke storage agar menjadi file gambar (.jpg/.png) sah
        // Ini menghindari error format (tmp) karena Laravel yang menghandle pemindahan filenya duluan
        $path = $file->store('wishes', 'public');

        // 2. Ambil path absolut dari file gambar yang BARU SAJA disimpan tadi
        $absolutePath = storage_path('app/public/' . $path);

        // 3. Baru panggil Intervention Image untuk membaca file gambar nyata tersebut
        $img = Image::make($absolutePath);
        
        // Koreksi rotasi otomatis kamera HP tamu agar tidak miring di TV
        $img->orientate();
        
        // Simpan ulang gambar yang sudah rapi posisinya
        $img->save($absolutePath); 

        // 4. Masukkan data aman ke Database
        DB::table('wishes')->insert([
            'nama_tamu'   => $request->nama_tamu,
            'kesan_pesan' => $request->kesan_pesan,
            'foto_path'   => $path,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return redirect()->back()->with('success', 'Ucapan & foto selfie kamu berhasil dikirim ke layar utama! 🎉');

    } catch (\Exception $e) {
        // Jika ada kendala, tangkap pesan error aslinya
        return redirect()->back()->with('error', 'Gagal memproses data: ' . $e->getMessage());
    }
}

    // Menampilkan halaman utama TV Gedung (Floating Photo Cluster)
    public function monitor()
    {
        return view('wishes.monitor');
    }

    // API Penyuplai data real-time ke layar TV (Mengambil 50 ucapan terbaru)
    public function getLatestWishes()
    {
        $wishes = DB::table('wishes')
            ->orderBy('id', 'desc') // Wajib desc agar kiriman terbaru langsung muncul paling depan
            ->limit(50)
            ->get()
            ->map(function($wish) {
                return [
                    'id'         => $wish->id,
                    'nama'       => $wish->nama_tamu,
                    'pesan'      => $wish->kesan_pesan,
                    'photo_url'  => asset('storage/' . $wish->foto_path),
                    'time'       => $wish->created_at ? date('H:i', strtotime($wish->created_at)) : now()->format('H:i')
                ];
            });

        return response()->json($wishes);
    }
}