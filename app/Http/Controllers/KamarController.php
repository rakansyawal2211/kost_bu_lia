<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kamar;

class KamarController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_kamar' => 'required|string|max:50',
            'tipe' => 'required|string|max:50',
            'harga' => 'required|integer|min:1',
            'status' => 'required|in:Tersedia,Terisi',
        ]);

        Kamar::create($validated);
        return back()->with('success', 'Kamar ' . $validated['nomor_kamar'] . ' berhasil ditambahkan.');
    }

    public function toggleStatus(Kamar $kamar)
    {
        $kamar->update([
            'status' => $kamar->status === 'Tersedia' ? 'Terisi' : 'Tersedia',
        ]);
        return back()->with('success', 'Status kamar diperbarui.');
    }
}
