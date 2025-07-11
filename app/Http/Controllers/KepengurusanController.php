<?php

namespace App\Http\Controllers;

use App\Models\Kepengurusan;
use App\Models\Santri; // Pastikan model Santri sudah ada
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB; // Untuk transaksi database

class KepengurusanController extends Controller
{
    /**
     * Menampilkan daftar semua pengurus.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $kepengurusan = Kepengurusan::with('santri')->latest()->paginate(10);
        return view('admin.kepengurusan.index', compact('kepengurusan'));
    }

    /**
     * Menampilkan form untuk menambah pengurus baru.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        // Ambil semua santri yang belum menjadi pengurus aktif di jabatan apapun
        // Atau, jika santri sudah menjadi pengurus tapi is_active = false, mereka bisa dipilih lagi
        $santriAvailable = Santri::whereDoesntHave('kepengurusan', function ($query) {
            $query->where('is_active', true);
        })->get();

        // Atau, jika Anda ingin semua santri bisa dipilih dan nanti logic is_active yang mengatur
        $santriAll = Santri::all();


        $divisiOptions = ['putra', 'putri'];
        $jabatanOptions = ['bendahara', 'sekretaris', 'keamanan', 'kebersihan', 'dapur', 'takmir'];

        return view('admin.kepengurusan.create', compact('santriAll', 'divisiOptions', 'jabatanOptions'));
    }

    /**
     * Menyimpan pengurus baru ke database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santri,id',
            'divisi' => ['required', Rule::in(['putra', 'putri'])],
            'jabatan' => ['required', Rule::in(['bendahara', 'sekretaris', 'keamanan', 'kebersihan', 'dapur', 'takmir'])],
            'masa_jabatan_mulai' => 'nullable|date',
            'masa_jabatan_selesai' => 'nullable|date|after_or_equal:masa_jabatan_mulai',
            'is_active' => 'boolean',
        ]);

        DB::transaction(function () use ($request) {
            $data = $request->all();
            $data['is_active'] = $request->has('is_active'); // Pastikan boolean

            // Jika pengurus baru diatur sebagai aktif, nonaktifkan pengurus lama
            if ($data['is_active']) {
                Kepengurusan::where('divisi', $data['divisi'])
                            ->where('jabatan', $data['jabatan'])
                            ->where('is_active', true)
                            ->update(['is_active' => false]);
            }

            Kepengurusan::create($data);
        });

        return redirect()->route('admin.kepengurusan.index')->with('success', 'Pengurus berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail pengurus.
     *
     * @param  \App\Models\Kepengurusan  $kepengurusan
     * @return \Illuminate\View\View
     */
    public function show(Kepengurusan $kepengurusan)
    {
        $kepengurusan->load('santri');
        return view('admin.kepengurusan.show', compact('kepengurusan'));
    }

    /**
     * Menampilkan form untuk mengedit pengurus.
     *
     * @param  \App\Models\Kepengurusan  $kepengurusan
     * @return \Illuminate\View\View
     */
     public function edit(Kepengurusan $kepengurusan)
    {
        $santri = Santri::all(); // Pastikan baris ini ada
        $jabatans = ['takmir', 'kebersihan', 'dapur', 'keamanan', 'bendahara', 'sekretaris'];
        $divisis = ['putra', 'putri'];
        return view('admin.kepengurusan.edit', compact('kepengurusan', 'santri', 'jabatans', 'divisis'));
    }
    /**
     * Memperbarui data pengurus di database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Kepengurusan  $kepengurusan
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Kepengurusan $kepengurusan)
    {
        $request->validate([
            'santri_id' => 'required|exists:santri,id',
            'divisi' => ['required', Rule::in(['putra', 'putri'])],
            'jabatan' => ['required', Rule::in(['bendahara', 'sekretaris', 'keamanan', 'kebersihan', 'dapur', 'takmir'])],
            'masa_jabatan_mulai' => 'nullable|date',
            'masa_jabatan_selesai' => 'nullable|date|after_or_equal:masa_jabatan_mulai',
            'is_active' => 'boolean',
        ]);

        DB::transaction(function () use ($request, $kepengurusan) {
            $data = $request->all();
            $data['is_active'] = $request->has('is_active');

            // Jika pengurus yang diedit diatur sebagai aktif, nonaktifkan pengurus lama lainnya
            if ($data['is_active']) {
                Kepengurusan::where('divisi', $data['divisi'])
                            ->where('jabatan', $data['jabatan'])
                            ->where('is_active', true)
                            ->where('id', '!=', $kepengurusan->id) // Kecuali pengurus yang sedang diedit
                            ->update(['is_active' => false]);
            }

            $kepengurusan->update($data);
        });

        return redirect()->route('admin.kepengurusan.index')->with('success', 'Pengurus berhasil diperbarui!');
    }

    /**
     * Menghapus pengurus dari database.
     *
     * @param  \App\Models\Kepengurusan  $kepengurusan
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Kepengurusan $kepengurusan)
    {
        $kepengurusan->delete();
        return redirect()->route('admin.kepengurusan.index')->with('success', 'Pengurus berhasil dihapus!');
    }
}
