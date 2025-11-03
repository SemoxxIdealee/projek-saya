@extends('layouts.main')

@section('title', 'Home')

@section('content')
    <div class="py-24 border-b-2 border-gray-700 mb-12">
        
        <p class="text-xl text-cyan-400 mb-4 tracking-widest uppercase">
             {{ $selamat_datang }}
        </p>
        
        <h1 class="text-6xl md:text-7xl font-bold text-white mb-8 leading-snug">
            Nothing Last.
            <br>
            Forever <span class="text-cyan-400">You jump</span>  <span class="text-cyan-400">And Feeder</span>.
        </h1>
        
        <p class="text-xl text-gray-400 mb-12 max-w-3xl">
            bissmillah & alhamdulillah
        </p>

        <div class="space-x-6">
            <a href="{{ route('aktivitas.crud.index') }}" class="inline-block px-8 py-3 bg-cyan-500 text-gray-900 font-bold text-base uppercase hover:bg-cyan-400 transition duration-300 brutal-border">
                [AKTIVITAS]
            </a>
            <a href="{{ route('kontak') }}" class="inline-block px-8 py-3 text-white font-bold text-base uppercase border-2 border-gray-500 hover:border-white transition duration-300">
                [CONTACT]
            </a>
        </div>
    </div>
@endsection