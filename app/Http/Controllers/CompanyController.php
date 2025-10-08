<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
class CompanyController extends Controller
{
    public function index(Request $request)
{
    $filters = $request->only('search', 'location');

    $companies = \App\Models\Company::withCount('jobs')
                    ->when($request->input('search'), function ($query, $search) {
                        $query->where('name', 'like', "%{$search}%");
                    })
                    ->when($request->input('location'), function ($query, $location) {
                        $query->where('location', 'like', "%{$location}%");
                    })
                    ->latest()
                    ->paginate(12)
                    ->withQueryString();

    return Inertia::render('Company/Index', [
        'companies' => $companies,
        'filters' => $filters,
    ]);
}
    /**
     * Show the form for creating a new company profile.
     */
    public function create()
    {
        return Inertia::render('Company/Create');
    }

    /**
     * Store a newly created company profile in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi input, termasuk file logo
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'description' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'], // Validasi untuk gambar
        ]);

        // 2. Cek jika ada file logo yang diunggah
        if ($request->hasFile('logo')) {
            // Simpan file di dalam folder 'storage/app/public/logos'
            // dan simpan path-nya ke dalam variabel $validated
            $path = $request->file('logo')->store('logos', 'public');
            $validated['logo'] = $path;
        }

        // 3. Buat profil perusahaan menggunakan relasi dari user yang login
        $request->user()->company()->create($validated);

        // 4. Arahkan ke dasbor perusahaan dengan pesan sukses
        return Redirect::route('company.dashboard')->with('success', 'Company profile successfully created.');
    }
    public function edit(Request $request)
    {
        // Ambil data perusahaan yang terhubung dengan pengguna yang login
        $company = $request->user()->company;

        // Kirim data ke komponen Inertia 'Company/Edit'
        return Inertia::render('Company/Edit', [
            'company' => $company,
        ]);
    }

    /**
     * Memperbarui profil perusahaan di dalam database.
     */
    public function update(Request $request)
    {
        // Ambil data perusahaan milik pengguna
        $company = $request->user()->company;

        // Validasi input
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'description' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        // Cek jika ada file logo baru yang diunggah
        if ($request->hasFile('logo')) {
            // Hapus logo lama jika ada
            if ($company->logo) {
                Storage::disk('public')->delete($company->logo);
            }
            // Simpan logo baru dan perbarui path-nya
            $path = $request->file('logo')->store('logos', 'public');
            $validated['logo'] = $path;
        }

        // Update data perusahaan
        $company->update($validated);

        // Arahkan kembali ke halaman edit dengan pesan sukses
        return Redirect::route('company.profile.edit')->with('success', 'Profile updated successfully.');
    }

}
