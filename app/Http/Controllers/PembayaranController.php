<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Santri;
use App\Models\Wali;
use App\Models\User;
use App\Models\Kepengurusan;
use App\Models\PondokInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use PDF;
use Illuminate\Support\Facades\Log;

class PembayaranController extends Controller
{
    /**
     * Menampilkan daftar semua pembayaran (untuk Admin/Bendahara).
     * Otorisasi ditangani oleh middleware di rute.
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request) // Tambahkan Request $request di sini
    {
        // Otorisasi sudah ditangani oleh middleware CheckUserRole di rute.

        $query = Pembayaran::with('santri.user');

        // Logika Pencarian
        if ($search = $request->input('search')) {
            $query->whereHas('santri', function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', '%' . $search . '%')
                  ->orWhere('nisn', 'like', '%' . $search . '%');
            })
            ->orWhere('jenis_pembayaran', 'like', '%' . $search . '%')
            ->orWhere('status_pembayaran', 'like', '%' . $search . '%');
        }

        // Gunakan paginate() untuk mendapatkan objek Paginator
        $pembayaran = $query->orderBy('created_at', 'desc')->paginate(10); // Ubah ke $pembayaran (singular)

        return view($this->getRoleViewPrefix() . 'pembayaran.index', compact('pembayaran')); // Ubah ke $pembayaran (singular)
    }

    /**
     * Menampilkan halaman rekap pembayaran dengan filter (untuk Admin).
     * Otorisasi ditangani oleh middleware di rute.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function rekapIndex(Request $request)
    {
        // Otorisasi sudah ditangani oleh middleware CheckUserRole di rute.
        // Tidak perlu cek ulang di sini.

        $santris = Santri::orderBy('nama_lengkap')->get();

        $selectedSantriId = $request->input('santri_id');
        $selectedMonth = $request->input('month');
        $selectedYear = $request->input('year', Carbon::now()->year);

        $query = Pembayaran::with('santri');

        if ($selectedSantriId) {
            $query->where('santri_id', $selectedSantriId);
        }

        if ($selectedMonth && $selectedMonth != '') {
            $query->whereMonth('tanggal_bayar', $selectedMonth);
        }

        $query->whereYear('tanggal_bayar', $selectedYear);

        // Gunakan paginate() untuk rekap juga jika ingin pagination
        $pembayaran = $query->orderBy('tanggal_bayar', 'desc')->get(); // Ubah ke $pembayaran (singular)

        $totalPembayaran = $pembayaran->sum('jumlah_bayar'); // Ubah ke $pembayaran (singular)

        return view('admin.rekap_pembayaran.index', compact('pembayaran', 'santris', 'selectedSantriId', 'selectedMonth', 'selectedYear', 'totalPembayaran')); // Ubah ke $pembayaran (singular)
    }

    /**
     * Menampilkan form untuk membuat pembayaran baru.
     * Dapat diakses oleh Admin dan Bendahara.
     * Otorisasi ditangani oleh middleware di rute.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        // Otorisasi sudah ditangani oleh middleware CheckUserRole di rute.
        $santri = Santri::orderBy('nama_lengkap')->get();
        return view($this->getRoleViewPrefix() . 'pembayaran.create', compact('santri'));
    }

    /**
     * Menyimpan pembayaran baru ke database.
     * Otorisasi ditangani oleh middleware di rute.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'santri_id'         => 'required|exists:santri,id', // Pastikan ini 'santri' (tanpa 's')
            'jenis_pembayaran'  => 'required|string|max:255',
            'jumlah_bayar'      => 'required|numeric|min:0',
            'tanggal_bayar'     => 'required|date',
            'status_pembayaran' => 'required|string', // Tambahkan semua status yang mungkin
            'metode_pembayaran' => ['required', 'string', Rule::in(['Cash', 'Transfer'])],
            'keterangan'        => 'nullable|string|max:255',
            'bukti_pembayaran'  => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'periode'           => $request->jenis_pembayaran === 'Syahriyah' ? 'required|string' : 'nullable|string',
        ]);

        $data = $request->only([
            'santri_id',
            'jenis_pembayaran',
            'jumlah_bayar',
            'tanggal_bayar',
            'status_pembayaran',
            'metode_pembayaran',
            'periode',
            'keterangan',
        ]);

        $data['user_id'] = $user->id;

        if ($request->hasFile('bukti_pembayaran')) {
            $data['bukti_pembayaran'] = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');
        }

        Pembayaran::create($data);

        if ($user->isAdmin()) {
            return redirect()->route('admin.pembayaran.index')->with('success', 'Data pembayaran berhasil ditambahkan!');
        } else {
            return redirect()->route('bendahara.pembayaran.index')->with('success', 'Data pembayaran berhasil ditambahkan!');
        }
    }

    /**
     * Menampilkan detail pembayaran tertentu (untuk Admin/Bendahara).
     * Otorisasi ditangani oleh middleware di rute.
     *
     * @param  \App\Models\Pembayaran  $pembayaran
     * @return \Illuminate\View\View
     */
    public function show(Pembayaran $pembayaran)
    {
        // Otorisasi sudah ditangani oleh middleware CheckUserRole di rute.
        $pembayaran->load(['santri', 'santri.kelas']); // Pastikan kelas santri juga dimuat
        return view($this->getRoleViewPrefix() . 'pembayaran.show', compact('pembayaran'));
    }

