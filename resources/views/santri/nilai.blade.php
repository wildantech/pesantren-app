@if ($nilai->isEmpty())
    <div class="alert alert-info text-center">
        Belum ada nilai tersedia.
    </div>
@else
    <table class="table">
        <thead>
            <tr>
                <th>Mapel</th>
                <th>Hafalan</th>
                <th>Pembacaan</th>
                <th>Pemahaman</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($nilai as $item)
    <td>{{ $item->mataPelajaran->nama_mapel ?? '-' }}</td>
    <td>{{ $item->nilai_hafalan ?? '-' }}</td>
    <td>{{ $item->nilai_pembacaan ?? '-' }}</td>
    <td>{{ $item->nilai_pemahaman ?? '-' }}</td>
@endforeach
        </tbody>
    </table>
@endif