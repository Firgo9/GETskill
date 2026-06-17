<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    // READ
    public function index()
    {
        $data_anggota = Anggota::all();
        return view('anggota.index', compact('data_anggota'));
    }

    // CREATE (Form)
    public function create()
    {
        return view('anggota.create');
    }

    // CREATE (Proses)
    public function store(Request $request)
    {
        $request->validate([
            'kode_anggota'  => 'required|max:20',
            'nama'          => 'required|max:100',
            'jenis_kelamin' => 'required|in:laki-laki,perempuan',
            'tempat_lahir'  => 'required|max:100',
            'tanggal_lahir' => 'required|date',
            'telepon'       => 'required|max:12',
            'alamat'        => 'required',
        ]);

        Anggota::create($request->all());
        return redirect('/')->with('sukses', 'Data Anggota berhasil ditambahkan!');
    }

    // UPDATE: Menampilkan halaman formulir edit data berdasarkan ID
    public function edit($id)
    {
        $anggota = Anggota::findOrFail($id);
        return view('anggota.edit', compact('anggota'));
    }

    // UPDATE: Memproses perubahan data ke database
    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_anggota'  => 'required|max:20',
            'nama'          => 'required|max:100',
            'jenis_kelamin' => 'required|in:laki-laki,perempuan',
            'tempat_lahir'  => 'required|max:100',
            'tanggal_lahir' => 'required|date',
            'telepon'       => 'required|max:12',
            'alamat'        => 'required',
        ]);

        $anggota = Anggota::findOrFail($id);
        $anggota->update($request->all());

        return redirect('/')->with('sukses', 'Data Anggota berhasil diperbarui!');
    }

    // DELETE: Menghapus data dari database
    public function destroy($id)
    {
        $anggota = Anggota::findOrFail($id);
        $anggota->delete();

        return redirect('/')->with('sukses', 'Data Anggota berhasil dihapus!');
    }
}



