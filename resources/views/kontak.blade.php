@extends('layouts.main')

@section('title', 'Kontak')



@section('content')

    <h2 class="text-4xl font-bold uppercase mb-12 text-white border-b-2 border-gray-700 pb-4">HUBUNGI SAYA</h2>



    <div class="max-w-xl mx-auto p-6 bg-gray-800 brutal-border">

        <h3 class="text-xl font-bold mb-4 text-white">Kirim Pesan Cepat ke WhatsApp</h3>

       


        <form id="contactForm" onsubmit="return sendMessageToWa(event)">

            @csrf

           

            <div class="mb-4">

                <label for="nama" class="block text-sm font-medium text-gray-400">Nama Lengkap</label>

                <input type="text" id="nama" name="nama" required

                       class="mt-1 block w-full bg-gray-900 border border-gray-700 text-white p-2.5 focus:ring-cyan-500 focus:border-cyan-500">

            </div>

           

            <div class="mb-4">

                <label for="subjek" class="block text-sm font-medium text-gray-400">Subjek/Tujuan</label>

                <input type="text" id="subjek" name="subjek" required

                       class="mt-1 block w-full bg-gray-900 border border-gray-700 text-white p-2.5 focus:ring-cyan-500 focus:border-cyan-500">

            </div>

           

            <div class="mb-6">

                <label for="pesan" class="block text-sm font-medium text-gray-400">Isi Pesan</label>

                <textarea id="pesan" name="pesan" rows="4" required

                          class="mt-1 block w-full bg-gray-900 border border-gray-700 text-white p-2.5 focus:ring-cyan-500 focus:border-cyan-500"></textarea>

            </div>

           

            <button type="submit" class="w-full bg-cyan-600 hover:bg-cyan-700 text-white font-bold py-2 px-4 rounded transition duration-200">

                Kirim Pesan via WhatsApp

            </button>

            <p id="error-message" class="text-red-500 mt-3 hidden">Semua field wajib diisi!</p>

        </form>



        <div class="mt-8 pt-4 border-t border-gray-700 text-gray-400 text-sm">

            <p>Email: **{{ $kontak['email'] }}**</p>

            <p>GitHub: **{{ $kontak['github'] }}**</p>

        </div>

    </div>



@endsection



@push('scripts')
<script>
function sendMessageToWa(event) {
    event.preventDefault(); 
    
    const waNumber = "{{ $kontak['wa_number'] }}"; 
    const nama = document.getElementById('nama').value.trim();
    const subjek = document.getElementById('subjek').value.trim();
    const pesan = document.getElementById('pesan').value.trim();
    const errorMessage = document.getElementById('error-message');

    if (nama === '' || subjek === '' || pesan === '') {
        errorMessage.classList.remove('hidden');
        return false; 
    } else {
        errorMessage.classList.add('hidden');
    }

    const formattedPesan = `Halo, saya ${nama}.\n\n*Subjek:* ${subjek}\n\n*Pesan:*\n${pesan}\n\n(Dikirim dari web portofolio)`;
    
    const waUrl = `https://wa.me/${waNumber}?text=${encodeURIComponent(formattedPesan)}`;

    window.location.href = waUrl; 
}
</script>
@endpush