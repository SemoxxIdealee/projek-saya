<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aktivitas;

class AktivitasController extends Controller
{
    public function index()
    {
        $aktivitas = Aktivitas::orderBy('id', 'desc')->get();
        
        return view('aktivitas_crud.index', compact('aktivitas')); 
    }

    public function create()
    {
        return view('aktivitas_crud.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'deskripsi' => 'required',
            'status' => 'nullable|in:Belum,Selesai',
        ]);

        Aktivitas::create($request->all());

        return redirect()->route('aktivitas.crud.index')
                         ->with('success', 'Aktivitas berhasil ditambahkan!');
    }

    public function edit(Aktivitas $aktivitas)
    {
        return view('aktivitas_crud.edit', ['aktivitas_crud' => $aktivitas]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'deskripsi' => 'required',
            'status' => 'nullable|in:Belum,Selesai',
        ]);
        
        $aktivitas = Aktivitas::findOrFail($id);
        
        $aktivitas->update($request->all());

        return redirect()->route('aktivitas.crud.index')
                         ->with('success', 'Aktivitas berhasil diperbarui!');
    }

    public function destroy($id) 
    {
        $aktivitas = Aktivitas::findOrFail($id);
        
        $aktivitas->delete();

        return redirect()->route('aktivitas.crud.index')
                         ->with('success', 'Aktivitas berhasil dihapus.');
    }
}
