<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LocalDashboardController extends Controller
{
    public function __invoke(Request $request, string $section)
    {
        abort_unless(app()->environment('local') && config('app.local_dashboard_access') && in_array($request->server('REMOTE_ADDR'), ['127.0.0.1', '::1'], true), 404);
        abort_unless(in_array($section, ['training', 'website', 'home', 'consumables', 'calibration', 'equipment', 'contact'], true), 404);

        if (! Auth::check() || ! Auth::user()->hasRole('Superadmin')) {
            $admin = User::whereHas('roles', fn ($query) => $query->where('name', 'Superadmin')->where('guard_name', 'web'))->first();
            if (! $admin) {
                return redirect()->route('login')->withErrors(['email' => 'Akun Superadmin belum tersedia.']);
            }
            Auth::login($admin);
            $request->session()->regenerate();
        }

        if ($section === 'website') return redirect()->route('website-dashboard');
        if ($section === 'contact') return redirect()->route('website-content.edit', 'contact');
        return $section === 'training'
            ? redirect()->route('dashboard')
            : redirect()->route('website-content.edit', $section);
    }
}
