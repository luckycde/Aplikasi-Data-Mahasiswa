<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mahasiswas = Mahasiswa::with('prodi')->latest()->paginate(10);
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mahasiswa.create', ['prodis' => Prodi::orderBy('nama')->get()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'prodi_id' => 'required|exists:prodis, id',
            'nim' => 'required|string|max:20|unique:mahasiswa, nim',
            'nama' => 'required|string|max:255',
            'ipk' => 'required|numeric|between:0,4',
            ]);
            
        Mahasiswa::create($data);
        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil ditambahkan');
        }
        
        /**
         * Display the specified resource.
        */
        public function show(string $id)
        {
            
            }
            
            /**
             * Show the form for editing the specified resource.
            */
            public function edit(string $id)
    {
        return view('mahasiswa.edit', [
            'mahasiswa' => $mahasiswa,
            'prodis' => Prodi::orderBy('nama')->get(),
            ]);
    }
    
    /**
     * Update the specified resource in storage.
    */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'prodi_id' => 'required|exists:prodis,id',
            'nim' => 'required|string|max:20|unique:mahasiswa, nim' .$mahasiswa->id,
            'nama' => 'required|string|max:255',
            'ipk' => 'required|numeric|between:0,4',
        ]);

        $mahasiswa->update($data);

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $mahasiswa->dlete();

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil dihapus');
    }
}
