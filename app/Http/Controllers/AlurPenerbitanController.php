<?php

namespace App\Http\Controllers;

use App\Models\AlurPenerbitan;
use Illuminate\Http\Request;

class AlurPenerbitanController extends Controller
{
    public function index()
    {
        $items = AlurPenerbitan::orderBy('urutan')->orderBy('id')->get();

        return view('pages.alur-penerbitan.index', compact('items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'urutan' => 'required|integer|min:1',
            'judul' => 'required|string|max:150',
            'deskripsi' => 'required|string|max:500',
            'icon' => 'nullable|string|max:80',
        ]);

        AlurPenerbitan::create([
            'urutan' => $validated['urutan'],
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'icon' => $validated['icon'] ?: 'bi-check-circle',
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('alur-penerbitan.index')->with('success', 'Langkah alur penerbitan berhasil ditambahkan.');
    }

    public function update(Request $request, AlurPenerbitan $alurPenerbitan)
    {
        $validated = $request->validate([
            'urutan' => 'required|integer|min:1',
            'judul' => 'required|string|max:150',
            'deskripsi' => 'required|string|max:500',
            'icon' => 'nullable|string|max:80',
        ]);

        $alurPenerbitan->update([
            'urutan' => $validated['urutan'],
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'icon' => $validated['icon'] ?: 'bi-check-circle',
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('alur-penerbitan.index')->with('success', 'Langkah alur penerbitan berhasil diperbarui.');
    }

    public function destroy(AlurPenerbitan $alurPenerbitan)
    {
        $alurPenerbitan->delete();

        return redirect()->route('alur-penerbitan.index')->with('success', 'Langkah alur penerbitan berhasil dihapus.');
    }
}
