<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function create()
    {
        return view('lapor');
    }

    public function store(Request $request)
    {
        $request->validate([
            'deskripsi' => 'required',
            'foto.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'latitude' => 'required',
            'longitude' => 'required',
        ]);

        $fotoPaths = [];

        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $foto) {
                $fotoPaths[] = $foto->store('laporan', 'public');
            }
        }

        Laporan::create([
            'nama' => Auth::user()->name,
            'deskripsi' => $request->deskripsi,
            'foto' => json_encode($fotoPaths),
            'status' => 'proses',
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'user_id' => Auth::id(),
        ]);

        return redirect('/lapor')
            ->with('success', 'Laporan berhasil dikirim!');
    }

    public function histori()
    {
        $laporans = Laporan::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('histori-laporan', compact('laporans'));
    }
}