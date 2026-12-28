<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\Wisata;
use App\Models\Wahana;
use App\Models\Fasilitas;
use App\Models\AreaCamping;
use App\Models\Tenda;
use App\Models\GaleriWisata;
use App\Models\Reservasi;
use Carbon\Carbon;

class HomeController extends Controller
{
    // Beranda pengunjung
    public function index()
    {
        $wisata = Wisata::first();
        $wahana = Wahana::all();
        $fasilitas = Fasilitas::all();
        $areaCamping = AreaCamping::all();
        $tenda = Tenda::all();
        $galeri = GaleriWisata::all();

        return view('pengunjung.home', compact(
            'wisata',
            'wahana',
            'fasilitas',
            'areaCamping',
            'tenda',
            'galeri'
        ));
    }

    // Pencarian informasi wisata
    public function pencarian(Request $request)
    {
        $request->validate([
            'keyword' => 'required|string|max:100',
        ]);

        $keyword = trim($request->keyword);

        $wahana = Wahana::where('nama_wahana', 'like', "%{$keyword}%")
            ->orWhere('deskripsi', 'like', "%{$keyword}%")
            ->get();

        $fasilitas = Fasilitas::where('nama_fasilitas', 'like', "%{$keyword}%")
            ->orWhere('deskripsi', 'like', "%{$keyword}%")
            ->get();

        $areaCamping = AreaCamping::where('nama_area', 'like', "%{$keyword}%")
            ->orWhere('deskripsi', 'like', "%{$keyword}%")
            ->get();

        $tenda = Tenda::where('nama_tenda', 'like', "%{$keyword}%")
            ->orWhere('deskripsi', 'like', "%{$keyword}%")
            ->get();

        return view('pengunjung.pencarian', compact(
            'keyword',
            'wahana',
            'fasilitas',
            'areaCamping',
            'tenda'
        ));
    }

    // Form reservasi camping
    public function createReservasi()
    {
        $tenda = Tenda::where('status', 'tersedia')->get();
        $areaCamping = AreaCamping::where('status', 'tersedia')->first();

        return view('pengunjung.reservasi', compact(
            'tenda',
            'areaCamping'
        ));
    }

    // Cek ketersediaan area camping dan tenda
    public function cekKetersediaan(Request $request)
    {
        $data = $request->validate([
            'tanggal_checkin' => 'required|date|after_or_equal:today',
            'tanggal_checkout' => 'required|date|after:tanggal_checkin',
        ], [
            'tanggal_checkin.required' => 'Tanggal check-in wajib dipilih.',
            'tanggal_checkout.required' => 'Tanggal check-out wajib dipilih.',
            'tanggal_checkout.after' => 'Tanggal check-out harus setelah check-in.',
        ]);

        $area = AreaCamping::where('status', 'tersedia')->first();

        if (!$area) {
            return response()->json([
                'success' => false,
                'message' => 'Area camping sedang tidak tersedia.',
            ]);
        }

        // Menghitung pengunjung yang sudah memesan
        $pengunjungTerpesan = Reservasi::whereIn('status', [
                'menunggu',
                'dikonfirmasi'
            ])
            ->where('tanggal_checkin', '<', $data['tanggal_checkout'])
            ->where('tanggal_checkout', '>', $data['tanggal_checkin'])
            ->sum('jumlah_pengunjung');

        $sisaKapasitas = max(
            0,
            $area->kapasitas - $pengunjungTerpesan
        );

        // Menghitung stok tenda
        $daftarTenda = Tenda::where('status', 'tersedia')->get();

        $hasilTenda = [];

        foreach ($daftarTenda as $item) {
            $tendaTerpesan = Reservasi::where('tenda_id', $item->id)
                ->whereIn('status', ['menunggu', 'dikonfirmasi'])
                ->where('tanggal_checkin', '<', $data['tanggal_checkout'])
                ->where('tanggal_checkout', '>', $data['tanggal_checkin'])
                ->sum('jumlah_tenda_sewa');

            $sisaStok = max(
                0,
                $item->jumlah_stok - $tendaTerpesan
            );

            $hasilTenda[] = [
                'id' => $item->id,
                'nama' => $item->nama_tenda,
                'harga' => $item->harga_sewa,
                'stok' => $item->jumlah_stok,
                'terpesan' => $tendaTerpesan,
                'sisa' => $sisaStok,
                'status' => $sisaStok > 0 ? 'Tersedia' : 'Habis',
            ];
        }

        return response()->json([
            'success' => true,
            'tanggal_checkin' => $data['tanggal_checkin'],
            'tanggal_checkout' => $data['tanggal_checkout'],
            'kapasitas_area' => $area->kapasitas,
            'pengunjung_terpesan' => $pengunjungTerpesan,
            'sisa_kapasitas' => $sisaKapasitas,
            'tenda' => $hasilTenda,
        ]);
    }

