@extends('layouts.app')

@section('title', 'Konfirmasi Ujian - Pembelajaran Digital')
@section('breadcrumb', 'Ujian / Konfirmasi')
@section('page-title', 'Konfirmasi Ujian')

@section('content')
<div class="w-full px-4 md:px-6 py-6">
    <div class="max-w-2xl mx-auto">
        
        <!-- Back Link -->
        <a href="{{ route('siswa.ujian.index') }}" class="inline-flex items-center gap-2 text-white/60 hover:text-white mb-6 transition-colors text-sm">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Ujian
        </a>

        @if(!$isExambroCompatible)
            <!-- Blocked / Not using ExamBrowser -->
            <div class="luxury-card p-6 md:p-8 border-red-500/30 bg-red-950/10 text-center">
                <div class="w-16 h-16 bg-red-500/20 text-red-500 border border-red-500/30 rounded-2xl flex items-center justify-center mx-auto mb-6 text-2xl">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3 class="text-white font-bold text-xl md:text-2xl mb-3">Akses Ujian Ditolak</h3>
                <p class="text-white/60 text-sm max-w-md mx-auto mb-6 leading-relaxed">
                    Ujian ini memiliki tingkat keamanan tinggi dan **wajib diakses menggunakan aplikasi ExamBrowser** resmi sekolah untuk mencegah kecurangan.
                </p>

                <div class="p-4 bg-white/5 border border-white/10 rounded-xl max-w-sm mx-auto text-left text-xs text-white/70 mb-8">
                    <div class="font-semibold text-white mb-1">Informasi Perangkat Anda:</div>
                    <div class="truncate"><strong>User-Agent:</strong> {{ request()->userAgent() }}</div>
                </div>

                <div class="flex flex-col sm:flex-row justify-center gap-3">
                    <a href="{{ route('siswa.ujian.index') }}" class="px-5 py-2.5 bg-white/5 hover:bg-white/10 border border-white/10 rounded-xl text-white text-sm font-semibold transition-all">
                        Kembali
                    </a>
                    <button onclick="window.location.reload()" class="px-5 py-2.5 bg-gradient-to-r from-red-500 to-pink-500 hover:from-red-600 hover:to-pink-600 rounded-xl text-white text-sm font-semibold shadow-glow transition-all">
                        <i class="fas fa-sync-alt"></i> Muat Ulang Halaman
                    </button>
                </div>
            </div>
        @else
            <!-- Compatible / Allowed to start -->
            <div class="luxury-card p-6 md:p-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="p-2.5 bg-purple-500/10 border border-purple-500/20 rounded-xl text-purple-400">
                        <i class="fas fa-file-signature text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-white font-bold text-lg md:text-xl">Konfirmasi Pengerjaan Ujian</h3>
                        <p class="text-white/40 text-xs mt-0.5">Mata Pelajaran: {{ $ujian->mapel->nama_mapel }}</p>
                    </div>
                </div>

                <!-- Exam Stats -->
                <div class="grid grid-cols-3 gap-4 p-4 bg-white/5 border border-white/10 rounded-xl text-center mb-6">
                    <div>
                        <div class="text-white/40 text-xs uppercase tracking-wider">Durasi</div>
                        <div class="text-white font-bold text-base mt-1">{{ $ujian->durasi }} Menit</div>
                    </div>
                    <div>
                        <div class="text-white/40 text-xs uppercase tracking-wider">Jumlah Soal</div>
                        <div class="text-white font-bold text-base mt-1">{{ $ujian->soals->count() }} Butir</div>
                    </div>
                    <div>
                        <div class="text-white/40 text-xs uppercase tracking-wider">Toleransi</div>
                        <div class="text-white font-bold text-base mt-1 text-yellow-400">{{ $ujian->max_toleransi_keluar }} Kali</div>
                    </div>
                </div>

                <!-- Rules -->
                <div class="space-y-3.5 mb-8 text-sm">
                    <h4 class="text-white font-semibold">Peraturan Ujian:</h4>
                    <ul class="space-y-2 text-white/70">
                        <li class="flex items-start gap-2">
                            <i class="fas fa-check-circle text-purple-500 mt-1 text-xs"></i>
                            <span>Waktu pengerjaan akan terus berjalan sejak Anda menekan tombol mulai.</span>
                        </li>
                        @if($ujian->require_exambro)
                            <li class="flex items-start gap-2">
                                <i class="fas fa-check-circle text-purple-500 mt-1 text-xs"></i>
                                <span class="text-blue-400 font-semibold">Anda terdeteksi menggunakan ExamBrowser yang kompatibel. Proteksi aktif.</span>
                            </li>
                        @endif
                        <li class="flex items-start gap-2">
                            <i class="fas fa-exclamation-triangle text-yellow-500 mt-1 text-xs"></i>
                            <span class="text-yellow-400 font-medium">Jangan menekan tombol kembali, me-minimize browser, berpindah tab, atau membuka aplikasi lain! Tindakan tersebut dianggap sebagai pelanggaran.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fas fa-ban text-red-500 mt-1 text-xs"></i>
                            <span class="text-red-400 font-medium">Jika Anda keluar dari aplikasi ujian lebih dari {{ $ujian->max_toleransi_keluar }} kali, lembar ujian Anda akan diblokir otomatis dan Anda akan mendapatkan nilai 0.</span>
                        </li>
                    </ul>
                </div>

                <!-- Form Start -->
                <form action="{{ route('siswa.ujian.mulai-kerjakan', $ujian->id) }}" method="POST">
                    @csrf
                    <div class="flex gap-3 justify-end">
                        <a href="{{ route('siswa.ujian.index') }}" class="px-5 py-2.5 bg-white/5 hover:bg-white/10 border border-white/10 rounded-xl text-white text-sm font-semibold transition-all">
                            Batal
                        </a>
                        <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 rounded-xl text-white text-sm font-bold shadow-glow transition-all duration-300 transform hover:-translate-y-0.5">
                            Mulai Mengerjakan <i class="fas fa-play ml-1 text-xs"></i>
                        </button>
                    </div>
                </form>
            </div>
        @endif

    </div>
</div>
@endsection
