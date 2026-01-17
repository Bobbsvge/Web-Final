<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JournalSubmissionController extends Controller
{
    public function index()
    {
        return view('Ajukan-Jurnal-TA');
    }

    public function store(Request $request)
    {
        // Validate the form data
        $validator = Validator::make($request->all(), [
            'nama_lengkap' => 'required|string|max:255',
            'nim' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'no_hp' => 'nullable|string|max:15',
            'nama_pembimbing' => 'required|string|max:255',
            'nip_pembimbing' => 'nullable|string|max:50',
            'judul_jurnal' => 'required|string|max:500',
            'abstrak' => 'required|string|max:2000',
            'keywords' => 'required|string|max:500',
            'tanggal_pengajuan' => 'required|date',
            'file_naskah' => 'required|file|mimes:pdf|max:10240', // 10MB
            'file_surat_pengesahan' => 'required|file|mimes:pdf|max:5120', // 5MB
            'file_bukti_sidang' => 'nullable|file|mimes:pdf|max:5120', // 5MB
            'persetujuan' => 'required|accepted',
        ], [
            'persetujuan.accepted' => 'Anda harus menyetujui pernyataan untuk melanjutkan.',
            'file_naskah.required' => 'Naskah jurnal wajib diunggah.',
            'file_surat_pengesahan.required' => 'Surat pengesahan pembimbing wajib diunggah.',
            'file_naskah.mimes' => 'Naskah jurnal harus berupa file PDF.',
            'file_surat_pengesahan.mimes' => 'Surat pengesahan harus berupa file PDF.',
            'file_bukti_sidang.mimes' => 'File bukti sidang harus berupa file PDF.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Process file uploads
        $filePaths = [];
        
        if ($request->hasFile('file_naskah')) {
            $filePaths['naskah'] = $request->file('file_naskah')->store('journal_submissions/naskah', 'public');
        }
        
        if ($request->hasFile('file_surat_pengesahan')) {
            $filePaths['surat_pengesahan'] = $request->file('file_surat_pengesahan')->store('journal_submissions/surat_pengesahan', 'public');
        }
        
        if ($request->hasFile('file_bukti_sidang')) {
            $filePaths['bukti_sidang'] = $request->file('file_bukti_sidang')->store('journal_submissions/bukti_sidang', 'public');
        }

        // Here you would typically save the submission data to the database
        // For now, we'll just simulate the success
        $submissionData = [
            'nama_lengkap' => $request->nama_lengkap,
            'nim' => $request->nim,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'nama_pembimbing' => $request->nama_pembimbing,
            'nip_pembimbing' => $request->nip_pembimbing,
            'judul_jurnal' => $request->judul_jurnal,
            'abstrak' => $request->abstrak,
            'keywords' => $request->keywords,
            'tanggal_pengajuan' => $request->tanggal_pengajuan,
            'file_paths' => $filePaths,
        ];

        // In a real application, you would save this to the database
        // DB::table('journal_submissions')->insert($submissionData);

        return redirect()->route('Submit-Artikel')
            ->with('success', 'Jurnal Tugas Akhir berhasil diajukan. Terima kasih atas kontribusi Anda.');
    }
}