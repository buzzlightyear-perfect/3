<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Dashboard khusus Administrator.
     */
    public function dashboard(): View
    {
        return view('admin.dashboard');
    }

    /**
     * Daftar pengguna yang terdaftar pada sistem.
     */
    public function users(): View
    {
        $daftar_user = User::latest()->get();

        return view('admin.users', compact('daftar_user'));
    }
}
