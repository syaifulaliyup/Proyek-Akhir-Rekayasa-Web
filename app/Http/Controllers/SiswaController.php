<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class SiswaController extends Controller
{
    public function read()
    {
        $data_siswa = Siswa::with('kelas')->get();

        return response()->json([
            'message' => 'Data siswa berhasil diambil',
            'data' => $data_siswa
        ], 200);
    }

    public function create(Request $request)
    {
        $request->validate([
            'kelas_id'      => 'required|exists:kelas,id', 
            'nis'           => 'required|numeric|unique:siswas',
            'nama_siswa'    => 'required|string',
            'tanggal_lahir' => 'required|date',
            'alamat'        => 'required|string',
        ]);

        $siswa_baru = Siswa::create([
            'kelas_id'      => $request->kelas_id,
            'nis'           => $request->nis,
            'nama_siswa'    => $request->nama_siswa,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat'        => $request->alamat
        ]);

        return response()->json([
            'message' => 'Siswa berhasil ditambahkan',
            'data' => $siswa_baru
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::find($id);

        if (!$siswa) {
            return response()->json(['message' => 'Siswa tidak ditemukan!'], 404);
        }

        $request->validate([
            'kelas_id'      => 'exists:kelas,id', // Cek validitas kelas jika diedit
            'nis'           => 'numeric|unique:siswas,nis,'.$id, // Abaikan NIS milik sendiri
            'nama_siswa'    => 'string',
            'tanggal_lahir' => 'date',
            'alamat'        => 'string',
        ]);

        $siswa->update($request->all());

        return response()->json([
            'message' => 'Data siswa berhasil diupdate',
            'data' => $siswa
        ], 200);
    }

    public function delete($id)
    {
        $siswa = Siswa::find($id);

        if (!$siswa) {
            return response()->json(['message' => 'Siswa tidak ditemukan!'], 404);
        }

        $siswa->delete();

        return response()->json([
            'message' => 'Siswa berhasil dihapus'
        ], 200);
    }
}
