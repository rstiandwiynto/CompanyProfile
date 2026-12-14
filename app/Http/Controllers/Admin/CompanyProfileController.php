<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateCompanyProfileRequest;
use App\Models\CompanyProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CompanyProfileController extends Controller
{
    public function edit(): View
    {
        $profile = CompanyProfile::firstOrFail();

        return view('admin.profile.edit', [
            'profile' => $profile,
        ]);
    }

    public function update(UpdateCompanyProfileRequest $request): RedirectResponse
    {
        $profile = CompanyProfile::firstOrFail();
        $profile->update($request->validated());

        return redirect()->route('admin.profile.edit')
            ->with('success', 'Profil perusahaan berhasil diperbarui.');
    }
}
