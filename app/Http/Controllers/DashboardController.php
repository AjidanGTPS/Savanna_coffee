<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(): RedirectResponse
    {
        $user = auth()->user();

        return match ($user->peran) {
            'admin'   => redirect()->route('admin.produk.index'),
            'kasir'   => redirect()->route('kasir.meja'),
            'pelayan' => $this->tanpaHalaman(),
            'owner'   => redirect()->route('laporan.ringkasan'),
            'manajer' => redirect()->route('gudang.bahan-baku.index'),
            default   => redirect()->route('login'),
        };
    }

    /** Peran pelayan belum punya halaman sejak Kitchen Display dihapus. */
    private function tanpaHalaman(): RedirectResponse
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login')
            ->withErrors(['email' => 'Peran Pelayan belum memiliki halaman. Hubungi admin.']);
    }
}
