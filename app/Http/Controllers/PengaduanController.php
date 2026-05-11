<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;

class PengaduanController extends Controller
{
    public function index()
    {
        $data = Pengaduan::latest()->get();
        return view('index', compact('data'));
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tanggal' => 'required|date',
            'lokasi' => 'required|string|max:255',
            'instansi' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'instansi_judicial' => 'required|string|max:255',
        ]);

        $namaFile = null;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaFile = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads'), $namaFile);
        }

        Pengaduan::create([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'gambar' => $namaFile,
            'user_id' => auth()->id(),
            'tanggal' => $request->tanggal,
            'lokasi' => $request->lokasi,
            'instansi' => $request->instansi,
            'kategori' => $request->kategori,
            'instansi_judicial' => $request->instansi_judicial,
        ]);

        return redirect('/dashboard')->with('success', 'Pengaduan berhasil dibuat!');
    }

    public function show($id)
    {
        $pengaduan = Pengaduan::with('user')->findOrFail($id);
        return view('pengaduan.show', compact('pengaduan'));
    }
}
