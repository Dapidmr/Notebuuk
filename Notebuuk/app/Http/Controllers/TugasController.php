<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tugas;
use App\Models\Matkul;

class TugasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tugas = Tugas::all();

        return view('tugas.index', ['tugas' => $tugas]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $matkul = Matkul::all(['id_mk', 'nama_matkul']);

        return view('tugas.create', ['matkul' => $matkul]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'judul_tugas' => 'required|string|max:100',
            'id_mk' => 'required|exists:matkul,id_mk',
            'deskripsi' => 'nullable|string',
            'deadline' => 'required|date'
        ]);

        Tugas::create($data);

        return redirect()->route('tugas.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tugas $tugas)
    {
        $matkul = Matkul::all(['id_mk', 'nama_matkul']);

        return view('tugas.edit', ['tugas' => $tugas, 'matkul' => $matkul]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tugas $tugas)
    {
        $data = $request->validate([
            'judul_tugas' => 'required|string|max:100',
            'id_mk' => 'required|exists:matkul,id_mk',
            'deskripsi' => 'nullable|string',
            'deadline' => 'required|date'
        ]);

        $tugas->update($data);

        return redirect()->route('tugas.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
