<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $nama = "Dimas Wahyu Ramadhani"; // Ganti dengan namamu
        $email = "DimasWhyu@example.com"; // Ganti dengan emailmu
        $bio = "Saya adalah seorang mahasiswa Teknik Informatika yang senang belajar dan mengikuti perkembangan industri IT."; // Ganti dengan biomu

        return view('profile', compact('nama', 'email', 'bio'));
    }
}