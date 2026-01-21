<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class EvaluationController extends Controller
{
    /**
     * Halaman Daftar Hasil Kuesioner
     */
    public function index()
    {
        // Ambil Data BP beserta Kategori dan Jumlah Jawaban
        $query = User::where('role', 'bp')
                     ->with('kelas')
                     ->withCount('jawaban')
                     ->orderBy('created_at', 'desc');

        $data = $query->get(); // Kita ubah $bps jadi $data
        
        return view('admin.verifikasi', ['data' => $data]); // Kirim variabel $data
    }

    /**
     * Halaman Detail Jawaban per BP
     */
    public function show($id)
    {
        $data = User::with(['kelas', 'jawaban.question'])->findOrFail($id);
        return view('admin.verifikasi_detail', ['data' => $data]);
    }

    /**
     * Finalisasi Verifikasi & Beri Nilai Akhir
     */
    public function finalizeScore(Request $request, $id)
    {
        $bp = User::findOrFail($id);
        
        // Ambil Input Nilai
        $score_digitalisasi = $request->score_digitalisasi;
        $score_jenis = $request->score_jenis;
        $score_kualitas = $request->score_kualitas;
        $score_komitmen = $request->score_komitmen;
        $score_sarana = $request->score_sarana;

        // Hitung Total
        $totalScore = ($score_digitalisasi + $score_jenis + $score_kualitas + $score_komitmen + $score_sarana) / 5;

        // Simpan Nilai & Status
        $bp->total_score = $totalScore;
        $bp->status = 'Terverifikasi'; 
        
        $bp->save();

        return redirect()->route('evaluasi.show', $id)->with('success', 'Nilai berhasil disimpan. Status Responden: Terverifikasi.');
    }
}