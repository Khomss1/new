<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Jawaban;
use Illuminate\Support\Facades\Auth;

class BadanPublikController extends Controller
{
    /**
     * Dashboard Badan Publik
     */
    /**
 * Halaman Admin: Daftar Lengkap Badan Publik (Dengan Filter & Pencarian)
 */
public function index(Request $request)
{
    // 1. Query Dasar: Ambil User BP beserta Kelas
    $query = User::where('role', 'bp')->with('kelas');

    // 2. Logic Pencarian (Search)
    if ($request->has('search')) {
        $keyword = $request->search;
        $query->where(function ($q) use ($keyword) {
            $q->where('name', 'LIKE', '%' . $keyword . '%')
              ->orWhere('nipd', 'LIKE', '%' . $keyword . '%');
        });
    }

    // 3. Logic Filter Kategori
    if ($request->has('kelas')) {
        $query->where('id_kelas', $request->kelas);
    }

    // 4. Urutkan & Paginasi (10 data per halaman)
    $bps = $query->orderBy('created_at', 'desc')->paginate(10);

    // 5. Ambil Daftar Kelas untuk Dropdown Filter
    $kelasList = \App\Models\Kelas::all();

    return view('admin.bp_list', compact('bps', 'kelasList'));
}

    /**
     * Halaman Kuesioner (Dengan Logika Penguncian)
     */
    public function kuesioner()
    {
    $user = Auth::user();

    // Status yang BOLEH mengisi kuesioner:
    // 1. Belum Mengisi (Baru)
    // 2. Dikembalikan (Revisi dari admin)
    $allowedStatuses = ['Belum Mengisi', 'Dikembalikan'];

    // Cek Status: Jika TIDAK ada di daftar boleh, tendang ke dashboard
    if (!in_array($user->status, $allowedStatuses)) {
        return redirect()->route('bp.dashboard')->with('error', 'Kuesioner tidak dapat diisi. Status saat ini: ' . $user->status);
    }

    // Jika lolos, ambil data pertanyaan
    $idKelas = $user->id_kelas;
    $questions = Question::where('id_kelas', $idKelas)->get();
    
    // Ambil Jawaban Lama (Untuk Mode Edit Revisi)
    $answers = Jawaban::where('user_id', Auth::id())->get()->keyBy('question_id');
    
    return view('bp.kuesioner', compact('questions', 'answers'));
}

    /**
     * Submit Jawaban (Handle Revisi & Pengiriman Baru)
     */
    public function submit(Request $request)
    {
        foreach ($request->question_id as $key => $value) {
            $filePath = null;
            
            $answerText = $request->input('text_' . $value);
            $link = $request->input('link_' . $value);

            if ($link) {
                $answerText = $answerText . ' | Link: ' . $link;
            }

            if ($request->hasFile('file_' . $value)) {
                $file = $request->file('file_' . $value);
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads'), $fileName);
                $filePath = 'uploads/' . $fileName;
            }

            // Simpan atau Update Jawaban
            Jawaban::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'question_id' => $value
                ],
                [
                    'jawaban_text' => $answerText,
                    'jawaban_file' => $filePath
                ]
            );
        }

        // Logika Update Status User
        $user = Auth::user();
        $currentStatus = $user->status;

        // Jika Status sebelumnya 'Dikembalikan', ubah jadi 'Telah Diperbaiki'
        // (Ini yang memicu tombol 'Finalisasi' muncul di Admin)
        if ($currentStatus === 'Dikembalikan') {
            $newStatus = 'Telah Diperbaiki';
        } else {
            // Submit biasa pertama kali (atau kondisi lain)
            $newStatus = 'Menunggu Verifikasi';
        }

        $user->update(['status' => $newStatus]);

        return redirect()->route('bp.dashboard')->with('success', 'Kuesioner berhasil disubmit');
    }
}