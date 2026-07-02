<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Ujian;
use App\Models\UjianSoal;
use App\Models\UjianSiswa;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\JadwalPelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UjianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Ujian::where('guru_id', auth()->id())->with('kelas', 'mapel');

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('judul', 'like', "%{$search}%");
        }

        if ($request->has('kelas_id') && !empty($request->kelas_id)) {
            $query->where('kelas_id', $request->kelas_id);
        }

        $ujians = $query->orderBy('tanggal_mulai', 'desc')->paginate(10)->withQueryString();

        // Get classes and mapels taught by this guru
        $mapels = MataPelajaran::where('guru_id', auth()->id())->get();
        $mapelIds = $mapels->pluck('id');
        $kelasIds = JadwalPelajaran::whereIn('mapel_id', $mapelIds)->pluck('kelas_id')->unique();
        $kelas = Kelas::whereIn('id', $kelasIds)->orderBy('tingkat', 'asc')->orderBy('nama_kelas', 'asc')->get();

        return view('guru.ujian.index', compact('ujians', 'kelas', 'mapels'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $mapels = MataPelajaran::where('guru_id', auth()->id())->get();
        $mapelIds = $mapels->pluck('id');
        $kelasIds = JadwalPelajaran::whereIn('mapel_id', $mapelIds)->pluck('kelas_id')->unique();
        $kelas = Kelas::whereIn('id', $kelasIds)->orderBy('tingkat', 'asc')->orderBy('nama_kelas', 'asc')->get();

        return view('guru.ujian.create', compact('kelas', 'mapels'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:150',
            'deskripsi' => 'nullable',
            'kelas_id' => 'required|exists:kelas,id',
            'mapel_id' => 'required|exists:mata_pelajaran,id',
            'tanggal_mulai' => 'required|date',
            'durasi' => 'required|integer|min:1',
            'status' => 'required|in:draft,aktif,selesai',
            'require_exambro' => 'boolean',
            'max_toleransi_keluar' => 'required|integer|min:0|max:10',
        ]);

        // Verify authorization
        $allowedMapels = MataPelajaran::where('guru_id', auth()->id())->pluck('id')->toArray();
        if (!in_array($request->mapel_id, $allowedMapels)) {
            return redirect()->back()->withInput()->with('error', 'Mata pelajaran tidak valid.');
        }

        $allowedKelasIds = JadwalPelajaran::whereIn('mapel_id', $allowedMapels)->pluck('kelas_id')->unique()->toArray();
        if (!in_array($request->kelas_id, $allowedKelasIds)) {
            return redirect()->back()->withInput()->with('error', 'Kelas tidak valid.');
        }

        Ujian::create([
            'guru_id' => auth()->id(),
            'kelas_id' => $request->kelas_id,
            'mata_pelajaran_id' => $request->mapel_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'tanggal_mulai' => $request->tanggal_mulai,
            'durasi' => $request->durasi,
            'status' => $request->status,
            'require_exambro' => $request->has('require_exambro') ? true : false,
            'max_toleransi_keluar' => $request->max_toleransi_keluar,
        ]);

        return redirect()->route('guru.ujian.index')->with('success', 'Ujian berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ujian $ujian)
    {
        if ($ujian->guru_id !== auth()->id()) {
            abort(403);
        }

        $ujian->load('kelas', 'mapel', 'soals');

        // Fetch students who have attempted this exam
        $ujianSiswas = UjianSiswa::where('ujian_id', $ujian->id)
            ->with('siswa.kelas')
            ->orderBy('nilai', 'desc')
            ->get();

        return view('guru.ujian.show', compact('ujian', 'ujianSiswas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ujian $ujian)
    {
        if ($ujian->guru_id !== auth()->id()) {
            abort(403);
        }

        $mapels = MataPelajaran::where('guru_id', auth()->id())->get();
        $mapelIds = $mapels->pluck('id');
        $kelasIds = JadwalPelajaran::whereIn('mapel_id', $mapelIds)->pluck('kelas_id')->unique();
        $kelas = Kelas::whereIn('id', $kelasIds)->orderBy('tingkat', 'asc')->orderBy('nama_kelas', 'asc')->get();

        return view('guru.ujian.edit', compact('ujian', 'kelas', 'mapels'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ujian $ujian)
    {
        if ($ujian->guru_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'judul' => 'required|max:150',
            'deskripsi' => 'nullable',
            'kelas_id' => 'required|exists:kelas,id',
            'mapel_id' => 'required|exists:mata_pelajaran,id',
            'tanggal_mulai' => 'required|date',
            'durasi' => 'required|integer|min:1',
            'status' => 'required|in:draft,aktif,selesai',
            'require_exambro' => 'boolean',
            'max_toleransi_keluar' => 'required|integer|min:0|max:10',
        ]);

        // Verify authorization
        $allowedMapels = MataPelajaran::where('guru_id', auth()->id())->pluck('id')->toArray();
        if (!in_array($request->mapel_id, $allowedMapels)) {
            return redirect()->back()->withInput()->with('error', 'Mata pelajaran tidak valid.');
        }

        $allowedKelasIds = JadwalPelajaran::whereIn('mapel_id', $allowedMapels)->pluck('kelas_id')->unique()->toArray();
        if (!in_array($request->kelas_id, $allowedKelasIds)) {
            return redirect()->back()->withInput()->with('error', 'Kelas tidak valid.');
        }

        $ujian->update([
            'kelas_id' => $request->kelas_id,
            'mata_pelajaran_id' => $request->mapel_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'tanggal_mulai' => $request->tanggal_mulai,
            'durasi' => $request->durasi,
            'status' => $request->status,
            'require_exambro' => $request->has('require_exambro') ? true : false,
            'max_toleransi_keluar' => $request->max_toleransi_keluar,
        ]);

        return redirect()->route('guru.ujian.show', $ujian->id)->with('success', 'Ujian berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ujian $ujian)
    {
        if ($ujian->guru_id !== auth()->id()) {
            abort(403);
        }

        // Delete all question images
        foreach ($ujian->soals as $soal) {
            if ($soal->gambar) {
                Storage::disk('public')->delete($soal->gambar);
            }
        }

        $ujian->delete();

        return redirect()->route('guru.ujian.index')->with('success', 'Ujian berhasil dihapus.');
    }

    /*
     * Question Management
     */

    public function soalCreate(Ujian $ujian)
    {
        if ($ujian->guru_id !== auth()->id()) {
            abort(403);
        }

        return view('guru.ujian.soal_create', compact('ujian'));
    }

    public function soalStore(Request $request, Ujian $ujian)
    {
        if ($ujian->guru_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'pertanyaan' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'opsi_a' => 'required',
            'opsi_b' => 'required',
            'opsi_c' => 'required',
            'opsi_d' => 'required',
            'opsi_e' => 'required',
            'jawaban_benar' => 'required|in:A,B,C,D,E',
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
            $gambarPath = $file->storeAs('ujian', $filename, 'public');
        }

        UjianSoal::create([
            'ujian_id' => $ujian->id,
            'pertanyaan' => $request->pertanyaan,
            'gambar' => $gambarPath,
            'opsi_a' => $request->opsi_a,
            'opsi_b' => $request->opsi_b,
            'opsi_c' => $request->opsi_c,
            'opsi_d' => $request->opsi_d,
            'opsi_e' => $request->opsi_e,
            'jawaban_benar' => $request->jawaban_benar,
        ]);

        return redirect()->route('guru.ujian.show', $ujian->id)->with('success', 'Soal berhasil ditambahkan.');
    }

    public function soalEdit(UjianSoal $soal)
    {
        $ujian = $soal->ujian;
        if ($ujian->guru_id !== auth()->id()) {
            abort(403);
        }

        return view('guru.ujian.soal_edit', compact('soal', 'ujian'));
    }

    public function soalUpdate(Request $request, UjianSoal $soal)
    {
        $ujian = $soal->ujian;
        if ($ujian->guru_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'pertanyaan' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'opsi_a' => 'required',
            'opsi_b' => 'required',
            'opsi_c' => 'required',
            'opsi_d' => 'required',
            'opsi_e' => 'required',
            'jawaban_benar' => 'required|in:A,B,C,D,E',
        ]);

        $gambarPath = $soal->gambar;
        if ($request->hasFile('gambar')) {
            // Delete old image if exists
            if ($soal->gambar) {
                Storage::disk('public')->delete($soal->gambar);
            }
            $file = $request->file('gambar');
            $filename = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
            $gambarPath = $file->storeAs('ujian', $filename, 'public');
        }

        $soal->update([
            'pertanyaan' => $request->pertanyaan,
            'gambar' => $gambarPath,
            'opsi_a' => $request->opsi_a,
            'opsi_b' => $request->opsi_b,
            'opsi_c' => $request->opsi_c,
            'opsi_d' => $request->opsi_d,
            'opsi_e' => $request->opsi_e,
            'jawaban_benar' => $request->jawaban_benar,
        ]);

        return redirect()->route('guru.ujian.show', $ujian->id)->with('success', 'Soal berhasil diperbarui.');
    }

    public function soalDestroy(UjianSoal $soal)
    {
        $ujian = $soal->ujian;
        if ($ujian->guru_id !== auth()->id()) {
            abort(403);
        }

        if ($soal->gambar) {
            Storage::disk('public')->delete($soal->gambar);
        }

        $soal->delete();

        return redirect()->route('guru.ujian.show', $ujian->id)->with('success', 'Soal berhasil dihapus.');
    }

    /**
     * Reset a student's exam attempt.
     */
    public function resetSiswa($id)
    {
        $ujianSiswa = UjianSiswa::findOrFail($id);
        $ujian = $ujianSiswa->ujian;

        if ($ujian->guru_id !== auth()->id()) {
            abort(403);
        }

        // Delete all student answers for this attempt
        $ujianSiswa->jawabans()->delete();

        // Delete the attempt record itself
        $ujianSiswa->delete();

        return redirect()->route('guru.ujian.show', $ujian->id)->with('success', 'Percobaan ujian siswa berhasil direset.');
    }
}
