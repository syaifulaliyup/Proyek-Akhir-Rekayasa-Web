<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru;
use PhpParser\Builder\Function_;

class GuruController extends Controller
{
    public function read()
    {
        $data_guru = Guru::all();

        return response()->json([
            'message' => 'Data guru berhasil diambil',
            'data' => $data_guru
        ], 200);
    }

    public function create(Request $request)
    {
        $request->validate([
            'nip' => 'required|numeric|unique:gurus',
            'nama_guru' => 'required|string',
            'mata_pelajaran' => 'required|string',
        ]);

        $guru_baru = Guru::create([
            'nip'            => $request->nip,
            'nama_guru'      => $request->nama_guru,
            'mata_pelajaran' => $request->mata_pelajaran
        ]);

        return response()->json([
            'message' => 'Guru berhasil ditambahkan',
            'data' => $guru_baru
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::find($id);
        if (!$guru) {
            return response()->json(['message' => 'Guru tidak ditemukan!'], 404);
        }
        $request->validate([
            'nip'            => 'numeric|unique:gurus,nip,'.$id, 
            'nama_guru'      => 'string',
            'mata_pelajaran' => 'string',
        ]);
        $guru->update($request->all());
        return response()->json([
            'message' => 'Data guru berhasil diupdate',
            'data' => $guru
        ], 200);
    }

    public function delete($id)
    {
        $guru = Guru::find($id);
        if (!$guru) {
            return response()->json(['message' => 'Guru tidak ditemukan!'], 404);
        }
        $guru->delete();
        return response()->json([
            'message' => 'Guru berhasil dihapus'
        ], 200);
    }
}
