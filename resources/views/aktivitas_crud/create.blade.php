@extends('layouts.main')
@section('title', 'Tambah Aktivitas')

@section('content')
    <h2 class="text-4xl font-bold uppercase mb-8 text-white border-b-2 border-gray-700 pb-4">TAMBAH AKTIVITAS BARU</h2>

    <div class="p-6 bg-gray-800 brutal-border max-w-2xl mx-auto">
        <form action="{{ route('aktivitas.crud.store') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label for="judul" class="block text-sm font-medium text-gray-400">Judul Aktivitas</label>
                <input type="text" id="judul" name="judul" value="{{ old('judul') }}" required 
                       class="mt-1 block w-full bg-gray-900 border border-gray-700 text-white p-2.5 focus:ring-cyan-500 focus:border-cyan-500 @error('judul') border-red-500 @enderror">
                @error('judul')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-6">
                <label for="deskripsi" class="block text-sm font-medium text-gray-400">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" required 
                          class="mt-1 block w-full bg-gray-900 border border-gray-700 text-white p-2.5 focus:ring-cyan-500 focus:border-cyan-500 @error('deskripsi') border-red-500 @enderror">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="flex justify-end space-x-3">
                <a href="{{ route('aktivitas.crud.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition duration-200">Batal</a>
                <button type="submit" class="bg-cyan-600 hover:bg-cyan-700 text-white font-bold py-2 px-4 rounded transition duration-200">Simpan Aktivitas</button>
            </div>
        </form>
    </div>
@endsection