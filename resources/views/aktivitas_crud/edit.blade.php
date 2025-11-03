@extends('layouts.main')
@section('title', 'Edit Aktivitas')

@section('content')
    <h2 class="text-4xl font-bold uppercase mb-8 text-white border-b-2 border-gray-700 pb-4">EDIT AKTIVITAS</h2>

    <div class="p-6 bg-gray-800 brutal-border max-w-2xl mx-auto border-l-4 border-cyan-400">
        <form action="{{ route('aktivitas.crud.update', ['aktivitas' => $aktivitas_crud]) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label for="judul" class="block text-sm font-medium text-gray-400">Judul Aktivitas</label>
                <input type="text" id="judul" name="judul" value="{{ old('judul', $aktivitas_crud->judul) }}" required 
                       class="mt-1 block w-full bg-gray-900 border border-gray-700 text-white p-2.5 focus:ring-cyan-500 focus:border-cyan-500 @error('judul') border-red-500 @enderror">
                @error('judul')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-6">
                <label for="deskripsi" class="block text-sm font-medium text-gray-400">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" required 
                          class="mt-1 block w-full bg-gray-900 border border-gray-700 text-white p-2.5 focus:ring-cyan-500 focus:border-cyan-500 @error('deskripsi') border-red-500 @enderror">{{ old('deskripsi', $aktivitas_crud->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-8 p-3 bg-gray-900 border border-gray-700 rounded">
                <div class="flex items-center">
                    
                    <input type="hidden" name="status" value="Belum">

                    <input id="status-selesai" name="status" type="checkbox" value="Selesai"
                           class="w-4 h-4 text-cyan-500 bg-gray-800 border-gray-600 rounded focus:ring-cyan-500"
                           {{ old('status', $aktivitas_crud->status) == 'Selesai' ? 'checked' : '' }}>
                           
                    <label for="status-selesai" class="ml-2 text-sm font-medium text-white">
                        Aktivitas Telah Selesai
                    </label>
                </div>
            </div>
            
            <div class="flex justify-end space-x-3">
                <a href="{{ route('aktivitas.crud.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition duration-200">Batal</a>
                <button type="submit" class="bg-cyan-600 hover:bg-cyan-700 text-white font-bold py-2 px-4 rounded transition duration-200">Perbarui Aktivitas</button>
            </div>
        </form>
    </div>
@endsection