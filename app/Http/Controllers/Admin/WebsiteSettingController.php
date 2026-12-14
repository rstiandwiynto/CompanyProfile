<?php

namespace App\Http\Controllers\Admin;

use App\Concerns\HandlesUploadedMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateWebsiteSettingRequest;
use App\Models\WebsiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WebsiteSettingController extends Controller
{
    use HandlesUploadedMedia;

    public function edit(): View
    {
        $setting = WebsiteSetting::firstOrFail();

        return view('admin.settings.edit', [
            'setting' => $setting,
        ]);
    }

    public function update(UpdateWebsiteSettingRequest $request): RedirectResponse
    {
        $setting = WebsiteSetting::firstOrFail();
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo'] = $this->replacePublicFile($request->file('logo'), 'settings', $setting->logo);
        }

        $setting->update($data);

        return redirect()->route('admin.settings.edit')
            ->with('success', 'Pengaturan informasi website berhasil diperbarui.');
    }
}
