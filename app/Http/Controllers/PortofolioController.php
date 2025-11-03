<?php

namespace App\Http\Controllers;

use App\Models\Aktivitas;

use Illuminate\Http\Request;

class PortofolioController extends Controller
{
    public function beranda()
    {
        $selamat_datang = "Selamat Datang di Portofolio Saya!";
        return view('beranda', compact('selamat_datang'));
    }

    public function dataDiri()
    {
        $data = [
            'nama' => 'Dimas Wahyu Ramadhani',
            'usia' => 21,
            'hobi' => 'Main Game',
            'foto_path' => 'img/foto-anda.jpg' 
        ];
        return view('datadiri', compact('data'));
    }

    public function aktivitas()
    {
        $aktivitas = Aktivitas::orderBy('id', 'desc')->get();

        return view('aktivitas', compact('aktivitas'));
    }

public function kontak()
    {
        $kontak = [
            'wa_number' => '6285156622404', 
            'email' => 'dimas@email.com',
            'github' => 'github.com/dimasusername'
        ];
        
        return view('kontak', compact('kontak'));
    }
}