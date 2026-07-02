<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Ujian;
use App\Models\UjianSoal;
use App\Models\UjianSiswa;
use App\Models\UjianJawabanSiswa;
use Illuminate\Http\Request;

class UjianController extends Controller
{
    /**
     * List all exams available for the student's class.
     */
    public function index()
    {
        $siswa = auth()->user()->siswa;
        if (!$siswa) {
            return redirect()->route('siswa.dashboard')->with('error', 'Data siswa tidak ditemukan.');
        }

        // Get exams for the student's class
        $ujians = Ujian::where('kelas_id', $siswa->kelas_id)
            ->where('status', '!=', 'draft')
            ->with('mapel', 'guru')
            ->orderBy('tanggal_mulai', 'desc')
            ->get();

        // Get student attempts
        $attempts = UjianSiswa::where('siswa_id', $siswa->id)
            ->get()
            ->keyBy('ujian_id');

        return view('siswa.ujian.index', compact('ujians', 'attempts'));
    }

    /**
     * Confirmation page / Exam Browser check.
     */
    public function mulai($id, Request $request)
    {
        $siswa = auth()->user()->siswa;
        $ujian = Ujian::where('id', $id)
            ->where('kelas_id', $siswa->kelas_id)
            ->where('status', 'aktif')
            ->firstOrFail();

        // Check if already finished or blocked
        $attempt = UjianSiswa::where('ujian_id', $ujian->id)
            ->where('siswa_id', $siswa->id)
            ->first();

        if ($attempt) {
            if ($attempt->status === 'selesai') {
                return redirect()->route('siswa.ujian.index')->with('error', 'Anda telah menyelesaikan ujian ini.');
            }
            if ($attempt->status === 'diblokir') {
                return redirect()->route('siswa.ujian.blocked', $ujian->id);
            }
        }

        // ExamBrowser user agent check
        $isExambro = false;
        $userAgent = strtolower($request->userAgent());
        
        // Common ExamBrowser user agent keywords: 'exambro', 'exambrowser', 'exam-browser', 'seb'
        if (str_contains($userAgent, 'exambro') || str_contains($userAgent, 'exambrowser') || str_contains($userAgent, 'exam-browser') || str_contains($userAgent, 'seb')) {
            $isExambro = true;
        }

        $isExambroCompatible = !$ujian->require_exambro || $isExambro;

        return view('siswa.ujian.mulai', compact('ujian', 'isExambroCompatible', 'attempt'));
    }

    /**
     * Start the exam (creates UjianSiswa record).
     */
    public function mulaiKerjakan($id, Request $request)
    {
        $siswa = auth()->user()->siswa;
        $ujian = Ujian::where('id', $id)
            ->where('kelas_id', $siswa->kelas_id)
            ->where('status', 'aktif')
            ->firstOrFail();

        // Check ExamBrowser compatibility again
        $isExambro = false;
        $userAgent = strtolower($request->userAgent());
        if (str_contains($userAgent, 'exambro') || str_contains($userAgent, 'exambrowser') || str_contains($userAgent, 'exam-browser') || str_contains($userAgent, 'seb')) {
            $isExambro = true;
        }

        if ($ujian->require_exambro && !$isExambro) {
            return redirect()->route('siswa.ujian.mulai', $ujian->id)->with('error', 'Akses ditolak. Anda harus menggunakan ExamBrowser.');
        }

        // Check if attempt exists
        $attempt = UjianSiswa::firstOrCreate([
            'ujian_id' => $ujian->id,
            'siswa_id' => $siswa->id,
        ], [
            'waktu_mulai' => now(),
            'toleransi_keluar_sisa' => $ujian->max_toleransi_keluar,
            'status' => 'sedang_mengerjakan',
        ]);

        if ($attempt->status === 'selesai') {
            return redirect()->route('siswa.ujian.index')->with('error', 'Anda telah menyelesaikan ujian ini.');
        }

        if ($attempt->status === 'diblokir') {
            return redirect()->route('siswa.ujian.blocked', $ujian->id);
        }

        return redirect()->route('siswa.ujian.kerjakan', $ujian->id);
    }

    /**
     * Exam screen.
     */
    public function kerjakan($id)
    {
        $siswa = auth()->user()->siswa;
        $ujian = Ujian::where('id', $id)
            ->where('kelas_id', $siswa->kelas_id)
            ->where('status', 'aktif')
            ->firstOrFail();

        $attempt = UjianSiswa::where('ujian_id', $ujian->id)
            ->where('siswa_id', $siswa->id)
            ->firstOrFail();

        if ($attempt->status === 'selesai') {
            return redirect()->route('siswa.ujian.index')->with('error', 'Anda telah menyelesaikan ujian ini.');
        }

        if ($attempt->status === 'diblokir') {
            return redirect()->route('siswa.ujian.blocked', $ujian->id);
        }

        // Calculate remaining time
        $endTime = $attempt->waktu_mulai->addMinutes($ujian->durasi);
        $remainingSeconds = now()->diffInSeconds($endTime, false);

        if ($remainingSeconds <= 0) {
            // Time is up, finish exam automatically
            return $this->prosesSelesai($attempt);
        }

        // Get questions and student's answers
        $soals = UjianSoal::where('ujian_id', $ujian->id)->get();
        
        $jawabans = UjianJawabanSiswa::where('ujian_siswa_id', $attempt->id)
            ->pluck('jawaban', 'ujian_soal_id')
            ->toArray();

        return view('siswa.ujian.kerjakan', compact('ujian', 'attempt', 'soals', 'jawabans', 'remainingSeconds'));
    }

