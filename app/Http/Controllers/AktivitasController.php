<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aktivitas;

class AktivitasController extends Controller
{
    /**
     * Tampilkan semua data aktivitas
     */
    public function index()
    {
        $aktivitas = Aktivitas::orderBy('tanggal', 'desc')->get();
        return view('aktivitas.index', compact('aktivitas'));
    }

    /**
     * Form tambah aktivitas
     */
    public function create()
    {
        return view('aktivitas.create');
    }

    /**
     * Simpan aktivitas baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'alamat' => 'nullable|string|max:255',
            'tanggal' => 'required|date',
            'status' => 'required|in:0,1',
        ]);

        Aktivitas::create([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'alamat' => $request->alamat,
            'tanggal' => $request->tanggal,
            'status' => $request->status,
        ]);

        return redirect()->route('aktivitas.index')
                         ->with('success', 'Aktivitas berhasil ditambahkan.');
    }

    /**
     * Lihat detail aktivitas
     */
    public function show($id)
    {
        $aktivitas = Aktivitas::findOrFail($id);
        return view('aktivitas.show', compact('aktivitas'));
    }

    /**
     * Form edit aktivitas
     */
    public function edit($id)
    {
        $aktivitas = Aktivitas::findOrFail($id);
        return view('aktivitas.edit', compact('aktivitas'));
    }

    /**
     * Update aktivitas
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'alamat' => 'nullable|string|max:255',
            'tanggal' => 'required|date',
            'status' => 'required|in:0,1',
        ]);

        $aktivitas = Aktivitas::findOrFail($id);

        $aktivitas->update([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'alamat' => $request->alamat,
            'tanggal' => $request->tanggal,
            'status' => $request->status,
        ]);

        return redirect()->route('aktivitas.index')
                         ->with('success', 'Aktivitas berhasil diperbarui.');
    }

    /**
     * Hapus aktivitas
     */
    public function destroy($id)
    {
        $aktivitas = Aktivitas::findOrFail($id);
        $aktivitas->delete();

        return redirect()->route('aktivitas.index')
                         ->with('success', 'Aktivitas berhasil dihapus.');
    }

    /**
     * Ganti status aktivitas (0 <-> 1)
     */
    public function toggleStatus($id)
    {
        $aktivitas = Aktivitas::findOrFail($id);

        $aktivitas->status = $aktivitas->status == 1 ? 0 : 1;
        $aktivitas->save();

        return redirect()->route('aktivitas.index')
                         ->with('success', 'Status aktivitas berhasil diperbarui.');
    }
}
