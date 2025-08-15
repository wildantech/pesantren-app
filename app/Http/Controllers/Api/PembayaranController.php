<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Santri;
use App\Models\Wali;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log; // Untuk logging error

class PembayaranController extends Controller
{
    /**
     * Menampilkan riwayat pembayaran untuk santri yang terkait dengan akun wali yang sedang login.
     * Rute: GET /api/wali/pembayaran
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function waliIndex(Request $request)
    {
        $user = Auth::user();

        // Pastikan pengguna adalah Wali Santri
        if (!$user || !$user->hasRole('Wali Santri')) {
            return response()->json(['message' => 'Unauthorized. Only Wali Santri can access this resource.'], 403);
        }

        $wali = Wali::where('user_id', $user->id)->first();

        if (!$wali) {
            return response()->json(['message' => 'Profil Wali tidak ditemukan untuk akun ini. Silakan hubungi administrator.'], 404);
        }

        $santri = Santri::where('wali_id', $wali->id)->first();

        if (!$santri) {
            return response()->json(['message' => 'Data santri anak tidak ditemukan untuk akun wali ini. Pastikan NISN anak sudah terdaftar dan terhubung dengan akun wali Anda.'], 404);
        }

        // Mengambil pembayaran untuk santri yang terkait, dengan memuat relasi santri
        $pembayaran = Pembayaran::where('santri_id', $santri->id)
                                 ->with('santri') // Memuat relasi santri jika dibutuhkan di respons
                                 ->latest('tanggal_bayar')
                                 ->get();

        return response()->json($pembayaran);
    }

    /**
     * Mengunggah bukti pembayaran (gambar kwitansi) untuk pembayaran tertentu.
     * Rute: POST /api/wali/pembayaran/{id}/upload-kwitansi
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Pembayaran  $pembayaran
     * @return \Illuminate\Http\JsonResponse
     */
    public function uploadKwitansi(Request $request, Pembayaran $pembayaran)
    {
        // Validasi request
        $request->validate([
            'image' => 'required|image|mimes:png,jpg,jpeg|max:2048', // Max 2MB
        ]);

        try {
            // Pastikan pembayaran ini terkait dengan santri dari wali yang sedang login
            // Ini adalah lapisan keamanan tambahan
            $user = Auth::user();
            $wali = Wali::where('user_id', $user->id)->first();
            if (!$wali || $pembayaran->santri->wali_id !== $wali->id) {
                return response()->json(['message' => 'Unauthorized. This payment is not associated with your child.'], 403);
            }

            // Hapus bukti pembayaran lama jika ada
            if ($pembayaran->bukti_pembayaran && Storage::disk('public')->exists($pembayaran->bukti_pembayaran)) {
                Storage::disk('public')->delete($pembayaran->bukti_pembayaran);
            }

            // Simpan gambar yang diunggah ke direktori 'public/bukti_pembayaran'
            // Pastikan Anda telah menjalankan 'php artisan storage:link'
            $path = $request->file('image')->store('bukti_pembayaran', 'public');

            // Perbarui kolom bukti_pembayaran di model Pembayaran
            $pembayaran->bukti_pembayaran = $path;
            $pembayaran->save();

            // Dapatkan URL publik dari gambar yang disimpan
            $url = Storage::url($path);

            Log::info('Kwitansi uploaded successfully.', ['path' => $path, 'url' => $url, 'pembayaran_id' => $pembayaran->id]);

            return response()->json([
                'success' => true,
                'message' => 'Kwitansi berhasil diunggah.',
                'url' => $url,
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to upload kwitansi image for payment ID ' . $pembayaran->id . ': ' . $e->getMessage(), [
                'exception' => $e,
                'request_data' => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengunggah gambar kwitansi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Menghasilkan URL WhatsApp yang dapat digunakan untuk mengirimkan link kwitansi pembayaran kepada wali santri.
     * Rute: GET /api/wali/pembayaran/{id}/whatsapp-link
     *
     * @param  \App\Models\Pembayaran  $pembayaran
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendKwitansiToWhatsapp(Pembayaran $pembayaran)
    {
        try {
            // Pastikan pembayaran ini terkait dengan santri dari wali yang sedang login
            // Ini adalah lapisan keamanan tambahan
            $user = Auth::user();
            $wali = Wali::where('user_id', $user->id)->first();
            if (!$wali || $pembayaran->santri->wali_id !== $wali->id) {
                return response()->json(['message' => 'Unauthorized. This payment is not associated with your child.'], 403);
            }
            
            // Asumsikan model Pembayaran memiliki relasi 'santri'
            // dan model Santri memiliki kolom 'no_hp'
            $santri = $pembayaran->santri;

            if (!$santri || empty($santri->no_hp)) {
                return response()->json(['success' => false, 'message' => 'Nomor HP santri tidak ditemukan.'], 404);
            }

            // Format nomor HP ke format internasional (misal: 62812...)
            $phoneNumber = preg_replace('/^0/', '62', $santri->no_hp);

            // Dapatkan URL kwitansi yang akan dikirim.
            // Gunakan route yang sesuai untuk API (jika ada rute API untuk melihat kwitansi)
            // Jika tidak ada rute API khusus untuk melihat kwitansi, Anda bisa mengarahkan ke URL gambar bukti pembayaran langsung
            // atau membuat rute khusus untuk melihat kwitansi dalam format API.
            // Untuk sementara, saya akan menggunakan URL publik dari bukti pembayaran jika ada.
            $kwitansiUrl = $pembayaran->bukti_pembayaran ? Storage::url($pembayaran->bukti_pembayaran) : null;

            if (!$kwitansiUrl) {
                return response()->json(['success' => false, 'message' => 'Bukti pembayaran belum diunggah untuk kwitansi ini.'], 404);
            }
            
            // Pastikan URL kwitansi adalah URL absolut
            $kwitansiUrl = url($kwitansiUrl); // Menggunakan helper url() untuk mendapatkan URL absolut

            $message = "Assalamu'alaikum Warahmatullahi Wabarakatuh.\n\n";
            $message .= "Yth. Wali Santri dari *{$santri->nama_lengkap}*,\n\n";
            $message .= "Berikut adalah link bukti pembayaran Anda:\n"; // Mengubah teks karena ini link ke bukti, bukan PDF kwitansi
            $message .= "{$kwitansiUrl}\n\n";
            $message .= "Mohon segera lakukan konfirmasi pembayaran. Terima kasih.\n\n";
            $message .= "Hormat kami,\nAdmin Pondok Pesantren";

            $encodedMessage = urlencode($message);
            $whatsappUrl = "https://wa.me/{$phoneNumber}?text={$encodedMessage}";

            return response()->json(['success' => true, 'whatsapp_url' => $whatsappUrl]);

        } catch (\Exception $e) {
            Log::error("Error sending WhatsApp for payment ID {$pembayaran->id}: " . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan saat membuat link WhatsApp: ' . $e->getMessage()], 500);
        }
    }

    // Metode resource lainnya (index, store, show, update, destroy) dibiarkan kosong
    // atau dapat diimplementasikan jika diperlukan untuk API umum,
    // tetapi tidak relevan dengan fokus Wali Santri saat ini.
    public function index() {}
    public function store(Request $request) {}
    public function show(string $id) {}
    public function update(Request $request, string $id) {}
    public function destroy(string $id) {}
}

