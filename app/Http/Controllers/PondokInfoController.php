<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PondokInfo; // Import model PondokInfo
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Untuk upload/hapus gambar

class PondokInfoController extends Controller
{
    /**
     * Menampilkan form untuk mengedit informasi pondok.
     * Akan membuat record baru jika belum ada.
     *
     * @return \Illuminate\View\View
     */
    public function edit()
    {
        // Ambil informasi pondok pertama, atau buat jika belum ada
        $pondokInfo = PondokInfo::firstOrCreate([]);
        return view('admin.pondok_info.edit', compact('pondokInfo'));
    }

    /**
     * Memperbarui informasi pondok di database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $request->validate([
            'nama_pondok' => 'nullable|string|max:255',
            'alamat' => 'nullable|string|max:255',
            'telepon' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'deskripsi_singkat' => 'nullable|string', // CKEditor akan mengirim HTML
            'visi' => 'nullable|string', // CKEditor akan mengirim HTML
            'misi' => 'nullable|string', // CKEditor akan mengirim HTML
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Max 2MB
        ]);

        $pondokInfo = PondokInfo::firstOrCreate([]);
        $data = $request->all();

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Hapus logo lama jika ada
            if ($pondokInfo->logo) {
                Storage::disk('public')->delete($pondokInfo->logo);
            }
            $logoName = time().'.'.$request->logo->extension();
            $request->logo->storeAs('public/pondok_logos', $logoName);
            $data['logo'] = 'pondok_logos/' . $logoName; // Simpan path relatif
        } else {
            // Jika tidak ada logo baru diupload, dan ada logo lama, pertahankan logo lama
            // Jika tidak ada logo baru dan tidak ada logo lama, biarkan null
            if (!isset($data['logo']) && $pondokInfo->logo) {
                $data['logo'] = $pondokInfo->logo;
            }
        }

        $pondokInfo->update($data);

        return redirect()->route('admin.pondok_info.edit')->with('success', 'Informasi pondok berhasil diperbarui!');
    }
}