    // Simpan reservasi pengunjung
    public function storeReservasi(Request $request)
    {
        $data = $request->validate([
            'no_hp' => 'required|string|max:20',
            'tanggal_checkin' => 'required|date|after_or_equal:today',
            'tanggal_checkout' => 'required|date|after:tanggal_checkin',
            'jumlah_pengunjung' => 'required|integer|min:1|max:31',
            'tenda_id' => 'nullable|exists:tenda,id',
            'jumlah_tenda_sewa' => 'required|integer|min:0',
            'catatan' => 'nullable|string|max:1000',
        ], [
            'no_hp.required' => 'Nomor WhatsApp wajib diisi.',
            'tanggal_checkin.after_or_equal' => 'Tanggal check-in tidak boleh sebelum hari ini.',
            'tanggal_checkout.after' => 'Tanggal check-out harus setelah tanggal check-in.',
            'jumlah_pengunjung.min' => 'Jumlah pengunjung minimal 1 orang.',
            'jumlah_pengunjung.max' => 'Kapasitas area camping maksimal 31 orang.',
            'tenda_id.exists' => 'Jenis tenda yang dipilih tidak ditemukan.',
            'jumlah_tenda_sewa.min' => 'Jumlah tenda sewa tidak boleh kurang dari 0.',
        ]);

        if ($data['jumlah_tenda_sewa'] > 0 && empty($data['tenda_id'])) {
            return back()
                ->withErrors(['tenda_id' => 'Silakan pilih jenis tenda yang ingin disewa.'])
                ->withInput();
        }

        if ($data['jumlah_tenda_sewa'] == 0) {
            $data['tenda_id'] = null;
        }

        $checkin = Carbon::parse($data['tanggal_checkin']);
        $checkout = Carbon::parse($data['tanggal_checkout']);
        $jumlahMalam = $checkin->diffInDays($checkout);

        try {
            $reservasi = DB::transaction(function () use (
                $data,
                $jumlahMalam
            ) {
                // Periksa kapasitas area camping
                $area = AreaCamping::where('status', 'tersedia')
                    ->lockForUpdate()
                    ->first();

                if (!$area) {
                    throw new \Exception('Area camping sedang tidak tersedia.');
                }

                $jumlahTerpesan = Reservasi::whereIn('status', [
                        'menunggu',
                        'dikonfirmasi'
                    ])
                    ->where('tanggal_checkin', '<', $data['tanggal_checkout'])
                    ->where('tanggal_checkout', '>', $data['tanggal_checkin'])
                    ->sum('jumlah_pengunjung');

                $sisaKapasitas = $area->kapasitas - $jumlahTerpesan;

                if ($data['jumlah_pengunjung'] > $sisaKapasitas) {
                    throw new \Exception(
                        'Kuota area camping tidak mencukupi. Sisa kapasitas saat ini: '
                        . max(0, $sisaKapasitas) . ' orang.'
                    );
                }

                // Periksa jenis tenda dan stok
                $hargaSewa = 0;
                $tendaId = $data['tenda_id'];
                $jumlahTendaSewa = $data['jumlah_tenda_sewa'];

                if ($jumlahTendaSewa > 0) {
                    $tenda = Tenda::where('id', $tendaId)
                        ->where('status', 'tersedia')
                        ->lockForUpdate()
                        ->first();

                    if (!$tenda) {
                        throw new \Exception('Jenis tenda tidak tersedia.');
                    }

                    $tendaTerpesan = Reservasi::where('tenda_id', $tendaId)
                        ->whereIn('status', ['menunggu', 'dikonfirmasi'])
                        ->where('tanggal_checkin', '<', $data['tanggal_checkout'])
                        ->where('tanggal_checkout', '>', $data['tanggal_checkin'])
                        ->sum('jumlah_tenda_sewa');

                    $sisaStok = $tenda->jumlah_stok - $tendaTerpesan;

                    if ($jumlahTendaSewa > $sisaStok) {
                        throw new \Exception(
                            'Stok ' . $tenda->nama_tenda
                            . ' tidak mencukupi. Sisa stok: '
                            . max(0, $sisaStok) . ' tenda.'
                        );
                    }

                    $hargaSewa = $tenda->harga_sewa;
                }

                // Hitung total biaya
                $hargaCamping = $area->harga_per_orang;

                $totalCamping = $data['jumlah_pengunjung']
                    * $hargaCamping
                    * $jumlahMalam;

                $totalSewaTenda = $jumlahTendaSewa
                    * $hargaSewa
                    * $jumlahMalam;

                $totalBiaya = $totalCamping + $totalSewaTenda;

                // Buat kode reservasi
                do {
                    $kodeReservasi = 'TRS-' . Str::upper(Str::random(6));
                } while (Reservasi::where('kode_reservasi', $kodeReservasi)->exists());

                // Simpan reservasi
                return Reservasi::create([
                    'user_id' => auth()->id(),
                    'kode_reservasi' => $kodeReservasi,
                    'nama_pengunjung' => auth()->user()->name,
                    'no_hp' => $data['no_hp'],
                    'tanggal_checkin' => $data['tanggal_checkin'],
                    'tanggal_checkout' => $data['tanggal_checkout'],
                    'jumlah_pengunjung' => $data['jumlah_pengunjung'],
                    'jumlah_tenda' => $jumlahTendaSewa,
                    'tenda_id' => $tendaId,
                    'jumlah_tenda_sewa' => $jumlahTendaSewa,
                    'total_biaya' => $totalBiaya,
                    'catatan' => $data['catatan'] ?? null,
                    'status' => 'menunggu',
                ]);
            });

        } catch (\Exception $e) {
            return back()
                ->withErrors(['reservasi' => $e->getMessage()])
                ->withInput();
        }

        return redirect()
            ->route('reservasi.create')
            ->with(
                'success',
                'Reservasi berhasil dikirim! Kode reservasi Anda: '
                . $reservasi->kode_reservasi
                . '. Total biaya: Rp'
                . number_format($reservasi->total_biaya, 0, ',', '.')
            );
    }

    // Halaman cek reservasi
    public function cekReservasi()
    {
        return view('pengunjung.cek-reservasi');
    }

    // Menampilkan hasil cek reservasi
    public function hasilReservasi(Request $request)
    {
        $request->merge([
            'kode_reservasi' => strtoupper(trim($request->kode_reservasi)),
        ]);

        $data = $request->validate([
            'kode_reservasi' => 'required|string|exists:reservasi,kode_reservasi',
        ], [
            'kode_reservasi.required' => 'Kode reservasi wajib diisi.',
            'kode_reservasi.exists' => 'Kode reservasi tidak ditemukan. Periksa kembali kode Anda.',
        ]);

        $reservasi = Reservasi::where('kode_reservasi', $data['kode_reservasi'])
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('pengunjung.hasil-reservasi', compact('reservasi'));
    }
}
