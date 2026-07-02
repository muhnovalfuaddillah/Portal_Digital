@extends('layouts.app')

@section('title', 'Edit Soal - Pembelajaran Digital')
@section('breadcrumb', 'Ujian / Soal / Edit')
@section('page-title', 'Edit Soal Ujian')

@section('content')
<div class="w-full px-4 md:px-6 py-6">
    <div class="max-w-3xl mx-auto">
        
        <!-- Back Link -->
        <a href="{{ route('guru.ujian.show', $ujian->id) }}" class="inline-flex items-center gap-2 text-white/60 hover:text-white mb-6 transition-colors text-sm">
            <i class="fas fa-arrow-left"></i> Kembali ke Detail Ujian
        </a>

        <!-- Form Card -->
        <div class="luxury-card p-6 md:p-8">
            <h3 class="text-white font-bold text-lg md:text-xl mb-6 flex items-center gap-2.5">
                <div class="p-2 bg-yellow-500/10 border border-yellow-500/20 rounded-lg text-yellow-400">
                    <i class="fas fa-edit text-sm"></i>
                </div>
                Edit Soal Ujian
            </h3>

            <!-- Validation Errors -->
            @if($errors->any())
            <div class="mb-6 p-4 bg-red-500/20 border border-red-500/30 rounded-lg text-red-400">
                <div class="font-semibold text-sm mb-1"><i class="fas fa-times-circle mr-2"></i> Gagal menyimpan soal:</div>
                <ul class="list-disc list-inside text-xs pl-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('guru.ujian.soal.update', $soal->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="space-y-6">
                    
                    <!-- Pertanyaan -->
                    <div>
                        <label for="pertanyaan" class="block text-white/70 text-sm font-semibold mb-2">Butir Soal / Pertanyaan <span class="text-red-500">*</span></label>
                        <textarea name="pertanyaan" 
                                  id="pertanyaan" 
                                  rows="6" 
                                  class="w-full px-4 py-2.5 bg-white/5 border border-white/10 rounded-xl text-white focus:border-purple-500 focus:outline-none text-sm transition-all"
                                  required>{{ old('pertanyaan', $soal->pertanyaan) }}</textarea>
                    </div>

                    <!-- Upload Gambar -->
                    <div>
                        <label class="block text-white/70 text-sm font-semibold mb-2">Gambar Soal</label>
                        
                        <!-- Existing Image Preview -->
                        @if($soal->gambar)
                            <div class="mb-4 p-3 bg-white/5 rounded-xl border border-white/10 max-w-sm" id="existing-image-container">
                                <span class="text-white/40 text-xs block mb-2">Gambar Saat Ini:</span>
                                <img src="{{ asset('storage/' . $soal->gambar) }}" alt="Gambar Soal" class="rounded-lg max-h-48 w-auto object-contain">
                            </div>
                        @endif

                        <!-- Upload New Image Input -->
                        <div class="flex flex-col sm:flex-row items-center gap-4">
                            <label class="w-full sm:w-auto flex items-center justify-center gap-2 px-4 py-2.5 bg-white/5 border border-white/10 rounded-xl text-white/80 hover:text-white cursor-pointer hover:bg-white/10 transition-all text-sm">
                                <i class="fas fa-upload"></i> {{ $soal->gambar ? 'Ganti Gambar' : 'Pilih Gambar' }}
                                <input type="file" name="gambar" id="gambar" accept="image/*" class="hidden" onchange="previewImage(this)">
                            </label>
                            <span id="file-name" class="text-white/40 text-xs">Belum ada file baru dipilih</span>
                        </div>
                        <p class="text-white/30 text-xs mt-1.5">Format yang didukung: JPG, JPEG, PNG, GIF. Maksimal ukuran: 2MB.</p>
                        
                        <!-- New Image Preview -->
                        <div id="image-preview-container" class="hidden mt-4 max-w-sm bg-white/5 rounded-xl border border-white/10 p-2">
                            <span class="text-white/40 text-xs block mb-2">Pratinjau Gambar Baru:</span>
                            <img id="image-preview" src="#" alt="Pratinjau Gambar" class="rounded-lg max-h-48 w-auto object-contain">
                            <button type="button" onclick="removePreview()" class="mt-2 text-red-400 hover:text-red-300 text-xs flex items-center gap-1">
                                <i class="fas fa-times-circle"></i> Batal Pilih
                            </button>
                        </div>
                    </div>

                    <!-- Opsi Jawaban -->
                    <div class="space-y-4 pt-4 border-t border-white/5">
                        <h4 class="text-white font-bold text-sm uppercase tracking-wider">Opsi Pilihan Ganda</h4>
                        
                        <!-- Opsi A -->
                        <div>
                            <label for="opsi_a" class="block text-white/60 text-xs font-semibold mb-1.5">PILIHAN A <span class="text-red-500">*</span></label>
                            <input type="text" 
                                   name="opsi_a" 
                                   id="opsi_a" 
                                   value="{{ old('opsi_a', $soal->opsi_a) }}"
                                   class="w-full px-4 py-2 bg-white/5 border border-white/10 rounded-xl text-white focus:border-purple-500 focus:outline-none text-sm transition-all"
                                   required>
                        </div>

                        <!-- Opsi B -->
                        <div>
                            <label for="opsi_b" class="block text-white/60 text-xs font-semibold mb-1.5">PILIHAN B <span class="text-red-500">*</span></label>
                            <input type="text" 
                                   name="opsi_b" 
                                   id="opsi_b" 
                                   value="{{ old('opsi_b', $soal->opsi_b) }}"
                                   class="w-full px-4 py-2 bg-white/5 border border-white/10 rounded-xl text-white focus:border-purple-500 focus:outline-none text-sm transition-all"
                                   required>
                        </div>

                        <!-- Opsi C -->
                        <div>
                            <label for="opsi_c" class="block text-white/60 text-xs font-semibold mb-1.5">PILIHAN C <span class="text-red-500">*</span></label>
                            <input type="text" 
                                   name="opsi_c" 
                                   id="opsi_c" 
                                   value="{{ old('opsi_c', $soal->opsi_c) }}"
                                   class="w-full px-4 py-2 bg-white/5 border border-white/10 rounded-xl text-white focus:border-purple-500 focus:outline-none text-sm transition-all"
                                   required>
                        </div>

                        <!-- Opsi D -->
                        <div>
                            <label for="opsi_d" class="block text-white/60 text-xs font-semibold mb-1.5">PILIHAN D <span class="text-red-500">*</span></label>
                            <input type="text" 
                                   name="opsi_d" 
                                   id="opsi_d" 
                                   value="{{ old('opsi_d', $soal->opsi_d) }}"
                                   class="w-full px-4 py-2 bg-white/5 border border-white/10 rounded-xl text-white focus:border-purple-500 focus:outline-none text-sm transition-all"
                                   required>
                        </div>

                        <!-- Opsi E -->
                        <div>
                            <label for="opsi_e" class="block text-white/60 text-xs font-semibold mb-1.5">PILIHAN E <span class="text-red-500">*</span></label>
                            <input type="text" 
                                   name="opsi_e" 
                                   id="opsi_e" 
                                   value="{{ old('opsi_e', $soal->opsi_e) }}"
                                   class="w-full px-4 py-2 bg-white/5 border border-white/10 rounded-xl text-white focus:border-purple-500 focus:outline-none text-sm transition-all"
                                   required>
                        </div>
                    </div>

                    <!-- Kunci Jawaban -->
                    <div class="pt-4 border-t border-white/5">
                        <label for="jawaban_benar" class="block text-white/70 text-sm font-semibold mb-2">Kunci Jawaban Benar <span class="text-red-500">*</span></label>
                        <select name="jawaban_benar" id="jawaban_benar" class="w-full px-4 py-2.5 bg-white/5 border border-white/10 rounded-xl text-white focus:border-purple-500 focus:outline-none text-sm transition-all" required>
                            <option value="" class="text-black bg-white">-- Pilih Kunci Jawaban --</option>
                            <option value="A" class="text-black bg-white" {{ old('jawaban_benar', $soal->jawaban_benar) == 'A' ? 'selected' : '' }}>A</option>
                            <option value="B" class="text-black bg-white" {{ old('jawaban_benar', $soal->jawaban_benar) == 'B' ? 'selected' : '' }}>B</option>
                            <option value="C" class="text-black bg-white" {{ old('jawaban_benar', $soal->jawaban_benar) == 'C' ? 'selected' : '' }}>C</option>
                            <option value="D" class="text-black bg-white" {{ old('jawaban_benar', $soal->jawaban_benar) == 'D' ? 'selected' : '' }}>D</option>
                            <option value="E" class="text-black bg-white" {{ old('jawaban_benar', $soal->jawaban_benar) == 'E' ? 'selected' : '' }}>E</option>
                        </select>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex justify-end gap-3 pt-4 border-t border-white/10">
                        <a href="{{ route('guru.ujian.show', $ujian->id) }}" class="px-5 py-2.5 bg-white/5 hover:bg-white/10 rounded-xl text-white font-semibold text-sm transition-all border border-white/10">
                            Batal
                        </a>
                        <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 rounded-xl text-white font-semibold text-sm shadow-glow transition-all duration-300 transform hover:-translate-y-0.5">
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function previewImage(input) {
        const file = input.files[0];
        const labelName = document.getElementById('file-name');
        const previewContainer = document.getElementById('image-preview-container');
        const preview = document.getElementById('image-preview');
        
        if (file) {
            labelName.textContent = file.name;
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                previewContainer.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        } else {
            removePreview();
        }
    }

    function removePreview() {
        const input = document.getElementById('gambar');
        const labelName = document.getElementById('file-name');
        const previewContainer = document.getElementById('image-preview-container');
        const preview = document.getElementById('image-preview');
        
        input.value = '';
        labelName.textContent = 'Belum ada file baru dipilih';
        preview.src = '#';
        previewContainer.classList.add('hidden');
    }
</script>
@endsection
