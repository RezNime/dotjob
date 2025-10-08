<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): Response
{
    // Ambil 5 lowongan terbaru untuk ditampilkan di sidebar
    $recentJobs = \App\Models\Job::with('company')->latest()->take(5)->get();

    return Inertia::render('Profile/Edit', [
        'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
        'status' => session('status'),
        'profile' => $request->user()->profile,
        'recentJobs' => $recentJobs, // <-- KIRIM DATA BARU
    ]);
}

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit');
    }
    public function updateDetails(Request $request)
{
    // 1. Validasi input
    $validated = $request->validate([
        'headline' => ['string', 'max:255', 'nullable'],
        'bio' => ['string', 'nullable'],
        'location' => ['string', 'max:255', 'nullable'],
        'website_url' => ['url', 'max:255', 'nullable'],
    ]);

    // 2. Update data profil
    $request->user()->profile()->update($validated);

    // 3. Kembalikan ke halaman profil dengan pesan sukses
    return Redirect::route('profile.edit')->with('status', 'profile-details-updated');
}
    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
    public function applications(Request $request)
{
    $appliedJobs = $request->user()
                         ->appliedJobs()
                         ->with('company')
                         ->latest()
                         ->paginate(10);

    return Inertia::render('Profile/Applications', [
        'appliedJobs' => $appliedJobs,
    ]);
}
}
