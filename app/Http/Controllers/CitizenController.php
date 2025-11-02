<?php

namespace App\Http\Controllers;

use App\Models\Citizen;
use App\Models\Family;
use Illuminate\Http\Request;

class CitizenController extends Controller
{
    public function index()
    {
        $citizens = Citizen::with('family')->latest()->get();
        return view('citizens.index', compact('citizens'));
    }

    public function create()
    {
        $families = Family::all();
        return view('citizens.create', compact('families'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'family_id' => 'required|exists:families,id',
            'nama_lengkap' => 'required',
            'hubungan_keluarga' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'agama' => 'required',
        ]);

        Citizen::create($request->all());

        return redirect()->route('citizens.index')
            ->with('success', 'Data warga berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $citizen = Citizen::with('family')->findOrFail($id);
        return view('citizens.show', compact('citizen'));
    }

    public function edit(string $id)
    {
        $citizen = Citizen::findOrFail($id);
        $families = Family::all();
        return view('citizens.edit', compact('citizen', 'families'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'family_id' => 'required|exists:families,id',
            'nama_lengkap' => 'required',
            'hubungan_keluarga' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'agama' => 'required',
        ]);

        $citizen = Citizen::findOrFail($id);
        $citizen->update($request->all());

        return redirect()->route('citizens.index')
            ->with('success', 'Data warga berhasil diupdate.');
    }

    public function destroy(string $id)
    {
        $citizen = Citizen::findOrFail($id);
        $citizen->delete();

        return redirect()->route('citizens.index')
            ->with('success', 'Data warga berhasil dihapus.');
    }
}
