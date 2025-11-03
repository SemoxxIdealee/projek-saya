@extends('layouts.main')
@section('title', 'Manajemen Aktivitas')

@section('content')
    <h2 class="text-4xl font-bold uppercase mb-8 text-white border-b-2 border-gray-700 pb-4">MANAJEMEN AKTIVITAS</h2>

    <a href="{{ route('aktivitas.crud.create') }}" class="inline-block bg-cyan-600 hover:bg-cyan-700 text-white font-bold py-2 px-4 rounded transition duration-200 mb-6">
        + Tambah Aktivitas Baru
    </a>

    @if ($message = Session::get('success'))
        <div class="bg-green-600 p-3 rounded text-white mb-4">
            {{ $message }}
        </div>
    @endif

    <div class="space-y-4">
        @forelse ($aktivitas as $item)
            <div class="p-4 bg-gray-800 brutal-border 
                 border-l-4 {{ $item->status == 'Selesai' ? 'border-green-500' : 'border-cyan-400' }}">

                <div class="flex justify-between items-center mb-2">
                    <h3 class="text-xl font-bold text-white">{{ $item->judul }}</h3>
                    
                    <div class="flex space-x-3 items-center">
                        
                        <span class="text-xs font-semibold px-2 py-0.5 rounded 
                              {{ $item->status == 'Selesai' ? 'bg-green-700 text-white' : 'bg-yellow-700 text-yellow-100' }}">
                            {{ strtoupper($item->status) }}
                        </span>

                        <button onclick="showDetail(
                                '{{ $item->judul }}', 
                                '{{ str_replace(["\r", "\n"], ' ', $item->deskripsi) }}', 
                                '{{ $item->status }}', 
                                '{{ $item->id }}', 
                                '{{ $item->created_at->format('d M Y, H:i') }}', 
                                '{{ $item->updated_at->format('d M Y, H:i') }}'
                            )" 
                            class="text-cyan-400 hover:text-cyan-300 font-medium transition duration-150">
                            Detail
                        </button>
                        
                        <a href="{{ route('aktivitas.crud.edit', ['aktivitas' => $item->id]) }}" class="text-yellow-400 hover:text-yellow-300 font-medium transition duration-150">Edit</a>
                        
                        <form action="{{ route('aktivitas.crud.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Anda yakin ingin menghapus aktivitas ini?')" class="inline m-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-400 font-medium transition duration-150 p-0 m-0">Hapus</button>
                        </form>
                    </div>
                </div>
                
                <div class="text-xs text-gray-500 mb-2">
                    <span>// TASK-ID: {{ $item->id }}</span>
                    <span class="ml-4">// DIBUAT: {{ $item->created_at->format('d M Y, H:i') }}</span>
                </div>
                
                <p class="text-gray-400 text-sm mt-1"> > {{ $item->deskripsi }}</p>
            </div>
        @empty
            <p class="text-gray-400 p-4 bg-gray-800">Belum ada aktivitas yang ditambahkan. Silakan klik "Tambah Aktivitas Baru".</p>
        @endforelse
    </div>
@endsection

@push('scripts')
<script>
    function showDetail(judul, deskripsi, status, id, created_at, updated_at) {
        const modal = document.getElementById('detailModal');
        const statusBadge = document.getElementById('modalStatusBadge');
        
        document.getElementById('modalJudul').innerText = judul;
        document.getElementById('modalDeskripsi').innerText = deskripsi;
        document.getElementById('modalID').innerText = id;
        document.getElementById('modalCreatedAt').innerText = created_at;
        document.getElementById('modalUpdatedAt').innerText = updated_at;
        
        statusBadge.innerText = status.toUpperCase();
        statusBadge.className = 'text-sm font-semibold px-3 py-1 rounded';

        if (status === 'Selesai') {
            statusBadge.classList.add('bg-green-700', 'text-white');
        } else {
            statusBadge.classList.add('bg-yellow-700', 'text-yellow-100');
        }

        modal.classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('detailModal').classList.add('hidden');
    }
</script>
@endpush

<div id="detailModal" class="fixed inset-0 bg-black bg-opacity-75 hidden z-50 overflow-y-auto" onclick="closeModal()">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-gray-800 brutal-border max-w-lg w-full p-6 border-l-4 border-cyan-400" 
             onclick="event.stopPropagation()">

            <div class="flex justify-between items-center border-b border-gray-700 pb-3 mb-4">
                <h3 id="modalJudul" class="text-2xl font-bold text-white"></h3>
                <span id="modalStatusBadge"></span>
            </div>

            <div class="space-y-4">
                <div class="text-white">
                    <h4 class="text-sm font-medium text-gray-400 mb-1">Deskripsi Lengkap:</h4>
                    <p id="modalDeskripsi" class="text-lg leading-relaxed text-gray-200 whitespace-pre-wrap"></p>
                </div>
                
                <div class="border-t border-gray-700 pt-4 text-sm text-gray-400 space-y-1">
                    <p>// TASK-ID: <span id="modalID" class="text-white"></span></p>
                    <p>// Dibuat Pada: <span id="modalCreatedAt" class="text-white"></span></p>
                    <p>// Terakhir Diubah: <span id="modalUpdatedAt" class="text-white"></span></p>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button onclick="closeModal()" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
