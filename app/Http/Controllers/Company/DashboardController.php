<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DashboardController extends Controller
{
    /**
     * Menampilkan dasbor perusahaan.
     */
    public function index()
    {
        // 1. Dapatkan perusahaan yang terhubung dengan pengguna yang login
        $company = Auth::user()->company;

        // 2. Jika perusahaan tidak ada, mungkin arahkan ke halaman pembuatan profil perusahaan
        if (!$company) {
            return redirect()->route('company.create')->with('warning', 'Please create your company profile first.');
        }

        // 3. Ambil semua lowongan dari perusahaan tersebut,
        //    dan muat relasi 'applicants' (para pelamar) untuk setiap lowongan.
        $jobs = $company->jobs()->with('applicants')->latest()->get();

        // 4. Kirim data ke komponen Inertia Vue
        return Inertia::render('Company/Dashboard', [
            'company' => $company,
            'jobs' => $jobs,
        ]);
    }

    /**
     * Fungsi untuk menerima lamaran (Contoh).
     */
    public function acceptApplication(Request $request, $jobId, $userId)
{
    $company = $request->user()->company;

    // Temukan pekerjaan milik perusahaan tersebut
    $job = $company->jobs()->findOrFail($jobId);
    
    // Update status di tabel pivot menjadi 'accepted'
    $job->applicants()->updateExistingPivot($userId, [
        'status' => 'accepted',
    ]);

    return back()->with('success', 'Lamaran berhasil diterima!');
}
}