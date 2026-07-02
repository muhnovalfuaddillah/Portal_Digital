@extends('layouts.app')

@section('title', 'Kelola Ujian Online - Pembelajaran Digital')
@section('breadcrumb', 'Ujian Online')
@section('page-title', 'Kelola Ujian Online')

@section('content')
<div class="w-full px-4 md:px-6 py-6">

    <!-- Stats Row -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-8">
        <div class="luxury-card p-4 md:p-5">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-white/50 text-xs uppercase tracking-wider">Total Ujian</p>
                    <h3 class="text-xl md:text-2xl font-bold mt-1 text-white">{{ $ujians->total() }}</h3>
                    <p class="text-purple-400 text-xs mt-2"><i class="fas fa-file-alt"></i> Dibuat</p>
                </div>
                <div class="luxury-icon w-10 h-10 md:w-12 md:h-12 bg-purple-500/20">
                    <i class="fas fa-laptop-code text-purple-400 text-base md:text-xl"></i>
                </div>
            </div>
        </div>

        <div class="luxury-card p-4 md:p-5">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-white/50 text-xs uppercase tracking-wider">Ujian Aktif</p>
                    <h3 class="text-xl md:text-2xl font-bold mt-1 text-white">
                        {{ \App\Models\Ujian::where('guru_id', auth()->id())->where('status', 'aktif')->count() }}
                    </h3>
                    <p class="text-emerald-400 text-xs mt-2"><i class="fas fa-play"></i> Berlangsung</p>
                </div>
                <div class="luxury-icon w-10 h-10 md:w-12 md:h-12 bg-emerald-500/20">
                    <i class="fas fa-play text-emerald-400 text-base md:text-xl animate-pulse"></i>
                </div>
            </div>
        </div>

        <div class="luxury-card p-4 md:p-5">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-white/50 text-xs uppercase tracking-wider">Proteksi Exambro</p>
                    <h3 class="text-xl md:text-2xl font-bold mt-1 text-white">
                        {{ \App\Models\Ujian::where('guru_id', auth()->id())->where('require_exambro', true)->count() }}
                    </h3>
                    <p class="text-blue-400 text-xs mt-2"><i class="fas fa-shield-alt"></i> Terproteksi</p>
                </div>
                <div class="luxury-icon w-10 h-10 md:w-12 md:h-12 bg-blue-500/20">
                    <i class="fas fa-shield-alt text-blue-400 text-base md:text-xl"></i>
                </div>
            </div>
        </div>

        <div class="luxury-card p-4 md:p-5">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-white/50 text-xs uppercase tracking-wider">Mengajar Kelas</p>
                    <h3 class="text-xl md:text-2xl font-bold mt-1 text-white">
                        {{ $kelas->count() }}
                    </h3>
                    <p class="text-pink-400 text-xs mt-2"><i class="fas fa-school"></i> Distribusi</p>
                </div>
                <div class="luxury-icon w-10 h-10 md:w-12 md:h-12 bg-pink-500/20">
                    <i class="fas fa-school text-pink-400 text-base md:text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <h2 class="text-white font-bold text-lg md:text-xl">Daftar Ujian Online</h2>
        <a href="{{ route('guru.ujian.create') }}" class="px-4 py-2.5 bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 rounded-xl text-white font-semibold text-sm flex items-center gap-2 shadow-glow transition-all duration-300 transform hover:-translate-y-0.5">
            <i class="fas fa-plus"></i> Buat Ujian Baru
        </a>
    </div>

    <!-- Search & Filter -->
    <div class="luxury-card p-4 md:p-6 mb-6">
        <form method="GET" action="{{ route('guru.ujian.index') }}" id="filterForm">
            <div class="flex flex-col md:flex-row gap-3">
                <div class="flex-1">
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-white/40"></i>
                        <input type="text" 
                               name="search" 
                               placeholder="Cari judul ujian..." 
                               value="{{ request('search') }}"
                               class="w-full pl-10 pr-4 py-2 bg-white/5 border border-white/10 rounded-lg text-white focus:border-purple-500 focus:outline-none text-sm transition-all">
                    </div>
                </div>
                <div class="w-full md:w-48">
                    <select name="kelas_id" onchange="document.getElementById('filterForm').submit()" class="w-full px-3 py-2 bg-white/5 border border-white/10 rounded-lg text-white focus:border-purple-500 focus:outline-none text-sm">
                        <option value="" class="text-black bg-white">Semua Kelas</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}" class="text-black bg-white" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 rounded-lg text-white font-semibold text-sm transition-colors">
                        Filter
                    </button>
                    <a href="{{ route('guru.ujian.index') }}" class="px-4 py-2 bg-white/5 rounded-lg text-white/70 hover:text-white text-sm flex items-center justify-center transition-colors border border-white/10">
                        <i class="fas fa-redo"></i>
                    </a>
                </div>
            </div>
        </form>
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

    <!-- Table Card -->
    <div class="luxury-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse luxury-table">
                <thead>
                    <tr class="border-b border-white/10 bg-white/5 text-white/70 text-xs md:text-sm uppercase font-semibold">
                        <th class="p-4">Ujian</th>
                        <th class="p-4">Mata Pelajaran</th>
                        <th class="p-4">Kelas</th>
                        <th class="p-4">Tanggal & Waktu</th>
                        <th class="p-4">Durasi</th>
                        <th class="p-4">Proteksi</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5 text-white/90 text-sm">
                    @forelse($ujians as $ujian)
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="p-4">
                                <div class="font-bold text-white">{{ $ujian->judul }}</div>
                                <div class="text-xs text-white/40 mt-0.5">{{ $ujian->soals->count() }} Soal</div>
                            </td>
                            <td class="p-4">{{ $ujian->mapel->nama_mapel }}</td>
                            <td class="p-4">
                                <span class="px-2.5 py-0.5 bg-purple-500/10 border border-purple-500/20 text-purple-400 text-xs rounded-full font-semibold">
                                    {{ $ujian->kelas->nama_kelas }}
                                </span>
                            </td>
                            <td class="p-4">
                                <div>{{ $ujian->tanggal_mulai->translatedFormat('d M Y') }}</div>
                                <div class="text-xs text-white/50">{{ $ujian->tanggal_mulai->format('H:i') }} WIB</div>
                            </td>
                            <td class="p-4">{{ $ujian->durasi }} Menit</td>
                            <td class="p-4">
                                @if($ujian->require_exambro)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 bg-blue-500/10 border border-blue-500/20 text-blue-400 text-xs rounded-full font-semibold">
                                        <i class="fas fa-shield-alt text-[10px]"></i> ExamBrowser
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 bg-white/5 border border-white/10 text-white/50 text-xs rounded-full font-semibold">
                                        Bebas
                                    </span>
                                @endif
                            </td>
                            <td class="p-4">
                                @if($ujian->status === 'aktif')
                                    <span class="px-2.5 py-0.5 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs rounded-full font-semibold">
                                        Aktif / Mulai
                                    </span>
                                @elseif($ujian->status === 'selesai')
                                    <span class="px-2.5 py-0.5 bg-red-500/10 border border-red-500/20 text-red-400 text-xs rounded-full font-semibold">
                                        Selesai
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 bg-yellow-500/10 border border-yellow-500/20 text-yellow-400 text-xs rounded-full font-semibold">
                                        Draft
                                    </span>
                                @endif
                            </td>
                            <td class="p-4">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('guru.ujian.show', $ujian->id) }}" class="p-2 bg-blue-500/10 border border-blue-500/20 rounded-lg text-blue-400 hover:bg-blue-500 hover:text-white transition-all text-xs" title="Detail Ujian & Kelola Soal">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                    <a href="{{ route('guru.ujian.edit', $ujian->id) }}" class="p-2 bg-yellow-500/10 border border-yellow-500/20 rounded-lg text-yellow-400 hover:bg-yellow-500 hover:text-white transition-all text-xs" title="Edit Ujian">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('guru.ujian.destroy', $ujian->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus ujian ini? Seluruh soal dan nilai siswa akan ikut terhapus.')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 bg-red-500/10 border border-red-500/20 rounded-lg text-red-400 hover:bg-red-500 hover:text-white transition-all text-xs" title="Hapus Ujian">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-white/50">
                                <div class="flex flex-col items-center justify-center py-6">
                                    <i class="fas fa-laptop-code text-4xl text-white/20 mb-3"></i>
                                    <p>Belum ada ujian online yang dibuat.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($ujians->hasPages())
            <div class="p-4 border-t border-white/10">
                {{ $ujians->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
