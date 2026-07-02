@extends('layouts.app')

@section('title', 'Buat Ujian Baru - Pembelajaran Digital')
@section('breadcrumb', 'Ujian / Tambah')
@section('page-title', 'Buat Ujian Baru')

@section('content')
<div class="w-full px-4 md:px-6 py-6">
    <div class="max-w-3xl mx-auto">
        
        <!-- Back Link -->
        <a href="{{ route('guru.ujian.index') }}" class="inline-flex items-center gap-2 text-white/60 hover:text-white mb-6 transition-colors text-sm">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Ujian
        </a>

        <!-- Form Card -->
        <div class="luxury-card p-6 md:p-8">
            <h3 class="text-white font-bold text-lg md:text-xl mb-6 flex items-center gap-2.5">
                <div class="p-2 bg-purple-500/10 border border-purple-500/20 rounded-lg text-purple-400">
                    <i class="fas fa-file-signature text-sm"></i>
                </div>
                Informasi Ujian Baru
            </h3>

            <!-- Validation Errors -->
            @if($errors->any())
            <div class="mb-6 p-4 bg-red-500/20 border border-red-500/30 rounded-lg text-red-400">
                <div class="font-semibold text-sm mb-1"><i class="fas fa-times-circle mr-2"></i> Gagal membuat ujian:</div>
                <ul class="list-disc list-inside text-xs pl-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('guru.ujian.store') }}" method="POST">
                @csrf
                <div class="space-y-6">
                    
                    <!-- Judul Ujian -->
                    <div>
                        <label for="judul" class="block text-white/70 text-sm font-semibold mb-2">Judul Ujian <span class="text-red-500">*</span></label>
                        <input type="text" 
                               name="judul" 
                               id="judul" 
                               placeholder="Contoh: Penilaian Harian Bersama Bab 1" 
                               value="{{ old('judul') }}"
                               class="w-full px-4 py-2.5 bg-white/5 border border-white/10 rounded-xl text-white focus:border-purple-500 focus:outline-none text-sm transition-all"
                               required>
                    </div>

                    <!-- Deskripsi / Petunjuk -->
                    <div>
                        <label for="deskripsi" class="block text-white/70 text-sm font-semibold mb-2">Deskripsi / Petunjuk Ujian</label>
                        <textarea name="deskripsi" 
                                  id="deskripsi" 
                                  rows="4" 
                                  placeholder="Tuliskan petunjuk pengerjaan ujian untuk siswa di sini..." 
                                  class="w-full px-4 py-2.5 bg-white/5 border border-white/10 rounded-xl text-white focus:border-purple-500 focus:outline-none text-sm transition-all">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Mata Pelajaran -->
                        <div>
                            <label for="mapel_id" class="block text-white/70 text-sm font-semibold mb-2">Mata Pelajaran <span class="text-red-500">*</span></label>
                            <select name="mapel_id" id="mapel_id" class="w-full px-4 py-2.5 bg-white/5 border border-white/10 rounded-xl text-white focus:border-purple-500 focus:outline-none text-sm transition-all" required>
                                <option value="" class="text-black bg-white">-- Pilih Mata Pelajaran --</option>
                                @foreach($mapels as $m)
                                    <option value="{{ $m->id }}" class="text-black bg-white" {{ old('mapel_id') == $m->id ? 'selected' : '' }}>
                                        {{ $m->nama_mapel }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Kelas -->
                        <div>
                            <label for="kelas_id" class="block text-white/70 text-sm font-semibold mb-2">Target Kelas <span class="text-red-500">*</span></label>
                            <select name="kelas_id" id="kelas_id" class="w-full px-4 py-2.5 bg-white/5 border border-white/10 rounded-xl text-white focus:border-purple-500 focus:outline-none text-sm transition-all" required>
                                <option value="" class="text-black bg-white">-- Pilih Kelas --</option>
                                @foreach($kelas as $k)
                                    <option value="{{ $k->id }}" class="text-black bg-white" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>
                                        {{ $k->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Tanggal Mulai -->
                        <div>
                            <label for="tanggal_mulai" class="block text-white/70 text-sm font-semibold mb-2">Waktu Mulai Ujian <span class="text-red-500">*</span></label>
                            <input type="datetime-local" 
                                   name="tanggal_mulai" 
                                   id="tanggal_mulai" 
                                   value="{{ old('tanggal_mulai') }}"
                                   class="w-full px-4 py-2.5 bg-white/5 border border-white/10 rounded-xl text-white focus:border-purple-500 focus:outline-none text-sm transition-all"
                                   required>
                        </div>

                        <!-- Durasi -->
                        <div>
                            <label for="durasi" class="block text-white/70 text-sm font-semibold mb-2">Durasi Ujian (Menit) <span class="text-red-500">*</span></label>
                            <input type="number" 
                                   name="durasi" 
                                   id="durasi" 
                                   min="1" 
                                   placeholder="Contoh: 90" 
                                   value="{{ old('durasi') }}"
                                   class="w-full px-4 py-2.5 bg-white/5 border border-white/10 rounded-xl text-white focus:border-purple-500 focus:outline-none text-sm transition-all"
                                   required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Toleransi Keluar Aplikasi -->
                        <div>
                            <label for="max_toleransi_keluar" class="block text-white/70 text-sm font-semibold mb-2">
                                Toleransi Keluar Aplikasi <span class="text-red-500">*</span>
                                <i class="fas fa-info-circle text-xs text-white/40 cursor-help" title="Berapa kali siswa diijinkan keluar dari tab/browser ujian sebelum akunnya diblokir otomatis."></i>
                            </label>
                            <input type="number" 
                                   name="max_toleransi_keluar" 
                                   id="max_toleransi_keluar" 
                                   min="0" 
                                   max="10" 
                                   value="{{ old('max_toleransi_keluar', 3) }}"
                                   class="w-full px-4 py-2.5 bg-white/5 border border-white/10 rounded-xl text-white focus:border-purple-500 focus:outline-none text-sm transition-all"
                                   required>
                        </div>

                        <!-- Status -->
                        <div>
                            <label for="status" class="block text-white/70 text-sm font-semibold mb-2">Status Ujian <span class="text-red-500">*</span></label>
                            <select name="status" id="status" class="w-full px-4 py-2.5 bg-white/5 border border-white/10 rounded-xl text-white focus:border-purple-500 focus:outline-none text-sm transition-all" required>
                                <option value="draft" class="text-black bg-white" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="aktif" class="text-black bg-white" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif / Mulai</option>
                                <option value="selesai" class="text-black bg-white" {{ old('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </div>
                    </div>

                    <!-- Proteksi ExamBrowser -->
                    <div class="p-4 bg-white/5 border border-white/10 rounded-xl flex items-center justify-between">
                        <div class="flex items-start gap-3">
                            <div class="text-blue-400 mt-0.5">
                                <i class="fas fa-shield-alt text-lg"></i>
                            </div>
                            <div>
                                <label for="require_exambro" class="block text-white font-semibold text-sm cursor-pointer">Wajib Menggunakan ExamBrowser</label>
                                <p class="text-white/40 text-xs mt-0.5">Siswa hanya dapat mengerjakan ujian jika menggunakan aplikasi ExamBrowser resmi sekolah.</p>
                            </div>
                        </div>
                        <div class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" 
                                   name="require_exambro" 
                                   id="require_exambro" 
                                   value="1" 
                                   {{ old('require_exambro', '1') == '1' ? 'checked' : '' }}
                                   class="sr-only peer">
                            <div class="w-11 h-6 bg-white/10 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-500"></div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex justify-end gap-3 pt-4 border-t border-white/10">
                        <a href="{{ route('guru.ujian.index') }}" class="px-5 py-2.5 bg-white/5 hover:bg-white/10 rounded-xl text-white font-semibold text-sm transition-all border border-white/10">
                            Batal
                        </a>
                        <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 rounded-xl text-white font-semibold text-sm shadow-glow transition-all duration-300 transform hover:-translate-y-0.5">
                            Simpan Ujian
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
