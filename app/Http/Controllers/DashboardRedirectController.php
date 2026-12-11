<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardRedirectController extends Controller
{
    /**
     * Redirect authenticated users to their role-specific portal.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->hasRole('tutor')) {
            return redirect()->route('teacher.dashboard');
        }

        if ($user->hasRole('siswa')) {
            return redirect()->route('student.dashboard');
        }

        abort(403, 'Akun Anda tidak memiliki hak akses ke portal manapun.');
    }
}

