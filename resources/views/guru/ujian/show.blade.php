@extends('layouts.app')

@section('title', 'Detail Ujian - Pembelajaran Digital')
@section('breadcrumb', 'Ujian / Detail')
@section('page-title', 'Detail Ujian')

@section('content')
<div class="w-full px-4 md:px-6 py-6">
    
    <!-- Back Link & Action Buttons -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <a href="{{ route('guru.ujian.index') }}" class="inline-flex items-center gap-2 text-white/60 hover:text-white transition-colors text-sm">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Ujian
        </a>
        <div class="flex gap-2 w-full sm:w-auto">
            <a href="{{ route('guru.ujian.edit', $ujian->id) }}" class="flex-1 sm:flex-initial text-center px-4 py-2 bg-yellow-500/10 border border-yellow-500/20 text-yellow-400 hover:bg-yellow-500 hover:text-white rounded-xl text-sm font-semibold transition-all">
                <i class="fas fa-edit"></i> Edit Info Ujian
            </a>
        </div>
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

    <!-- Info Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        
        <!-- Info Card -->
        <div class="luxury-card p-6 lg:col-span-2">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <span class="px-2.5 py-0.5 bg-purple-500/10 border border-purple-500/20 text-purple-400 text-xs rounded-full font-semibold">
                        {{ $ujian->kelas->nama_kelas }}
                    </span>
                    <h2 class="text-white font-bold text-xl md:text-2xl mt-2">{{ $ujian->judul }}</h2>
                </div>
                <div>
                    @if($ujian->status === 'aktif')
                        <span class="px-3 py-1 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs rounded-full font-bold uppercase tracking-wider">
                            Aktif
                        </span>
                    @elseif($ujian->status === 'selesai')
                        <span class="px-3 py-1 bg-red-500/10 border border-red-500/20 text-red-400 text-xs rounded-full font-bold uppercase tracking-wider">
                            Selesai
                        </span>
                    @else
                        <span class="px-3 py-1 bg-yellow-500/10 border border-yellow-500/20 text-yellow-400 text-xs rounded-full font-bold uppercase tracking-wider">
                            Draft
                        </span>
                    @endif
                </div>
            </div>

            <p class="text-white/60 text-sm mb-6 leading-relaxed">
                {{ $ujian->deskripsi ?: 'Tidak ada deskripsi/petunjuk pengerjaan.' }}
            </p>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-6 border-t border-white/5 text-sm">
                <div>
                    <div class="text-white/40 text-xs uppercase tracking-wider">Mata Pelajaran</div>
                    <div class="text-white font-semibold mt-1">{{ $ujian->mapel->nama_mapel }}</div>
                </div>
                <div>
                    <div class="text-white/40 text-xs uppercase tracking-wider">Waktu Mulai</div>
                    <div class="text-white font-semibold mt-1">{{ $ujian->tanggal_mulai->translatedFormat('d M Y, H:i') }} WIB</div>
                </div>
                <div>
                    <div class="text-white/40 text-xs uppercase tracking-wider">Durasi</div>
                    <div class="text-white font-semibold mt-1">{{ $ujian->durasi }} Menit</div>
                </div>
                <div>
                    <div class="text-white/40 text-xs uppercase tracking-wider">Toleransi Pelanggaran</div>
                    <div class="text-white font-semibold mt-1">{{ $ujian->max_toleransi_keluar }} Kali</div>
                </div>
            </div>
        </div>

        <!-- Protection Details -->
        <div class="luxury-card p-6 flex flex-col justify-between">
            <div>
                <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Sistem Keamanan</h4>
                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="{{ $ujian->require_exambro ? 'text-blue-400' : 'text-white/30' }} mt-0.5">
                            <i class="fas fa-shield-alt text-lg"></i>
                        </div>
                        <div>
                            <div class="text-white text-sm font-semibold">Proteksi ExamBrowser</div>
                            <p class="text-white/40 text-xs mt-0.5">
                                {{ $ujian->require_exambro ? 'Wajib menggunakan ExamBrowser resmi.' : 'Siswa dibebaskan menggunakan browser apa pun.' }}
                            </p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="text-purple-400 mt-0.5">
                            <i class="fas fa-lock text-lg"></i>
                        </div>
                        <div>
                            <div class="text-white text-sm font-semibold">Pelindung Salin & Klik Kanan</div>
                            <p class="text-white/40 text-xs mt-0.5">Siswa tidak dapat melakukan klik kanan, inspeksi elemen, copy, atau paste di halaman ujian.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="text-pink-400 mt-0.5">
                            <i class="fas fa-eye-slash text-lg"></i>
                        </div>
                        <div>
                            <div class="text-white text-sm font-semibold">Pengawas Layar (Tab/App Blur)</div>
                            <p class="text-white/40 text-xs mt-0.5">Sistem memantau secara otomatis jika siswa meminimalkan browser atau berpindah tab/aplikasi.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="pt-4 border-t border-white/5 text-xs text-white/30">
                Keamanan aktif secara otomatis selama pengerjaan berlangsung.
            </div>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="flex border-b border-white/10 mb-6 gap-2" id="examTabs">
        <button onclick="switchTab('soal')" id="tab-soal" class="px-4 py-2 text-sm font-semibold border-b-2 border-purple-500 text-white transition-all">
            Daftar Soal ({{ $ujian->soals->count() }})
        </button>
        <button onclick="switchTab('siswa')" id="tab-siswa" class="px-4 py-2 text-sm font-semibold border-b-2 border-transparent text-white/50 hover:text-white transition-all">
            Hasil & Pemantauan Siswa ({{ $ujianSiswas->count() }})
        </button>
    </div>

    <!-- Tab Content: Daftar Soal -->
    <div id="content-soal" class="space-y-6">
        
        <!-- Add Question Button -->
        <div class="flex justify-between items-center">
            <h3 class="text-white font-bold text-md">Kelola Butir Soal</h3>
            <a href="{{ route('guru.ujian.soal.create', $ujian->id) }}" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 rounded-xl text-white font-semibold text-xs flex items-center gap-1.5 transition-all">
                <i class="fas fa-plus"></i> Tambah Soal
            </a>
        </div>

        <!-- Soal List -->
        <div class="space-y-4">
            @forelse($ujian->soals as $index => $soal)
                <div class="luxury-card p-6">
                    <div class="flex justify-between items-start gap-4 mb-4">
                        <div class="flex-1">
                            <span class="px-2.5 py-0.5 bg-white/5 border border-white/10 text-white/60 text-xs rounded-full font-semibold">
                                Soal No. {{ $index + 1 }}
                            </span>
                            <div class="text-white font-medium text-base mt-3 leading-relaxed">
                                {!! nl2br(e($soal->pertanyaan)) !!}
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('guru.ujian.soal.edit', $soal->id) }}" class="p-2 bg-yellow-500/10 border border-yellow-500/20 rounded-lg text-yellow-400 hover:bg-yellow-500 hover:text-white text-xs transition-all">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('guru.ujian.soal.destroy', $soal->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus soal ini?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 bg-red-500/10 border border-red-500/20 rounded-lg text-red-400 hover:bg-red-500 hover:text-white text-xs transition-all">
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Image Display -->
                    @if($soal->gambar)
                        <div class="mb-6 max-w-lg bg-white/5 rounded-xl border border-white/10 p-2">
                            <img src="{{ asset('storage/' . $soal->gambar) }}" alt="Gambar Soal {{ $index + 1 }}" class="rounded-lg max-h-64 w-auto object-contain cursor-pointer" onclick="window.open(this.src)">
                            <p class="text-white/30 text-[10px] mt-1.5 text-center"><i class="fas fa-search-plus"></i> Klik gambar untuk memperbesar</p>
                        </div>
                    @endif

                    <!-- Options Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-4 text-sm">
                        <div class="p-3 rounded-lg border {{ $soal->jawaban_benar === 'A' ? 'bg-emerald-500/10 border-emerald-500/30 text-emerald-400 font-semibold' : 'bg-white/5 border-white/10 text-white/80' }}">
                            <span class="font-bold mr-1.5">A.</span> {{ $soal->opsi_a }}
                        </div>
                        <div class="p-3 rounded-lg border {{ $soal->jawaban_benar === 'B' ? 'bg-emerald-500/10 border-emerald-500/30 text-emerald-400 font-semibold' : 'bg-white/5 border-white/10 text-white/80' }}">
                            <span class="font-bold mr-1.5">B.</span> {{ $soal->opsi_b }}
                        </div>
                        <div class="p-3 rounded-lg border {{ $soal->jawaban_benar === 'C' ? 'bg-emerald-500/10 border-emerald-500/30 text-emerald-400 font-semibold' : 'bg-white/5 border-white/10 text-white/80' }}">
                            <span class="font-bold mr-1.5">C.</span> {{ $soal->opsi_c }}
                        </div>
                        <div class="p-3 rounded-lg border {{ $soal->jawaban_benar === 'D' ? 'bg-emerald-500/10 border-emerald-500/30 text-emerald-400 font-semibold' : 'bg-white/5 border-white/10 text-white/80' }}">
                            <span class="font-bold mr-1.5">D.</span> {{ $soal->opsi_d }}
                        </div>
                        <div class="p-3 rounded-lg border {{ $soal->jawaban_benar === 'E' ? 'bg-emerald-500/10 border-emerald-500/30 text-emerald-400 font-semibold' : 'bg-white/5 border-white/10 text-white/80' }}">
                            <span class="font-bold mr-1.5">E.</span> {{ $soal->opsi_e }}
                        </div>
                    </div>
                </div>
            @empty
                <div class="luxury-card p-8 text-center text-white/50">
                    <div class="flex flex-col items-center justify-center py-6">
                        <i class="fas fa-question-circle text-4xl text-white/20 mb-3"></i>
                        <p class="mb-4">Belum ada soal pada ujian ini.</p>
                        <a href="{{ route('guru.ujian.soal.create', $ujian->id) }}" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 rounded-xl text-white font-semibold text-xs transition-colors">
                            <i class="fas fa-plus"></i> Tambah Soal Pertama
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Tab Content: Hasil & Pemantauan Siswa -->
    <div id="content-siswa" class="hidden space-y-4">
        <div class="luxury-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse luxury-table">
                    <thead>
                        <tr class="border-b border-white/10 bg-white/5 text-white/70 text-xs md:text-sm uppercase font-semibold">
                            <th class="p-4">Nama Siswa</th>
                            <th class="p-4">Waktu Pengerjaan</th>
                            <th class="p-4 text-center">Sisa Toleransi</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-center">Nilai</th>
                            <th class="p-4 text-center">Detail Jawaban</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-white/90 text-sm">
                        @forelse($ujianSiswas as $us)
                            <tr class="hover:bg-white/5 transition-colors">
                                <td class="p-4">
                                    <div class="font-semibold text-white">{{ $us->siswa->nama }}</div>
                                    <div class="text-xs text-white/40 mt-0.5">NIS: {{ $us->siswa->nis }}</div>
                                </td>
                                <td class="p-4">
                                    <div class="text-xs text-white/80">Mulai: {{ $us->waktu_mulai->format('H:i:s') }}</div>
                                    <div class="text-xs text-white/40 mt-0.5">
                                        Selesai: {{ $us->waktu_selesai ? $us->waktu_selesai->format('H:i:s') : '-' }}
                                    </div>
                                </td>
                                <td class="p-4 text-center">
                                    @if($us->status === 'diblokir')
                                        <span class="px-2 py-0.5 bg-red-500/20 text-red-400 border border-red-500/30 text-xs rounded-full font-bold">
                                            Blokir (0/{{ $ujian->max_toleransi_keluar }})
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 bg-white/5 border border-white/10 text-white/70 text-xs rounded-full">
                                            {{ $us->toleransi_keluar_sisa }} / {{ $ujian->max_toleransi_keluar }}
                                        </span>
                                    @endif
                                </td>
                                <td class="p-4">
                                    @if($us->status === 'selesai')
                                        <span class="px-2.5 py-0.5 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs rounded-full font-semibold">
                                            Selesai
                                        </span>
                                    @elseif($us->status === 'diblokir')
                                        <span class="px-2.5 py-0.5 bg-red-500/10 border border-red-500/20 text-red-400 text-xs rounded-full font-semibold">
                                            Terblokir
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 bg-blue-500/10 border border-blue-500/20 text-blue-400 text-xs rounded-full font-semibold animate-pulse">
                                            Sedang Mengerjakan
                                        </span>
                                    @endif
                                </td>
                                <td class="p-4 text-center font-bold text-base {{ $us->nilai >= 75 ? 'text-emerald-400' : 'text-red-400' }}">
                                    {{ $us->nilai !== null ? round($us->nilai, 2) : '-' }}
                                </td>
                                <td class="p-4 text-center text-xs text-white/50">
                                    @if($us->status === 'selesai' || $us->nilai !== null)
                                        <span class="text-emerald-400"><i class="fas fa-check mr-1"></i>{{ $us->jumlah_benar }} Benar</span> / 
                                        <span class="text-red-400">{{ $us->jumlah_salah }} Salah</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="p-4">
                                    <div class="flex justify-center">
                                        <form action="{{ route('guru.ujian.reset-siswa', $us->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mereset hasil pengerjaan siswa ini? Siswa harus mengulang pengerjaan dari awal.')" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 bg-red-500/10 border border-red-500/20 text-red-400 hover:bg-red-500 hover:text-white rounded-lg text-xs font-semibold transition-all">
                                                <i class="fas fa-redo-alt"></i> Reset Akses
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-8 text-center text-white/50">
                                    Belum ada siswa yang mengerjakan ujian ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script>
    function switchTab(tabName) {
        const tabSoal = document.getElementById('tab-soal');
        const tabSiswa = document.getElementById('tab-siswa');
        const contentSoal = document.getElementById('content-soal');
        const contentSiswa = document.getElementById('content-siswa');

        if (tabName === 'soal') {
            tabSoal.classList.add('border-purple-500', 'text-white');
            tabSoal.classList.remove('border-transparent', 'text-white/50');
            tabSiswa.classList.add('border-transparent', 'text-white/50');
            tabSiswa.classList.remove('border-purple-500', 'text-white');

            contentSoal.classList.remove('hidden');
            contentSiswa.classList.add('hidden');
        } else {
            tabSiswa.classList.add('border-purple-500', 'text-white');
            tabSiswa.classList.remove('border-transparent', 'text-white/50');
            tabSoal.classList.add('border-transparent', 'text-white/50');
            tabSoal.classList.remove('border-purple-500', 'text-white');

            contentSiswa.classList.remove('hidden');
            contentSoal.classList.add('hidden');
        }
    }
</script>
@endsection