    // Metode baru untuk menampilkan kwitansi (untuk screenshot/PDF)
    public function showKwitansi(Pembayaran $pembayaran)
    {
        // Otorisasi ditangani oleh middleware di rute.
        $pembayaran->load(['santri', 'santri.kelas']);
        return view('admin.pembayaran.kwitansi', compact('pembayaran'));
    }

    /**
     * Menampilkan form untuk mengedit pembayaran tertentu (untuk Admin/Bendahara).
     * Otorisasi ditangani oleh middleware di rute.
     *
     * @param  \App\Models\Pembayaran  $pembayaran
     * @return \Illuminate\View\View
     */
    public function edit(Pembayaran $pembayaran)
    {
        // Otorisasi sudah ditangani oleh middleware CheckUserRole di rute.
        $santri = Santri::orderBy('nama_lengkap')->get();
        return view($this->getRoleViewPrefix() . 'pembayaran.edit', compact('pembayaran', 'santri'));
    }

    /**
     * Memperbarui data pembayaran di database (untuk Admin/Bendahara).
     * Otorisasi ditangani oleh middleware di rute.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Pembayaran  $pembayaran
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Pembayaran $pembayaran)
    {
        $user = auth()->user();

        $request->validate([
            'santri_id'         => 'required|exists:santri,id',
            'jenis_pembayaran'  => 'required|string|max:255',
            'jumlah_bayar'      => 'required|numeric|min:0',
            'tanggal_bayar'     => 'required|date',
            'status_pembayaran' => ['required', 'string', Rule::in(['pending', 'lunas', 'terlambat', 'ditolak', 'Belum Lunas', 'Sebagian'])], // Tambahkan semua status yang mungkin
            'metode_pembayaran' => ['required', 'string', Rule::in(['Cash', 'Transfer'])],
            'keterangan'        => 'nullable|string',
            'bukti_pembayaran'  => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'periode'           => $request->jenis_pembayaran === 'Syahriyah' ? 'required|string' : 'nullable|string',
        ]);

        $data = $request->only([
            'santri_id',
            'jenis_pembayaran',
            'jumlah_bayar',
            'tanggal_bayar',
            'status_pembayaran',
            'metode_pembayaran',
            'periode',
            'keterangan',
        ]);

        if ($request->hasFile('bukti_pembayaran')) {
            if ($pembayaran->bukti_pembayaran && Storage::disk('public')->exists($pembayaran->bukti_pembayaran)) {
                Storage::disk('public')->delete($pembayaran->bukti_pembayaran);
            }
            $data['bukti_pembayaran'] = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');
        } elseif ($request->input('clear_bukti_pembayaran')) {
            if ($pembayaran->bukti_pembayaran && Storage::disk('public')->exists($pembayaran->bukti_pembayaran)) {
                Storage::disk('public')->delete($pembayaran->bukti_pembayaran);
            }
            $data['bukti_pembayaran'] = null;
        }

        $pembayaran->update($data);

        if ($user->isAdmin()) {
            return redirect()->route('admin.pembayaran.index')->with('success', 'Data pembayaran berhasil diperbarui!');
        } else {
            return redirect()->route('bendahara.pembayaran.index')->with('success', 'Data pembayaran berhasil diperbarui!');
        }
    }

    /**
     * Menghapus pembayaran dari database (untuk Admin).
     * Otorisasi ditangani oleh middleware di rute.
     *
     * @param  \App\Models\Pembayaran  $pembayaran
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Pembayaran $pembayaran)
    {
        // Otorisasi sudah ditangani oleh middleware CheckUserRole di rute.
        if ($pembayaran->bukti_pembayaran && Storage::disk('public')->exists($pembayaran->bukti_pembayaran)) {
            Storage::disk('public')->delete($pembayaran->bukti_pembayaran);
        }

        $pembayaran->delete();
        return redirect()->route('admin.pembayaran.index')->with('success', 'Data pembayaran berhasil dihapus!');
    }

    /**
     * Menampilkan halaman cek pembayaran untuk Wali Santri.
     * Otorisasi ditangani oleh middleware di rute.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function waliIndex()
    {
        $user = Auth::user();

        $wali = Wali::where('user_id', $user->id)->first();

        if (!$wali) {
            return redirect()->back()->with('error', 'Profil Wali tidak ditemukan untuk akun ini. Silakan hubungi administrator.');
        }

        $santri = Santri::where('wali_id', $wali->id)->first();

        if (!$santri) {
            return redirect()->back()->with('error', 'Data santri anak tidak ditemukan untuk akun wali ini. Pastikan NISN anak sudah terdaftar dan terhubung dengan akun wali Anda.');
        }

        $pembayaran = Pembayaran::where('santri_id', $santri->id) // Ubah ke $pembayaran (singular)
                                 ->latest('tanggal_bayar')
                                 ->get();

        return view('wali.pembayaran.index', compact('pembayaran', 'santri')); // Ubah ke $pembayaran (singular)
    }

    /**
     * Menangani upload bukti pembayaran oleh Wali Santri.
     * Otorisasi ditangani oleh middleware di rute.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id ID Pembayaran
     * @return \Illuminate\Http\RedirectResponse
     */
     public function uploadKwitansi(Request $request, Pembayaran $pembayaran)
    {
        // Pastikan hanya admin atau bendahara yang bisa mengunggah
        // Anda bisa menambahkan authorize() di sini atau di middleware
        // if (!auth()->user()->isAdmin() && !auth()->user()->isBendahara()) {
        //     abort(403, 'Unauthorized action.');
        // }

        // Validasi request
        $request->validate([
            'image' => 'required|image|mimes:png,jpg,jpeg|max:2048', // Max 2MB
        ]);

        try {
            // Simpan gambar yang diunggah ke direktori 'public/kwitansi_images'
            // Pastikan Anda telah menjalankan 'php artisan storage:link'
            $path = $request->file('image')->store('kwitansi_images', 'public');

            // Dapatkan URL publik dari gambar yang disimpan
            $url = Storage::url($path);

            // Log untuk debugging
            Log::info('Kwitansi uploaded successfully.', ['path' => $path, 'url' => $url]);

            // Kembalikan respons JSON dengan URL gambar
            return response()->json([
                'success' => true,
                'message' => 'Kwitansi berhasil diunggah.',
                'url' => $url,
            ]);

        } catch (\Exception $e) {
            // Log error jika terjadi masalah
            Log::error('Failed to upload kwitansi image: ' . $e->getMessage(), [
                'exception' => $e,
                'request_data' => $request->all(),
            ]);

            // Kembalikan respons JSON error
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengunggah gambar kwitansi: ' . $e->getMessage(),
            ], 500); // Mengembalikan status kode 500 untuk error server
        }
    }

    /**
     * Menghasilkan PDF untuk kwitansi pembayaran.
     *
     * @param  \App\Models\Pembayaran  $pembayaran
     * @return \Illuminate\Http\Response
     */
    public function cetak(Pembayaran $pembayaran)
    {
        // Otorisasi ditangani oleh middleware di rute.
        $pembayaran->load(['santri', 'santri.kelas']);
        // Pastikan model PondokInfo diimpor jika digunakan di kwitansi.blade.php
        $pondokInfo = \App\Models\PondokInfo::first(); // Ambil informasi pondok

        $pdf = PDF::loadView('admin.pembayaran.kwitansi', compact('pembayaran', 'pondokInfo'));
        return $pdf->stream('kwitansi-pembayaran-' . $pembayaran->id . '.pdf');
    }

    /**
     * Helper untuk mendapatkan prefix view berdasarkan peran pengguna.
     */
    protected function getRoleViewPrefix()
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            return 'admin.';
        } elseif ($user->isBendaharaAktif()) { // Menggunakan isBendaharaAktif()
            return 'bendahara.';
        }
        // Default atau fallback jika tidak ada peran yang cocok
        return '';
    }

    public function sendKwitansiToWhatsapp(Pembayaran $pembayaran)
    {
        try {
            // Asumsikan model Pembayaran memiliki relasi 'santri'
            // dan model Santri memiliki kolom 'no_hp'
            // Pastikan relasi 'santri' sudah didefinisikan di model Pembayaran
            $santri = $pembayaran->santri;

            if (!$santri || empty($santri->no_hp)) {
                return response()->json(['success' => false, 'message' => 'Nomor HP santri tidak ditemukan.'], 404);
            }

            // Format nomor HP ke format internasional (misal: 62812...)
            // Ganti '0' di awal dengan '62' jika ada.
            $phoneNumber = preg_replace('/^0/', '62', $santri->no_hp);

            // Dapatkan URL kwitansi yang akan dikirim.
            // Gunakan route admin.pembayaran.kwitansi karena rute ini berada di grup admin.
            // Parameter 'true' akan menghasilkan URL absolut.
            $kwitansiUrl = route('admin.pembayaran.kwitansi', $pembayaran->id, true);

            $message = "Assalamu'alaikum Warahmatullahi Wabarakatuh.\n\n";
            $message .= "Yth. Wali Santri dari *{$santri->nama_lengkap}*,\n\n";
            $message .= "Berikut adalah link kwitansi pembayaran Anda:\n";
            $message .= "{$kwitansiUrl}\n\n";
            $message .= "Mohon segera lakukan konfirmasi pembayaran. Terima kasih.\n\n";
            $message .= "Hormat kami,\nAdmin Pondok Pesantren"; // Sesuaikan dengan nama pengirim

            $encodedMessage = urlencode($message);
            $whatsappUrl = "https://wa.me/{$phoneNumber}?text={$encodedMessage}";

            return response()->json(['success' => true, 'whatsapp_url' => $whatsappUrl]);

        } catch (\Exception $e) {
            Log::error("Error sending WhatsApp for payment ID {$pembayaran->id}: " . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan saat membuat link WhatsApp: ' . $e->getMessage()], 500);
        }
    }

    
}
