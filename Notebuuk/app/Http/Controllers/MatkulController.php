<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Matkul;

class MatkulController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $matkul = Matkul::all();

        return view('matkul.index', ['matkul' => $matkul]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('matkul.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_matkul' => 'required|string|max:100',
        ]);

        Matkul::create($data);

        return redirect()->route('matkul.index');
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
    public function edit(Matkul $matkul)
    {
        return view('matkul.edit', ['matkul' => $matkul]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Matkul $matkul)
    {
        $data = $request->validate([
            'nama_matkul' => 'required|string|max:100',
        ]);

        $matkul->update($data);

        return redirect()->route('matkul.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Matkul $matkul)
    {
        if($matkul->tugas()->exists()){
            return redirect()->route('matkul.index')
            ->with('error', 'Matkul masih memiliki tugas, hapus tugasnya dahulu');
        }

        $matkul->delete();

        return redirect()->route('matkul.index');
    }
}
