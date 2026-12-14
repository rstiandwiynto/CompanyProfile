<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __invoke(): View
    {
        $profile = CompanyProfile::firstOrFail();

        return view('public.profile', [
            'profile' => $profile,
        ]);
    }
}
