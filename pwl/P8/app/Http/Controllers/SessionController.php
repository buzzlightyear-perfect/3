<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SessionController extends Controller
{
    /**
     * Baca data session yang tersimpan.
     */
    public function index(Request $request): View
    {
        $role = $request->session()->get('role');
        $username = session('username', 'Tamu');
        $punyaRole = $request->session()->has('role');

        return view('session.index', compact('role', 'username', 'punyaRole'));
    }

    /**
     * Simpan data session sebagai Administrator.
     */
    public function masukAdmin(Request $request): RedirectResponse
    {
        $request->session()->put('user_id', 1);
        session(['role' => 'admin', 'username' => 'fatan']);
        $request->session()->flash('status', 'Session berhasil disimpan sebagai Administrator.');

        return redirect()->route('session.index');
    }

    /**
     * Simpan data session sebagai pengguna biasa.
     */
    public function masukUser(Request $request): RedirectResponse
    {
        $request->session()->put('user_id', 2);
        session(['role' => 'user', 'username' => 'tamu']);

        return redirect()->route('session.index');
    }

    /**
     * Hapus kunci 'role' dari session.
     */
    public function hapusRole(Request $request): RedirectResponse
    {
        $request->session()->forget('role');

        return redirect()->route('session.index');
    }

    /**
     * Hapus seluruh data session.
     */
    public function flush(Request $request): RedirectResponse
    {
        $request->session()->flush();

        return redirect()->route('session.index');
    }
}