    /**
     * AJAX endpoint to save student answer.
     */
    public function simpanJawaban(Request $request)
    {
        $siswa = auth()->user()->siswa;
        $request->validate([
            'ujian_id' => 'required|exists:ujians,id',
            'soal_id' => 'required|exists:ujian_soals,id',
            'jawaban' => 'nullable|in:A,B,C,D,E,null',
        ]);

        $attempt = UjianSiswa::where('ujian_id', $request->ujian_id)
            ->where('siswa_id', $siswa->id)
            ->where('status', 'sedang_mengerjakan')
            ->first();

        if (!$attempt) {
            return response()->json(['success' => false, 'message' => 'Ujian tidak sedang aktif atau telah selesai.'], 403);
        }

        // Save answer
        $jawabanVal = $request->jawaban === 'null' ? null : $request->jawaban;

        UjianJawabanSiswa::updateOrCreate([
            'ujian_siswa_id' => $attempt->id,
            'ujian_soal_id' => $request->soal_id,
        ], [
            'jawaban' => $jawabanVal,
        ]);

        return response()->json(['success' => true]);
    }

    /**
     * AJAX endpoint to decrement exit tolerance when student leaves exam.
     */
    public function kurangiToleransi(Request $request)
    {
        $siswa = auth()->user()->siswa;
        $request->validate([
            'ujian_id' => 'required|exists:ujians,id',
        ]);

        $attempt = UjianSiswa::where('ujian_id', $request->ujian_id)
            ->where('siswa_id', $siswa->id)
            ->where('status', 'sedang_mengerjakan')
            ->first();

        if (!$attempt) {
            return response()->json(['success' => false, 'message' => 'Ujian tidak aktif.'], 403);
        }

        if ($attempt->toleransi_keluar_sisa > 0) {
            $attempt->decrement('toleransi_keluar_sisa');
        }

        $blocked = false;
        if ($attempt->toleransi_keluar_sisa <= 0) {
            $attempt->update(['status' => 'diblokir']);
            $blocked = true;
        }

        return response()->json([
            'success' => true,
            'remaining' => $attempt->toleransi_keluar_sisa,
            'blocked' => $blocked
        ]);
    }

    /**
     * Submit exam.
     */
    public function selesai($id)
    {
        $siswa = auth()->user()->siswa;
        $attempt = UjianSiswa::where('ujian_id', $id)
            ->where('siswa_id', $siswa->id)
            ->where('status', 'sedang_mengerjakan')
            ->firstOrFail();

        return $this->prosesSelesai($attempt);
    }

    /**
     * Show blocked screen.
     */
    public function blocked($id)
    {
        $siswa = auth()->user()->siswa;
        $ujian = Ujian::findOrFail($id);
        $attempt = UjianSiswa::where('ujian_id', $id)
            ->where('siswa_id', $siswa->id)
            ->where('status', 'diblokir')
            ->firstOrFail();

        return view('siswa.ujian.blocked', compact('ujian', 'attempt'));
    }

    /**
     * Process calculating score and saving exam completion.
     */
    private function prosesSelesai(UjianSiswa $attempt)
    {
        $soals = UjianSoal::where('ujian_id', $attempt->ujian_id)->get();
        $jawabans = UjianJawabanSiswa::where('ujian_siswa_id', $attempt->id)
            ->pluck('jawaban', 'ujian_soal_id')
            ->toArray();

        $jumlahBenar = 0;
        $jumlahSalah = 0;

        foreach ($soals as $soal) {
            $jawabanSiswa = $jawabans[$soal->id] ?? null;
            if ($jawabanSiswa === $soal->jawaban_benar) {
                $jumlahBenar++;
            } else {
                $jumlahSalah++;
            }
        }

        $totalSoal = $soals->count();
        $nilai = $totalSoal > 0 ? ($jumlahBenar / $totalSoal) * 100 : 0;

        $attempt->update([
            'waktu_selesai' => now(),
            'nilai' => $nilai,
            'jumlah_benar' => $jumlahBenar,
            'jumlah_salah' => $jumlahSalah,
            'status' => 'selesai',
        ]);

        return redirect()->route('siswa.ujian.index')->with('success', 'Ujian selesai! Nilai Anda: ' . round($nilai, 2));
    }
}
