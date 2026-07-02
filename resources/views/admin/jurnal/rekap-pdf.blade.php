<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Jurnal Mengajar - Administrator</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #333; margin: 20px; }
        .kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 12px; margin-bottom: 20px; }
        .kop-surat h2 { margin: 0; font-size: 16px; text-transform: uppercase; }
        .kop-surat h3 { margin: 4px 0 0 0; font-size: 12px; }
        .kop-surat p { margin: 4px 0 0 0; font-size: 10px; font-style: italic; }
        .title { text-align: center; font-size: 13px; font-weight: bold; text-transform: uppercase; margin-bottom: 15px; }
        .info-table { width: 100%; margin-bottom: 15px; }
        .info-table td { padding: 3px 0; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 10px; table-layout: fixed; }
        .data-table th, .data-table td { border: 1px solid #000; padding: 6px 8px; text-align: left; vertical-align: top; word-wrap: break-word; }
        .data-table th { background-color: #f2f2f2; font-weight: bold; text-align: center; }
        .text-center { text-align: center; }
        .italic { font-style: italic; }
        @media print {
            body { margin: 10px; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="kop-surat">
        <h2>Madrasah Aliyah Bahrul Ulum</h2>
        <h3>Status: TERAKREDITASI A</h3>
        <p>Jl. Raya Besuk No. 247 Besukkidul, Besuk Probolinggo 67283 Jawa Timur</p>
    </div>

    <div class="title">Laporan Monitoring Jurnal Mengajar Guru</div>

    <table class="info-table">
        <tr>
            <td style="width: 15%;"><strong>Guru Pengampu</strong></td>
            <td style="width: 35%;">: {{ $selectedGuru ? $selectedGuru->name : 'Semua Guru' }}</td>
            <td style="width: 15%;"><strong>Tanggal Cetak</strong></td>
            <td style="width: 35%;">: {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td><strong>Kelas</strong></td>
            <td>: {{ $selectedKelas ? $selectedKelas->nama_lengkap : 'Semua Kelas' }}</td>
            <td><strong>Mata Pelajaran</strong></td>
            <td>: {{ $selectedMapel ? $selectedMapel->nama_mapel : 'Semua Mata Pelajaran' }}</td>
        </tr>
        <tr>
            <td><strong>Filter Tanggal</strong></td>
            <td colspan="3">: {{ request('tanggal') ? \Carbon\Carbon::parse(request('tanggal'))->translatedFormat('d F Y') : 'Semua Tanggal' }}</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 11%;">Tanggal</th>
                <th style="width: 13%;">Guru Pengampu</th>
                <th style="width: 8%;">Kelas</th>
                <th style="width: 14%;">Mata Pelajaran</th>
                <th style="width: 8%;">Pertemuan</th>
                <th style="width: 17%;">Materi Pokok</th>
                <th style="width: 16%;">Kegiatan Pembelajaran</th>
                <th style="width: 9%;">Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jurnals as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                <td><strong>{{ $item->guru->name ?? 'N/A' }}</strong></td>
                <td class="text-center">{{ $item->kelas->kode_kelas }}</td>
                <td>{{ $item->mapel->nama_mapel }}</td>
                <td class="text-center">Ke-{{ $item->pertemuan_ke }}</td>
                <td>{!! nl2br(e($item->materi)) !!}</td>
                <td>{!! nl2br(e($item->kegiatan)) !!}</td>
                <td class="italic text-center">{{ $item->catatan ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center" style="padding: 20px;">Belum ada data jurnal mengajar.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
