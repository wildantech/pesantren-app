<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\Santri;
use App\Models\Wali;
use App\Models\Role;

class WaliRegisterController extends Controller
{
    public function showForm()
    {
        return view('auth.register_wali');
    }

    public function submitForm(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'nama_wali' => 'required|string|max:255',
            'hubungan_dengan_santri' => 'required|string|max:255',
            'no_hp_wali' => 'required|string|max:20|unique:walis,no_hp_wali',
            'alamat_wali' => 'nullable|string|max:500',
            'email_wali' => 'required|email|max:255|unique:walis,email_wali|unique:users,email',
            'password_wali' => 'required|string|min:6|confirmed',
            'nisn_anak' => 'required|string|exists:santri,nisn',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            $santri = Santri::where('nisn', $request->nisn_anak)->first();

            if (!$santri) {
                DB::rollBack();
                return redirect()->back()->with('error', 'NISN anak tidak ditemukan.')->withInput();
            }

            if ($santri->wali_id !== null) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Santri ini sudah terhubung dengan wali lain.')->withInput();
            }

            $waliRoleId = Role::where('name', 'Wali Santri')->value('id');

            if (!$waliRoleId) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Role "Wali Santri" belum tersedia.')->withInput();
            }

            $user = User::create([
                'name' => $request->nama_wali,
                'email' => $request->email_wali,
                'password' => Hash::make($request->password_wali),
                'role_id' => $waliRoleId,
            ]);

            $wali = Wali::create([
                'user_id' => $user->id,
                'nama_wali' => $request->nama_wali,
                'hubungan_dengan_santri' => $request->hubungan_dengan_santri,
                'no_hp_wali' => $request->no_hp_wali,
                'alamat_wali' => $request->alamat_wali,
                'email_wali' => $request->email_wali,
            ]);

            // Hubungkan santri dengan wali
            $santri->update(['wali_id' => $wali->id]);

            // Optional: update entitas terkait di user
            $user->update([
                'related_entity_type' => Wali::class,
                'related_entity_id' => $wali->id,
            ]);

            DB::commit();

            Auth::login($user);

            return redirect()->route('dashboard')->with('success', 'Registrasi berhasil dan santri berhasil ditautkan.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Wali registration failed: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->back()->with('error', 'Terjadi kesalahan saat registrasi: ' . $e->getMessage())->withInput();
        }
    }
}