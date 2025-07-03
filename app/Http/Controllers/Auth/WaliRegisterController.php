<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Santri;
use App\Models\Wali;
use App\Models\Role; // Pastikan Role diimpor

class WaliRegisterController extends Controller
{
    public function showForm()
    {
        return view('auth.register_wali');
    }

    public function submitForm(Request $request)
    {
        // 1️⃣ Validasi input form
        $validator = Validator::make($request->all(), [
            'nama_wali' => 'required|string|max:255',
            'hubungan_dengan_santri' => 'required|string|max:255',
            'no_hp_wali' => 'required|string|max:20',
            'alamat_wali' => 'nullable|string',
            'email_wali' => 'required|email|unique:users,email',
            'password_wali' => 'required|string|min:6',
            'nisn_anak' => 'required|exists:santri,nisn',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Mulai transaksi database untuk memastikan semua operasi berhasil atau tidak sama sekali
        DB::beginTransaction();

        try {
            // 2️⃣ Cari santri berdasarkan NISN
            $santri = Santri::where('nisn', $request->nisn_anak)->first();

            if (!$santri) {
                DB::rollBack();
                return redirect()->back()->with('error', 'NISN anak tidak ditemukan.')->withInput();
            }

            // Periksa wali_id di santri
            if ($santri->wali_id !== null) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Santri ini sudah terhubung dengan wali lain.')->withInput();
            }

            // Dapatkan role_id untuk 'Wali Santri' (KOREKSI NAMA ROLE DI SINI)
            $waliRoleId = Role::where('name', 'Wali Santri')->value('id');
            if (!$waliRoleId) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Role "Wali Santri" belum terdaftar. Harap hubungi administrator.')->withInput();
            }

            // 3️⃣ Buat user untuk wali
            $user = User::create([
                'name' => $request->nama_wali,
                'email' => $request->email_wali,
                'password' => Hash::make($request->password_wali),
                'role_id' => $waliRoleId, // Menggunakan role_id yang dinamis
            ]);

            // 4️⃣ Buat entri wali (di tabel 'wali' yang menyimpan detail wali)
            $wali = Wali::create([
                'user_id' => $user->id, // Hubungkan entri wali ke user yang baru dibuat
                'nama_wali' => $request->nama_wali,
                'hubungan_dengan_santri' => $request->hubungan_dengan_santri,
                'no_hp_wali' => $request->no_hp_wali,
                'alamat_wali' => $request->alamat_wali,
                'email_wali' => $request->email_wali,
            ]);

            // 5️⃣ Update user dengan entitas terkait (opsional, tapi baik untuk konsistensi)
            $user->update([
                'related_entity_type' => Wali::class,
                'related_entity_id' => $wali->id,
            ]);

            // 6️⃣ Hubungkan santri ke wali (Gunakan wali_id dan ID dari model Wali)
            $santri->update(['wali_id' => $wali->id]);

            DB::commit(); // Commit transaksi jika semua berhasil

            // 7️⃣ Login otomatis
            auth()->login($user);

            // 8️⃣ Redirect ke dashboard dengan pesan sukses
            return redirect()->route('dashboard')->with('success', 'Registrasi wali berhasil, santri berhasil ditautkan!');

        } catch (\Exception $e) {
            DB::rollBack(); // Rollback transaksi jika ada error
            // Log error untuk debugging lebih lanjut
            \Log::error('Wali registration failed: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->back()->with('error', 'Terjadi kesalahan saat registrasi: ' . $e->getMessage())->withInput();
        }
    }
}
