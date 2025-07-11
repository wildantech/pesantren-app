@extends('layouts.tailwind') {{-- Menggunakan layout Tailwind --}}

@section('title', 'Cetak Kwitansi Pembayaran') {{-- Tambahkan title --}}

@section('content')
{{-- Kontainer utama untuk centering dan responsive --}}
<div class="flex flex-col items-center justify-center min-h-screen bg-gray-100 p-4 print:p-0 print:min-h-0">

    {{-- Area Kwitansi --}}
    <div id="kwitansiArea" class="kwitansi-wrapper relative w-[360px] mx-auto p-5 pb-16 bg-white rounded-xl shadow-md font-sans text-gray-800 min-h-[640px] overflow-hidden print:w-[360px] print:p-5 print:pb-16 print:min-h-0 print:shadow-none print:rounded-none">
        {{-- Watermark --}}
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[320px] h-[320px] bg-contain bg-no-repeat opacity-10" style="background-image: url('{{ asset('images/kwitansi.png') }}'); z-index: 0;"></div>

        {{-- Konten Kwitansi --}}
        <div class="relative z-10">
            <div class="text-center font-bold text-lg mb-1">Bukti Pembayaran</div>
            <div class="text-center text-sm mb-5">Pondok Pesantren Fathul Huda</div>

            <div class="flex justify-between text-sm mb-2"><span>Tanggal</span><span>{{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d M Y') }}</span></div>
            <div class="flex justify-between text-sm mb-2"><span>Nomor Kwitansi</span><span>{{ $pembayaran->id }}</span></div>

            <div class="border-t border-dashed border-gray-400 my-3"></div>

            <div class="flex justify-between text-sm mb-2"><span>Telah diterima dari</span><span>{{ $pembayaran->santri->nama_lengkap }}</span></div>
            <div class="flex justify-between text-sm mb-2"><span>Jenis Pembayaran</span><span>{{ $pembayaran->jenis_pembayaran }}</span></div>
            <div class="flex justify-between text-sm mb-2"><span>Keterangan</span><span>{{ $pembayaran->keterangan }}</span></div>
            <div class="flex justify-between text-sm mb-2"><span>Jumlah</span><span>Rp{{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</span></div>
            <div class="flex justify-between text-sm italic mb-2"><span>Terbilang:</span><span><em>{{ \App\Helpers\Terbilang::rupiah($pembayaran->jumlah_bayar) }} Rupiah</em></span></div>

            <div class="border-t border-dashed border-gray-400 my-3"></div>

            <div class="flex justify-between font-bold text-base text-blue-800 mt-2">
                <span>Total</span>
                <span>Rp{{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</span>
            </div>

            <div class="text-center mt-16 text-sm">
                Sleman, {{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->addDay()->format('d M Y') }}<br>
                <strong class="block mt-1">TTD Bendahara</strong>
            </div>
        </div>
    </div>

    {{-- Area Tombol --}}
    <div class="btn-area text-center mt-6 flex flex-col sm:flex-row gap-4 print:hidden">
        <button onclick="downloadImage()" class="px-5 py-2 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 transition">Simpan Kwitansi</button>
        <button type="button" onclick="kirimKeSantri()" class="px-5 py-2 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition">Kirim ke Santri</button>
        <button onclick="window.print()" class="px-5 py-2 bg-gray-600 text-white font-semibold rounded-lg hover:bg-gray-700 transition">Cetak Kwitansi</button>
        <a href="{{ route('admin.pembayaran.index') }}" class="px-5 py-2 bg-gray-400 text-white font-semibold rounded-lg hover:bg-gray-500 transition">Kembali</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script>
    // Fungsi untuk mengunduh kwitansi sebagai gambar
    function downloadImage() {
        const el = document.getElementById('kwitansiArea');
        html2canvas(el, { scale: 2, useCORS: true }).then(canvas => {
            const link = document.createElement('a');
            link.download = 'kwitansi-pembayaran-{{ $pembayaran->id }}.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
        }).catch(err => {
            alert('Gagal mengunduh gambar. Pastikan gambar watermark dapat diakses atau coba lagi.');
            console.error('Error during html2canvas:', err);
        });
    }

    // Fungsi untuk mengirim kwitansi ke santri via WhatsApp
    function kirimKeSantri() {
        const el = document.getElementById('kwitansiArea');

        html2canvas(el, { scale: 2, useCORS: true }).then(canvas => {
            canvas.toBlob(function(blob) {
                const formData = new FormData();
                formData.append('image', blob, 'kwitansi-{{ $pembayaran->id }}.png');

                // Upload gambar ke server
                fetch('{{ route('upload.kwitansi', $pembayaran->id) }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                }).then(res => {
                    if (!res.ok) {
                        return res.json().then(errorData => { throw new Error(errorData.message || 'Gagal mengunggah gambar kwitansi.'); });
                    }
                    return res.json();
                }).then(data => {
                    // Setelah upload sukses, kirim ke WhatsApp
                    const nomorHP = '{{ preg_replace("/[^0-9]/", "", $pembayaran->santri->no_hp_santri ?? "628123456789") }}'; // Pastikan format 62xxx
                    const pesan = encodeURIComponent(`*Assalamualaikum,*%0AIni adalah bukti pembayaran atas nama *{{ $pembayaran->santri->nama_lengkap }}* untuk *{{ $pembayaran->jenis_pembayaran }}* sebesar *Rp{{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}*.%0A%0ATanggal: {{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d M Y') }}%0ANomor Kwitansi: {{ $pembayaran->id }}%0A%0ASilakan lihat gambar kwitansi terlampir atau klik tautan berikut:%0A${data.url}%0A%0ATerima kasih.`);
                    
                    window.open(`https://wa.me/${nomorHP}?text=${pesan}`, '_blank');
                }).catch(err => {
                    alert('Gagal mengirim kwitansi: ' + err.message);
                    console.error('Error in kirimKeSantri:', err);
                });
            }, 'image/png');
        }).catch(err => {
            alert('Gagal membuat gambar kwitansi. Pastikan gambar watermark dapat diakses atau coba lagi.');
            console.error('Error during html2canvas for WhatsApp:', err);
        });
    }
</script>
@endsection