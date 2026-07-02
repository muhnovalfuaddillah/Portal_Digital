@extends('layouts.app')

@section('title', 'Ujian Online - Pembelajaran Digital')
@section('breadcrumb', 'Ujian Online')
@section('page-title', 'Ujian Online')

@section('content')
<div class="w-full px-4 md:px-6 py-6">

    <!-- Header -->
    <div class="mb-8">
        <h2 class="text-white font-bold text-xl md:text-2xl">Daftar Ujian Online</h2>
        <p class="text-white/50 text-sm mt-1">Selesaikan ujian Anda tepat waktu dan patuhi aturan pengerjaan.</p>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
    <div class="mb-6 p-4 bg-emerald-500/20 border border-emerald-500/30 rounded-lg text-emerald-400 flex items-center justify-between">
        <div class="text-sm">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        </div>
        <button onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-emerald-300">
            <i class="fas fa-times"></i>
        </button>
    </div>
    @endif

    @if(session('error'))
    <div class="mb-6 p-4 bg-red-500/20 border border-red-500/30 rounded-lg text-red-400 flex items-center justify-between">
        <div class="text-sm">
            <i class="fas fa-times-circle mr-2"></i> {{ session('error') }}
        </div>
        <button onclick="this.parentElement.remove()" class="text-red-400 hover:text-red-300">
            <i class="fas fa-times"></i>
        </button>
    </div>
    @endif

    <!-- Exams Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($ujians as $ujian)
            @php
                $attempt = $attempts->get($ujian->id);
                $isExpired = now()->isAfter($ujian->tanggal_mulai->addMinutes($ujian->durasi));
            @endphp
            
            <div class="luxury-card p-6 flex flex-col justify-between">
                <div>
                    <!-- Subject & Date -->
                    <div class="flex justify-between items-center mb-4">
                        <span class="px-2.5 py-0.5 bg-purple-500/10 border border-purple-500/20 text-purple-400 text-xs rounded-full font-semibold">
                            {{ $ujian->mapel->nama_mapel }}
                        </span>
                        <span class="text-white/40 text-xs flex items-center gap-1">
                            <i class="far fa-calendar-alt"></i> {{ $ujian->tanggal_mulai->translatedFormat('d M Y, H:i') }} WIB
                        </span>
                    </div>

                    <!-- Title -->
                    <h3 class="text-white font-bold text-lg mb-2">{{ $ujian->judul }}</h3>
                    <p class="text-white/50 text-sm line-clamp-2 mb-4">
                        {{ $ujian->deskripsi ?: 'Tidak ada petunjuk khusus.' }}
                    </p>

                    <!-- Details Row -->
                    <div class="grid grid-cols-3 gap-2 py-3 border-t border-b border-white/5 text-xs text-white/60 mb-4">
                        <div>
                            <div class="text-white/30">DURASI</div>
                            <div class="font-semibold mt-0.5">{{ $ujian->durasi }} Menit</div>
                        </div>
                        <div>
                            <div class="text-white/30">PROTEKSI</div>
                            <div class="font-semibold mt-0.5">
                                @if($ujian->require_exambro)
                                    <span class="text-blue-400"><i class="fas fa-shield-alt text-[10px] mr-0.5"></i> Exambro</span>
                                @else
                                    <span class="text-white/40">Bebas</span>
                                @endif
                            </div>
                        </div>
                        <div>
                            <div class="text-white/30">GURU</div>
                            <div class="font-semibold mt-0.5 truncate">{{ $ujian->guru->name }}</div>
                        </div>
                    </div>
                </div>

                <!-- Footer / Status & Action -->
                <div class="flex items-center justify-between mt-2 pt-2 border-t border-white/5">
                    <div>
                        @if($attempt)
                            @if($attempt->status === 'selesai')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs rounded-full font-bold">
                                    <i class="fas fa-check-circle text-[10px]"></i> Selesai
                                </span>
                            @elseif($attempt->status === 'diblokir')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-red-500/10 border border-red-500/20 text-red-400 text-xs rounded-full font-bold">
                                    <i class="fas fa-ban text-[10px]"></i> Terblokir
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-blue-500/10 border border-blue-500/20 text-blue-400 text-xs rounded-full font-bold animate-pulse">
                                    <i class="fas fa-edit text-[10px]"></i> Draf Pengerjaan
                                </span>
                            @endif
                        @else
                            @if(now()->isBefore($ujian->tanggal_mulai))
                                <span class="px-2.5 py-0.5 bg-yellow-500/10 border border-yellow-500/20 text-yellow-400 text-xs rounded-full font-bold">
                                    Belum Mulai
                                </span>
                            @elseif($isExpired)
                                <span class="px-2.5 py-0.5 bg-red-500/10 border border-red-500/20 text-red-400 text-xs rounded-full font-bold">
                                    Waktu Habis
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs rounded-full font-bold">
                                    Tersedia
                                </span>
                            @endif
                        @endif
                    </div>

                    <div>
                        @if($attempt)
                            @if($attempt->status === 'selesai')
                                <div class="text-right">
                                    <span class="text-white/40 text-xs block">Nilai</span>
                                    <span class="text-white font-bold text-lg">{{ round($attempt->nilai, 2) }}</span>
                                </div>
                            @elseif($attempt->status === 'diblokir')
                                <a href="{{ route('siswa.ujian.blocked', $ujian->id) }}" class="px-4 py-2 bg-red-500 hover:bg-red-600 rounded-xl text-white text-xs font-bold transition-colors">
                                    Lihat Blokir
                                </a>
                            @else
                                <a href="{{ route('siswa.ujian.kerjakan', $ujian->id) }}" class="px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-500 hover:from-blue-600 hover:to-indigo-600 rounded-xl text-white text-xs font-bold shadow-glow transition-all">
                                    Lanjutkan
                                </a>
                            @endif
                        @else
                            @if(now()->isBefore($ujian->tanggal_mulai))
                                <button class="px-4 py-2 bg-white/5 border border-white/10 rounded-xl text-white/30 text-xs font-bold cursor-not-allowed" disabled>
                                    Mulai Ujian
                                </button>
                            @elseif($isExpired)
                                <button class="px-4 py-2 bg-white/5 border border-white/10 rounded-xl text-white/30 text-xs font-bold cursor-not-allowed" disabled>
                                    Telah Ditutup
                                </button>
                            @else
                                <a href="{{ route('siswa.ujian.mulai', $ujian->id) }}" class="px-4 py-2 bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 rounded-xl text-white text-xs font-bold shadow-glow transition-all">
                                    Mulai Ujian
                                </a>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="luxury-card p-8 text-center text-white/50 col-span-2">
                <div class="flex flex-col items-center justify-center py-8">
                    <i class="fas fa-laptop-code text-5xl text-white/20 mb-4"></i>
                    <h4 class="text-white font-bold text-lg mb-1">Tidak Ada Ujian</h4>
                    <p class="text-sm text-white/40">Saat ini tidak ada ujian aktif yang tersedia untuk kelas Anda.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
