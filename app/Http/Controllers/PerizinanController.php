<?php

namespace App\Http\Controllers;

use App\Models\Perizinan;
use App\Models\Santri;
use App\Models\Ustadz; // Pastikan ini diimpor jika digunakan
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon; // Penting: Pastikan ini diimpor!

class PerizinanController extends Controller
{
    /**
     * Display a listing of the resource (for Admin).
     */
    public function index()
    {
        $perizinan = Perizinan::with(['santri'])->latest()->paginate(10);
        return view('admin.perizinan.index', compact('perizinan'));
    }

    /**
     * Show the form for creating a new resource (for Admin).
     */
    public function create()
    {
        $santri = Santri::all();
        return view('admin.perizinan.create', compact('santri'));
    }

    /**
     * Store a newly created resource in storage (for Admin).
     */
    public function store(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santri,id',
            'tanggal_pengajuan' => 'required|date',
            'tanggal_mulai_izin' => 'required|date',
            'tanggal_selesai_izin' => 'required|date|after_or_equal:tanggal_mulai_izin',
            'jenis_izin' => 'required|string|max:255',
            'alasan_izin' => 'required|string|max:1000',
            'status_persetujuan' => 'required|in:Menunggu Persetujuan,Disetujui,Ditolak',
            'catatan_admin' => 'nullable|string|max:1000',
        ]);

        Perizinan::create($request->all());

        return redirect()->route('admin.perizinan.index')->with('success', 'Perizinan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource (for Admin).
     */
    public function show(Perizinan $perizinan)
    {
        $perizinan->load('santri');
        return view('admin.perizinan.show', compact('perizinan'));
    }

    /**
     * Show the form for editing the specified resource (for Admin).
     */
    public function edit(Perizinan $perizinan)
    {
        $santri = Santri::all();
        return view('admin.perizinan.edit', compact('perizinan', 'santri'));
    }

    /**
     * Update the specified resource in storage (for Admin).
     */
    public function update(Request $request, Perizinan $perizinan)
    {
        $request->validate([
            'santri_id' => 'required|exists:santri,id',
            'tanggal_pengajuan' => 'required|date',
            'tanggal_mulai_izin' => 'required|date',
            'tanggal_selesai_izin' => 'required|date|after_or_equal:tanggal_mulai_izin',
            'jenis_izin' => 'required|string|max:255',
            'alasan_izin' => 'required|string|max:1000',
            'status_persetujuan' => 'required|in:Menunggu Persetujuan,Disetujui,Ditolak',
            'catatan_admin' => 'nullable|string|max:1000',
        ]);

        $perizinan->update($request->all());

        return redirect()->route('admin.perizinan.index')->with('success', 'Perizinan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage (for Admin).
     */
    public function destroy(Perizinan $perizinan)
    {
        $perizinan->delete();
        return redirect()->route('admin.perizinan.index')->with('success', 'Perizinan berhasil dihapus!');
    }

    /**
     * Menampilkan daftar perizinan yang perlu ditinjau oleh Ustadz.
     */
    public function ustadzIndex()
    {
        $perizinan = Perizinan::with('santri')
                                ->where('status_persetujuan', 'Menunggu Persetujuan')
                                ->orderBy('tanggal_pengajuan', 'asc')
                                ->get();

        return view('ustadz.perizinan.index', compact('perizinan'));
    }

    /**
     * Mengubah status perizinan oleh Ustadz.
     */
    public function setStatusUstadz(Request $request, Perizinan $perizinan)
    {
        $request->validate([
            'status_persetujuan' => 'required|in:Disetujui,Ditolak',
            'catatan_ustadz' => 'nullable|string|max:1000',
        ]);

        $perizinan->update([
            'status_persetujuan' => $request->status_persetujuan,
            'catatan_ustadz' => $request->catatan_ustadz,
        ]);

        return redirect()->route('ustadz.perizinan.index')->with('success', 'Status perizinan berhasil diperbarui.');
    }

    /**
     * Menampilkan daftar perizinan untuk Wali Santri.
     */
    public function waliIndex()
    {
        $user = Auth::user();
        $santri = Santri::where('user_id', $user->id)->first(); // Asumsi 1 wali = 1 santri

        if (!$santri) {
            return redirect()->back()->with('error', 'Data santri anak tidak ditemukan.');
        }

        $perizinan = Perizinan::where('santri_id', $santri->id)
                                ->orderBy('tanggal_pengajuan', 'desc')
                                ->get();

        // Ambil data perizinan terakhir untuk form pengajuan
        $perizinanTerakhir = $perizinan->first();

        // Jika Anda ingin menggunakan satu view untuk menampilkan dan mengajukan
        return view('wali.perizinan.index', compact('perizinan', 'santri', 'perizinanTerakhir'));
    }

    /**
     * Menyimpan pengajuan perizinan dari Wali Santri.
     */
    public function storeWaliPerizinan(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santri,id',
            'jenis_izin' => 'required|string|max:255',
            'alasan_izin' => 'required|string|max:1000',
            // Pastikan input tanggal ini ada di form HTML Anda
            'tanggal_mulai_izin' => 'required|date',
            'tanggal_selesai_izin' => 'required|date|after_or_equal:tanggal_mulai_izin',
        ]);

        Perizinan::create([
            'santri_id' => $request->santri_id,
            'tanggal_pengajuan' => Carbon::now(), // INI BARIS KRUSIAL YANG HARUS ADA!
            'tanggal_mulai_izin' => $request->tanggal_mulai_izin,
            'tanggal_selesai_izin' => $request->tanggal_selesai_izin,
            'jenis_izin' => $request->jenis_izin,
            'alasan_izin' => $request->alasan_izin,
            'status_persetujuan' => 'Menunggu Persetujuan', // Default status
        ]);

        return redirect()->back()->with('success', 'Pengajuan izin berhasil dikirim! Menunggu persetujuan.');
    }
}
