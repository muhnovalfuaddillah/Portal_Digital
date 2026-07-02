@extends('layouts.app')

@section('title', 'Ruang Ujian - Pembelajaran Digital')

<!-- Hide sidebar and topbar on exam page to maximize focus -->
@section('sidebar_display', 'none')
@section('topbar_display', 'none')

@section('content')
<div class="w-full px-4 md:px-6 py-6 min-h-screen flex flex-col justify-between select-none">
    
    <!-- EXAM HEADER -->
    <div class="luxury-card p-4 md:p-5 mb-6 flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="flex items-center gap-3">
            <div class="p-2.5 bg-purple-500/10 border border-purple-500/20 text-purple-400 rounded-xl">
                <i class="fas fa-file-alt"></i>
            </div>
            <div>
                <h3 class="text-white font-bold text-base md:text-lg">{{ $ujian->judul }}</h3>
                <p class="text-white/40 text-xs mt-0.5">{{ $ujian->mapel->nama_mapel }} | Kelas {{ $ujian->kelas->nama_kelas }}</p>
            </div>
        </div>
        
        <!-- Timer -->
        <div class="flex items-center gap-3 bg-white/5 border border-white/10 px-4 py-2 rounded-xl">
            <i class="far fa-clock text-pink-500 animate-pulse text-lg"></i>
            <div>
                <span class="text-white/40 text-[10px] block uppercase tracking-wider">Sisa Waktu</span>
                <span id="timer-display" class="text-white font-mono font-bold text-lg md:text-xl">00:00:00</span>
            </div>
        </div>
    </div>

    <!-- MAIN EXAM LAYOUT -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 flex-1 items-start">
        
        <!-- QUESTION CONTENT (LEFT) -->
        <div class="lg:col-span-2 space-y-6">
            @foreach($soals as $index => $soal)
                @php
                    $selectedJawaban = $jawabans[$soal->id] ?? null;
                @endphp
                <div class="luxury-card p-6 md:p-8 question-panel {{ $index === 0 ? '' : 'hidden' }}" id="question-panel-{{ $index }}" data-index="{{ $index }}" data-soal-id="{{ $soal->id }}">
                    
                    <!-- Question Title / Number -->
                    <div class="flex justify-between items-center mb-6">
                        <span class="px-3 py-1 bg-purple-500/10 border border-purple-500/20 text-purple-400 text-xs rounded-full font-bold">
                            Soal Nomor {{ $index + 1 }} dari {{ $soals->count() }}
                        </span>
                        <span class="text-white/30 text-xs flex items-center gap-1.5" id="saved-indicator-{{ $soal->id }}">
                            @if($selectedJawaban)
                                <i class="fas fa-check-circle text-emerald-400"></i> <span class="text-emerald-400">Tersimpan</span>
                            @else
                                <i class="far fa-circle"></i> Belum Dijawab
                            @endif
                        </span>
                    </div>

                    <!-- Question Text -->
                    <div class="text-white font-medium text-base md:text-lg mb-6 leading-relaxed">
                        {!! nl2br(e($soal->pertanyaan)) !!}
                    </div>

                    <!-- Question Image -->
                    @if($soal->gambar)
                        <div class="mb-6 max-w-lg bg-white/5 rounded-xl border border-white/10 p-2">
                            <img src="{{ asset('storage/' . $soal->gambar) }}" alt="Gambar Soal {{ $index + 1 }}" class="rounded-lg max-h-64 w-auto object-contain cursor-zoom-in" onclick="zoomImage(this.src)">
                            <p class="text-white/30 text-[10px] mt-1.5 text-center"><i class="fas fa-search-plus"></i> Klik gambar untuk memperbesar</p>
                        </div>
                    @endif

                    <!-- Answer Options -->
                    <div class="space-y-3.5 mt-6">
                        @foreach(['A' => $soal->opsi_a, 'B' => $soal->opsi_b, 'C' => $soal->opsi_c, 'D' => $soal->opsi_d, 'E' => $soal->opsi_e] as $key => $opsi)
                            <label class="flex items-center gap-4 p-4 rounded-xl border cursor-pointer transition-all duration-200 hover:bg-white/5 option-label {{ $selectedJawaban === $key ? 'bg-purple-500/10 border-purple-500/30 text-white' : 'bg-white/5 border-white/10 text-white/80' }}" id="label-{{ $soal->id }}-{{ $key }}">
                                <input type="radio" 
                                       name="jawaban_{{ $soal->id }}" 
                                       value="{{ $key }}" 
                                       class="hidden" 
                                       {{ $selectedJawaban === $key ? 'checked' : '' }}
                                       onclick="selectOption('{{ $soal->id }}', '{{ $key }}', {{ $index }})">
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center font-bold text-sm border {{ $selectedJawaban === $key ? 'bg-purple-500 border-purple-500 text-white' : 'bg-white/5 border-white/10 text-white/50' }} option-badge" id="badge-{{ $soal->id }}-{{ $key }}">
                                    {{ $key }}
                                </div>
                                <div class="text-sm md:text-base flex-1">{{ $opsi }}</div>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <!-- BOTTOM NAVIGATION -->
            <div class="flex justify-between items-center">
                <button onclick="prevQuestion()" id="btn-prev" class="px-5 py-2.5 bg-white/5 hover:bg-white/10 border border-white/10 rounded-xl text-white font-semibold text-sm transition-all flex items-center gap-2 cursor-not-allowed opacity-50" disabled>
                    <i class="fas fa-chevron-left"></i> Sebelumnya
                </button>
                
                <button onclick="nextQuestion()" id="btn-next" class="px-5 py-2.5 bg-purple-600 hover:bg-purple-700 rounded-xl text-white font-semibold text-sm transition-all flex items-center gap-2">
                    Berikutnya <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>

        <!-- QUESTION NAVIGATOR GRID (RIGHT) -->
        <div class="space-y-6">
            <div class="luxury-card p-6">
                <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Navigasi Soal</h4>
                
                <div class="grid grid-cols-5 gap-2.5" id="nav-grid">
                    @foreach($soals as $index => $soal)
                        @php
                            $selectedJawaban = $jawabans[$soal->id] ?? null;
                        @endphp
                        <button onclick="goToQuestion({{ $index }})" 
                                id="nav-btn-{{ $index }}" 
                                class="h-10 rounded-lg flex flex-col items-center justify-center text-xs font-bold transition-all border {{ $index === 0 ? 'border-purple-500 bg-purple-500/20 text-white ring-2 ring-purple-500/30' : ($selectedJawaban ? 'bg-emerald-500/10 border-emerald-500/20 text-emerald-400' : 'bg-white/5 border-white/10 text-white/50 hover:bg-white/10') }}">
                            <span>{{ $index + 1 }}</span>
                            <span class="text-[9px] mt-0.5 font-normal option-letter" id="nav-letter-{{ $index }}">
                                {{ $selectedJawaban ?: '-' }}
                            </span>
                        </button>
                    @endforeach
                </div>

                <div class="mt-6 pt-6 border-t border-white/5 space-y-4">
                    <div class="flex items-center gap-2 text-xs text-white/40">
                        <div class="w-3 h-3 rounded bg-emerald-500/10 border border-emerald-500/20"></div>
                        <span>Sudah Dijawab</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-white/40">
                        <div class="w-3 h-3 rounded bg-white/5 border border-white/10"></div>
                        <span>Belum Dijawab</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-white/40">
                        <div class="w-3 h-3 rounded border border-purple-500 bg-purple-500/20"></div>
                        <span>Soal Aktif</span>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="mt-6 pt-4 border-t border-white/5">
                    <button onclick="confirmSubmit()" class="w-full py-3 bg-gradient-to-r from-red-500 to-pink-500 hover:from-red-600 hover:to-pink-600 text-white font-bold text-sm rounded-xl shadow-glow transition-all duration-300 transform hover:-translate-y-0.5">
                        <i class="fas fa-check-double mr-1.5"></i> Selesaikan Ujian
                    </button>
                </div>
            </div>
            
            <!-- Safety stats -->
            <div class="luxury-card p-4 text-xs text-white/40 flex items-center justify-between">
                <span>Toleransi keluar aplikasi:</span>
                <span class="font-bold text-yellow-400" id="toleransi-display">{{ $attempt->toleransi_keluar_sisa }} / {{ $ujian->max_toleransi_keluar }} Kali</span>
            </div>
        </div>
    </div>

