<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return match($user->role) {
            'admin'    => redirect()->route('admin.pegawai.index'),
            'pimpinan' => redirect()->route('pimpinan.dashboard'),
            default    => redirect()->route('pegawai.profil'),
        };
    }
}
