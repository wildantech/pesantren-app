@extends('layouts.app')

@section('head')
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
@endsection

@section('content')
<style>
    .kwitansi-wrapper {
        width: 360px;
        margin: 20px auto;
        padding: 20px 20px 60px;
        background: #ffffff;
        border-radius: 12px;
        font-family: Arial, sans-serif;
        position: relative;
        min-height: 640px;
        box-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
    }

    .kwitansi-wrapper::before {
        content: "";
        position: absolute;
        top: 50%;
        left: 50%;
        width: 320px;
        height: 320px;
        transform: translate(-50%, -50%);
        background-image: url('{{ asset('images/kwitansi.png') }}');
        background-size: contain;
        background-repeat: no-repeat;
        opacity: 0.12; /* bisa disesuaikan */
        z-index: 0;
    }

    .kwitansi-wrapper * {
        position: relative;
        z-index: 1;
    }

    .title {
        text-align: center;
        font-weight: bold;
        font-size: 18px;
    }

    .subtitle {
        text-align: center;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .info {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .dashed-line {
        border-top: 1px dashed #999;
        margin: 12px 0;
    }

    .total {
        font-weight: bold;
        font-size: 16px;
        color: #004080;
        display: flex;
        justify-content: space-between;
        margin-top: 10px;
    }

    .footer {
        text-align: center;
        margin-top: 60px;
        font-size: 13px;
    }

    .btn-area {
        text-align: center;
        margin-top: 24px;
    }

    .btn-area .btn {
        margin: 4px;
    }
</style>

<div id="kwitansiArea" class="kwitansi-wrapper">
    <div class="title">Bukti Pembayaran</div>
    <div class="subtitle">Pondok Pesantren Fathul Huda</div>

    <div class="info"><span>Tanggal</span><span>{{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d M Y') }}</span></div>
    <div class="info"><span>Nomor Kwitansi</span><span>{{ $pembayaran->id }}</span></div>

    <div class="dashed-line"></div>

    <div class="info"><span>Telah diterima dari</span><span>{{ $pembayaran->santri->nama_lengkap }}</span></div>
    <div class="info"><span>Jenis Pembayaran</span><span>{{ $pembayaran->jenis_pembayaran }}</span></div>
    <div class="info"><span>Keterangan</span><span>{{ $pembayaran->keterangan }}</span></div>
    <div class="info"><span>Jumlah</span><span>Rp{{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</span></div>
    <div class="info"><span>Terbilang:</span><span><em>{{ \App\Helpers\Terbilang::rupiah($pembayaran->jumlah_bayar) }} Rupiah</em></span></div>

    <div class="dashed-line"></div>

    <div class="total">
        <span>Total</span>
        <span>Rp{{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</span>
    </div>

    <div class="footer">
        Sleman, {{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->addDay()->format('d M Y') }}<br>
        <strong>TTD Bendahara</strong>
    </div>
</div>

<div class="btn-area">
    <button onclick="downloadImage()" class="btn btn-success">Simpan Kwitansi</button>
   <button type="button" onclick="kirimKeSantri()" class="btn btn-primary">Kirim ke Santri</button>

</div>

<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script>
function downloadImage() {
    const el = document.getElementById('kwitansiArea');
    
}

function kirimKeSantri() {
    const el = document.getElementById('kwitansiArea');

    html2canvas(el, { scale: 2 }).then(canvas => {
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
            }).then(res => res.json()).then(data => {
                // Setelah upload sukses, kirim ke WhatsApp
                const nomorHP = '{{ preg_replace("/[^0-9]/", "", $pembayaran->santri->no_hp_santri ?? "628123456789") }}';
                const pesan = encodeURIComponent(`Assalamualaikum, ini bukti pembayaran santri atas nama {{ $pembayaran->santri->nama_lengkap }}.\nLihat gambar di sini:\n${data.url}`);
                window.open(`https://wa.me/${nomorHP}?text=${pesan}`, '_blank');
            }).catch(err => {
                alert('Gagal upload gambar. Coba lagi.');
                console.error(err);
            });
        });
    });
}

</script>

@endsection