</div>

<!-- IMAGE ZOOM MODAL -->
<div id="zoom-modal" class="fixed inset-0 bg-black/90 backdrop-filter blur-sm z-[9999] hidden flex items-center justify-center p-4" onclick="this.classList.add('hidden')">
    <div class="max-w-4xl max-h-full relative">
        <img id="zoom-img" src="" class="rounded-xl max-w-full max-h-[90vh] object-contain">
        <button class="absolute -top-10 right-0 text-white hover:text-gray-300 text-2xl">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>

<!-- HIDDEN SUBMIT FORM -->
<form action="{{ route('siswa.ujian.selesai', $ujian->id) }}" method="POST" id="submit-exam-form" class="hidden">
    @csrf
</form>

<script>
    let currentQuestionIndex = 0;
    const totalQuestions = {{ $soals->count() }};
    let remainingSeconds = {{ $remainingSeconds }};
    const ujianId = "{{ $ujian->id }}";
    
    // Timer Countdown
    const timerInterval = setInterval(() => {
        if (remainingSeconds <= 0) {
            clearInterval(timerInterval);
            autoSubmitExam("Waktu ujian telah habis! Jawaban Anda akan disimpan otomatis.");
            return;
        }
        remainingSeconds--;
        updateTimerDisplay();
    }, 1000);

    function updateTimerDisplay() {
        const hours = Math.floor(remainingSeconds / 3600);
        const minutes = Math.floor((remainingSeconds % 3600) / 60);
        const seconds = remainingSeconds % 60;
        
        const displayStr = 
            String(hours).padStart(2, '0') + ':' + 
            String(minutes).padStart(2, '0') + ':' + 
            String(seconds).padStart(2, '0');
            
        document.getElementById('timer-display').textContent = displayStr;
    }
    updateTimerDisplay();

    // Question Navigation
    function showQuestion(index) {
        // Hide current
        document.getElementById(`question-panel-${currentQuestionIndex}`).classList.add('hidden');
        document.getElementById(`nav-btn-${currentQuestionIndex}`).classList.remove('border-purple-500', 'bg-purple-500/20', 'text-white', 'ring-2', 'ring-purple-500/30');
        
        // Mark previous active button in grid based on whether it has answer
        const prevSoalId = document.getElementById(`question-panel-${currentQuestionIndex}`).getAttribute('data-soal-id');
        const prevHasAnswer = document.querySelector(`input[name="jawaban_${prevSoalId}"]:checked`);
        if (prevHasAnswer) {
            document.getElementById(`nav-btn-${currentQuestionIndex}`).className = "h-10 rounded-lg flex flex-col items-center justify-center text-xs font-bold transition-all border bg-emerald-500/10 border-emerald-500/20 text-emerald-400";
        } else {
            document.getElementById(`nav-btn-${currentQuestionIndex}`).className = "h-10 rounded-lg flex flex-col items-center justify-center text-xs font-bold transition-all border bg-white/5 border-white/10 text-white/50 hover:bg-white/10";
        }

        // Show new
        currentQuestionIndex = index;
        document.getElementById(`question-panel-${currentQuestionIndex}`).classList.remove('hidden');
        document.getElementById(`nav-btn-${currentQuestionIndex}`).className = "h-10 rounded-lg flex flex-col items-center justify-center text-xs font-bold transition-all border border-purple-500 bg-purple-500/20 text-white ring-2 ring-purple-500/30";

        // Update button states
        const btnPrev = document.getElementById('btn-prev');
        const btnNext = document.getElementById('btn-next');

        if (currentQuestionIndex === 0) {
            btnPrev.disabled = true;
            btnPrev.classList.add('opacity-50', 'cursor-not-allowed');
        } else {
            btnPrev.disabled = false;
            btnPrev.classList.remove('opacity-50', 'cursor-not-allowed');
        }

        if (currentQuestionIndex === totalQuestions - 1) {
            btnNext.innerHTML = 'Selesai <i class="fas fa-check"></i>';
            btnNext.onclick = confirmSubmit;
        } else {
            btnNext.innerHTML = 'Berikutnya <i class="fas fa-chevron-right"></i>';
            btnNext.onclick = nextQuestion;
        }
    }

    function nextQuestion() {
        if (currentQuestionIndex < totalQuestions - 1) {
            showQuestion(currentQuestionIndex + 1);
        }
    }

    function prevQuestion() {
        if (currentQuestionIndex > 0) {
            showQuestion(currentQuestionIndex - 1);
        }
    }

    function goToQuestion(index) {
        showQuestion(index);
    }

    // Option Selection & Save via AJAX
    function selectOption(soalId, option, index) {
        // Reset option labels
        const options = ['A', 'B', 'C', 'D', 'E'];
        options.forEach(opt => {
            const label = document.getElementById(`label-${soalId}-${opt}`);
            const badge = document.getElementById(`badge-${soalId}-${opt}`);
            
            label.className = "flex items-center gap-4 p-4 rounded-xl border cursor-pointer transition-all duration-200 hover:bg-white/5 option-label bg-white/5 border-white/10 text-white/80";
            badge.className = "w-8 h-8 rounded-lg flex items-center justify-center font-bold text-sm border bg-white/5 border-white/10 text-white/50 option-badge";
        });

        // Set active option label
        const activeLabel = document.getElementById(`label-${soalId}-${option}`);
        const activeBadge = document.getElementById(`badge-${soalId}-${option}`);
        activeLabel.className = "flex items-center gap-4 p-4 rounded-xl border cursor-pointer transition-all duration-200 hover:bg-white/5 option-label bg-purple-500/10 border-purple-500/30 text-white";
        activeBadge.className = "w-8 h-8 rounded-lg flex items-center justify-center font-bold text-sm border bg-purple-500 border-purple-500 text-white option-badge";

        // Update indicator
        const indicator = document.getElementById(`saved-indicator-${soalId}`);
        indicator.innerHTML = '<i class="fas fa-spinner fa-spin text-purple-400"></i> <span class="text-purple-400">Menyimpan...</span>';

        // Send AJAX request
        fetch('/siswa/ujian/simpan-jawaban', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                ujian_id: ujianId,
                soal_id: soalId,
                jawaban: option
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                indicator.innerHTML = '<i class="fas fa-check-circle text-emerald-400"></i> <span class="text-emerald-400">Tersimpan</span>';
                document.getElementById(`nav-letter-${index}`).textContent = option;
            } else {
                indicator.innerHTML = '<i class="fas fa-times-circle text-red-400"></i> <span class="text-red-400">Gagal menyimpan</span>';
            }
        })
        .catch(err => {
            indicator.innerHTML = '<i class="fas fa-times-circle text-red-400"></i> <span class="text-red-400">Gagal koneksi</span>';
        });
    }

    // Image Zooming
    function zoomImage(src) {
        const modal = document.getElementById('zoom-modal');
        const img = document.getElementById('zoom-img');
        img.src = src;
        modal.classList.remove('hidden');
    }

    // Submit confirmations
    function confirmSubmit() {
        let unanswered = 0;
        for (let i = 0; i < totalQuestions; i++) {
            const letter = document.getElementById(`nav-letter-${i}`).textContent.trim();
            if (letter === '-') {
                unanswered++;
            }
        }

        let warningText = "Apakah Anda yakin ingin menyelesaikan ujian?";
        if (unanswered > 0) {
            warningText = `Masih ada ${unanswered} soal yang belum dijawab. Apakah Anda yakin ingin menyelesaikan ujian?`;
        }

        Swal.fire({
            title: 'Konfirmasi Selesai',
            text: warningText,
            icon: unanswered > 0 ? 'warning' : 'question',
            showCancelButton: true,
            confirmButtonColor: '#a855f7',
            cancelButtonColor: '#374151',
            confirmButtonText: 'Ya, Selesaikan',
            cancelButtonText: 'Batal',
            background: '#1a1a2e',
            color: '#fff'
        }).then((result) => {
            if (result.isConfirmed) {
                clearInterval(timerInterval);
                document.getElementById('submit-exam-form').submit();
            }
        });
    }

    function autoSubmitExam(message) {
        clearInterval(timerInterval);
        Swal.fire({
            title: 'Waktu Habis',
            text: message,
            icon: 'info',
            allowOutsideClick: false,
            confirmButtonColor: '#a855f7',
            confirmButtonText: 'OK',
            background: '#1a1a2e',
            color: '#fff'
        }).then(() => {
            document.getElementById('submit-exam-form').submit();
        });
    }

    // =======================================================
    // ANTI-CHEAT SYSTEM (BLUR DETECTION / COPy / CLICK PROTECTION)
    // =======================================================

    // Disable right click, copy, paste, cut
    document.addEventListener('contextmenu', e => e.preventDefault());
    document.addEventListener('copy', e => e.preventDefault());
    document.addEventListener('paste', e => e.preventDefault());
    document.addEventListener('cut', e => e.preventDefault());

    // Disable shortcut keys (F12, Ctrl+Shift+I, Ctrl+Shift+J, Ctrl+U, Ctrl+C, Ctrl+V)
    document.addEventListener('keydown', e => {
        if (
            e.keyCode === 123 || // F12
            (e.ctrlKey && e.shiftKey && (e.keyCode === 73 || e.keyCode === 74)) || // Ctrl+Shift+I / J
            (e.ctrlKey && e.keyCode === 85) || // Ctrl+U
            (e.ctrlKey && e.keyCode === 67) || // Ctrl+C
            (e.ctrlKey && e.keyCode === 86)    // Ctrl+V
        ) {
            e.preventDefault();
            return false;
        }
    });

    // Detect Tab/Window Blur (Leaving the Exam)
    let isWarningShowing = false;

    window.addEventListener('blur', () => {
        if (isWarningShowing) return;
        
        isWarningShowing = true;
        
        // Call backend to decrement tolerance
        fetch('/siswa/ujian/kurangi-toleransi', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                ujian_id: ujianId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('toleransi-display').textContent = `${data.remaining} / {{ $ujian->max_toleransi_keluar }} Kali`;
                
                if (data.blocked) {
                    // Blocked! Redirect to blocked page
                    window.location.href = `/siswa/ujian/${ujianId}/blocked`;
                } else {
                    // Show warning alert
                    Swal.fire({
                        title: 'Peringatan Pelanggaran!',
                        text: `Jangan meninggalkan halaman ujian! Tindakan ini dicatat sebagai pelanggaran. Sisa toleransi Anda: ${data.remaining} kali.`,
                        icon: 'warning',
                        confirmButtonColor: '#ec4899',
                        confirmButtonText: 'Kembali ke Ujian',
                        background: '#1a1a2e',
                        color: '#fff',
                        allowOutsideClick: false
                    }).then(() => {
                        isWarningShowing = false;
                    });
                }
            }
        })
        .catch(err => {
            isWarningShowing = false;
        });
    });

</script>
@endsection
