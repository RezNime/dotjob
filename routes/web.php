<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Models\Company;
use App\Http\Controllers\JobController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Company\DashboardController;
// 🟢 Tambahkan route test & public create paling atas, SEBELUM apa pun
Route::get('/jobs/create', [JobController::class, 'create']);
Route::get('/jobs/create-public', [JobController::class, 'create']);

// 🧪 Coba route paling dasar untuk memastikan web middleware aktif
Route::get('/check-web', function () {
    return [
        'web_middleware_active' => app()->bound('session'),
        'csrf_token' => csrf_token(),
    ];
});
/*
|--------------------------------------------------------------------------
| Rute Publik
|--------------------------------------------------------------------------
*/
Route::get('/test', function () {
    try {
        $controller = new \App\Http\Controllers\JobController();
        return 'SUCCESS: File JobController BERHASIL dibaca dan dimuat!';
    } catch (\Throwable $e) {
        return 'ERROR: ' . $e->getMessage();
    }
});

// 🏠 Halaman utama
Route::get('/', function () {
    $featuredCompanies = Company::withCount('jobs')
        ->orderByDesc('jobs_count')
        ->take(10)
        ->get();

    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'featuredCompanies' => $featuredCompanies,
    ]);
})->name('welcome');

// 🧭 Route publik
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');
Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');

// ✅ Jadikan create job publik sementara
Route::get('/jobs/create', [JobController::class, 'create'])->name('jobs.create');
Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');

/*
|--------------------------------------------------------------------------
| Rute Terautentikasi
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // --- Profil pengguna ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::patch('/profile/details', [ProfileController::class, 'updateDetails'])->name('profile.updateDetails');
    Route::get('/profile/applications', [ProfileController::class, 'applications'])->name('profile.applications');
    Route::post('/jobs/{job}/apply', [JobController::class, 'apply'])->name('jobs.apply');

    // --- Perusahaan dengan profil (aktifkan nanti kembali) ---
    Route::middleware(['is-company', 'has-company-profile'])
        ->prefix('company')
        ->name('company.')
        ->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
            Route::post('/applications/{jobId}/{userId}/accept', [DashboardController::class, 'acceptApplication'])->name('application.accept');
            Route::get('/profile/edit', [CompanyController::class, 'edit'])->name('profile.edit');
            Route::post('/profile/update', [CompanyController::class, 'update'])->name('profile.update');
        });
        Route::middleware(['auth', 'is-company'])->group(function () {
    Route::get('/company/create', [CompanyController::class, 'create'])->name('company.create');
    Route::post('/company/store', [CompanyController::class, 'store'])->name('company.store');
});

});

require __DIR__ . '/auth.php';
