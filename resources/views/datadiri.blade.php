@extends('layouts.main')

@section('title', 'About')

@section('content')
    <h2 class="text-4xl font-bold uppercase mb-12 text-white border-b-2 border-gray-700 pb-4">DATA DIRI SAYA</h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="md:col-span-1 p-4 bg-gray-800 brutal-border">
            <h3 class="text-lg font-bold text-cyan-400 mb-3 uppercase">PHOTO GAMTNK</h3>
            <img 
                src="{{ asset($data['foto_path']) }}" 
                alt="Foto Diri" 
                class="w-full h-auto object-cover border border-gray-700"
            >
            <p class="mt-3 text-xs text-gray-500">// {{ $data['nama'] }} - ONLINE</p>
        </div>

        <div class="md:col-span-2">
            <h3 class="text-3xl font-bold mb-4 text-white">TENTANG SAYA</h3>
            <p class="text-lg text-gray-400 mb-8 leading-relaxed border-l-4 border-cyan-400 pl-4 bg-gray-800 p-4">
               Halo! Saya Dimas Wahyu Ramadhani. Seorang Mahasiswa Teknik Informatika Semester 5 dari [Nama Universitas] yang bersemangat dalam dunia teknologi. Fokus saya adalah menggabungkan kemampuan Desain Kreatif dengan pemahaman teknis informatika untuk menghasilkan solusi yang berdampak. Saya juga memiliki pengalaman dalam Project Management dan Event Organization (EO), yang melengkapi keterampilan teknis dengan kemampuan kepemimpinan dan organisasi. Saya berorientasi pada hasil dan siap berkontribusi dalam tim yang inovatif
            </p>

            <h3 class="text-2xl font-bold mt-10 mb-4 text-white uppercase">INFO</h3>
            <div class="divide-y divide-gray-700 brutal-border">
                <div class="flex justify-between py-3 px-4 bg-gray-800">
                    <span class="font-bold text-sm uppercase tracking-wider text-gray-400">NAMA</span> 
                    <span class="text-white">{{ $data['nama'] }}</span>
                </div>
                <div class="flex justify-between py-3 px-4 bg-gray-800">
                    <span class="font-bold text-sm uppercase tracking-wider text-gray-400">USIA</span> 
                    <span class="text-white">{{ $data['usia'] }} Years</span>
                </div>
                <div class="flex justify-between py-3 px-4 bg-gray-800">
                    <span class="font-bold text-sm uppercase tracking-wider text-gray-400">HOBI</span> 
                    <span class="text-white">{{ $data['hobi'] }}</span>
                </div>
            </div>
        </div>
    </div>
@endsection