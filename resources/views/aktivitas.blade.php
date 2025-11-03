@extends('layouts.main')
@section('title', 'Aktivitas')

@section('content')
    <h2 class="text-4xl font-bold uppercase mb-8 text-white border-b-2 border-gray-700 pb-4">AKTIVITAS</h2>
    
    <div class="mb-6 flex space-x-3">
        
        <a href="{{ route('aktivitas.crud.create') }}" class="inline-block bg-cyan-600 hover:bg-cyan-700 text-white font-bold py-2 px-4 rounded transition duration-200">
            + Tambah Aktivitas Baru
        </a>

        <a href="{{ route('aktivitas.crud.index') }}" class="inline-block bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition duration-200">
            Kelola Aktivitas
        </a>
        
    </div>

    <div class="space-y-4">
        @forelse ($aktivitas as $item)
            <div class="p-4 bg-gray-800 brutal-border border-l-4 border-cyan-400">
                <h3 class="text-xl font-bold text-white mb-1">// TASK-ID: {{ $item->id }}</h3>
                <h3 class="text-xl font-bold text-white">{{ $item->judul }}</h3>
                <p class="text-gray-400 text-sm mt-1"> > {{ $item->deskripsi }}</p>
            </div>
        @empty
            <div class="p-8 bg-gray-800 brutal-border text-center">
                <p class="text-red-500 mb-3">Tidak Ada Aktivitas.</p>
                <p class="text-gray-400 mb-4">Tidak ada aktivitas yang ditemukan.</p>
                
                <a href="{{ route('aktivitas.crud.create') }}" class="inline-block bg-cyan-600 hover:bg-cyan-700 text-white font-bold py-2 px-4 rounded transition duration-200 mt-2">
                    Mulai Tambah Aktivitas Sekarang!
                </a>
            </div>
        @endforelse
    </div>
@endsection