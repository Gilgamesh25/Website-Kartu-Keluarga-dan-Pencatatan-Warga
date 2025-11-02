<?php

namespace App\Http\Controllers;

use App\Models\Family;
use Illuminate\Http\Request;

class FamilyController extends Controller
{
    public function index()
    {
        $families = Family::with('citizens')->latest()->get();
        return view('families.index', compact('families'));
    }

    public function create()
    {
        return view('families.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_kk' => 'required|unique:families,nomor_kk|min:16|max:20',
            'alamat' => 'required',
            'kelurahan_desa' => 'required',
            'kecamatan' => 'required',
            'kabupaten_kota' => 'required',
            'provinsi' => 'required',
        ]);

        Family::create($request->all());

        return redirect()->route('families.index')
            ->with('success', 'Data keluarga berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $family = Family::with('citizens')->findOrFail($id);
        return view('families.show', compact('family'));
    }

    public function edit(string $id)
    {
        $family = Family::findOrFail($id);
        return view('families.edit', compact('family'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nomor_kk' => 'required|unique:families,nomor_kk,' . $id . '|min:16|max:20',
            'alamat' => 'required',
            'kelurahan_desa' => 'required',
            'kecamatan' => 'required',
            'kabupaten_kota' => 'required',
            'provinsi' => 'required',
        ]);

        $family = Family::findOrFail($id);
        $family->update($request->all());

        return redirect()->route('families.index')
            ->with('success', 'Data keluarga berhasil diupdate.');
    }

    public function destroy(string $id)
    {
        $family = Family::findOrFail($id);
        $family->delete();

        return redirect()->route('families.index')
            ->with('success', 'Data keluarga berhasil dihapus.');
    }

    public function print($id)
    {
        $family = Family::with('citizens')->findOrFail($id);
        return view('families.print', compact('family'));
    }
}
