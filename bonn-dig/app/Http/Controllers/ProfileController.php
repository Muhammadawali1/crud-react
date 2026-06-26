<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profile user (dummy/basic)
     */
    public function index()
    {
        $user = Auth::user(); // ambil data user login
        return view('components.profile', compact('user'));
    }
}