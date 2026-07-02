@extends('layouts.app')

@section('title', 'Akses Ujian Diblokir - Pembelajaran Digital')
@section('breadcrumb', 'Ujian / Diblokir')
@section('page-title', 'Akses Ujian Diblokir')

@section('content')
<div class="w-full px-4 md:px-6 py-6">
    <div class="max-w-md mx-auto text-center mt-8">
        
        <!-- Blocked Card -->
        <div class="luxury-card p-6 md:p-8 border-red-500/30 bg-red-950/10">
            <div class="w-16 h-16 bg-red-500/20 text-red-500 border border-red-500/30 rounded-2xl flex items-center justify-center mx-auto mb-6 text-2xl animate-bounce">
                <i class="fas fa-user-lock"></i>
            </div>
            
            <h3 class="text-white font-bold text-xl md:text-2xl mb-3">Ujian Anda Terkunci</h3>
            
            <p class="text-red-400 text-sm font-semibold mb-4">
                Peringatan Keamanan: Terdeteksi Pelanggaran!
            </p>

            <p class="text-white/60 text-sm mb-6 leading-relaxed">
                Akses pengerjaan ujian Anda untuk **{{ $ujian->judul }}** telah diblokir secara otomatis karena Anda meninggalkan halaman ujian melebihi batas toleransi yang ditentukan (yaitu **{{ $ujian->max_toleransi_keluar }} kali**).
            </p>

            <div class="p-4 bg-white/5 border border-white/10 rounded-xl text-left text-xs text-white/70 mb-8 space-y-2">
                <div><strong>Mata Pelajaran:</strong> {{ $ujian->mapel->nama_mapel }}</div>
                <div><strong>Guru Pengampu:</strong> {{ $ujian->guru->name }}</div>
                <div><strong>Waktu Blokir:</strong> {{ $attempt->updated_at->translatedFormat('d M Y, H:i:s') }} WIB</div>
            </div>

            <div class="p-4 bg-yellow-500/10 border border-yellow-500/20 rounded-xl text-left text-xs text-yellow-400 mb-8 flex gap-2">
                <i class="fas fa-info-circle mt-0.5"></i>
                <span>Silakan hubungi <strong>Guru Pengawas</strong> atau <strong>Guru Mata Pelajaran</strong> Anda untuk meminta reset akses pengerjaan jika hal ini terjadi karena ketidaksengajaan.</span>
            </div>

            <a href="{{ route('siswa.ujian.index') }}" class="w-full inline-block px-5 py-3 bg-white/5 hover:bg-white/10 border border-white/10 rounded-xl text-white text-sm font-semibold transition-all">
                Kembali ke Daftar Ujian
            </a>
        </div>

    </div>
</div>
@endsection
