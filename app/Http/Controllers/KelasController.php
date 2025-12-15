<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;

class KelasController extends Controller
{
    public function read()
    {
        // PERUBAHAN DI SINI:
        // Jangan pakai Kelas::all();
        // Pakai with('nama_fungsi_relasi_di_model')->get();
        $data_kelas = Kelas::with('waliKelas')->get();
        return response()->json([
            'message' => 'Data Kelas Berhasil diambil',
            'data'    => $data_kelas
        ], 200);
    }

    public function create(Request $request)
    {
        // 1. VALIDASI
        $request->validate([
            'nama_kelas'    => 'required|string',
            'tingkat'       => 'required|in:10,11,12',
            'jurusan'       => 'required|in:MIPA,IPS,BAHASA',
            // VALIDASI BARU:
            // 'nullable' = Boleh kosong (jika belum ada walinya)
            // 'exists:guru,id' = Cek apakah ID ini beneran ada di tabel 'guru' kolom 'id'
            // Ganti 'guru' dengan nama tabel guru di database Anda jika berbeda (misal: 'users')
            'wali_kelas_id' => 'nullable|exists:Gurus,id', 
        ]);

        // 2. SIMPAN KE DATABASE
        $kelas_baru = Kelas::create([
            'nama_kelas'    => $request->nama_kelas,
            'tingkat'       => $request->tingkat,
            'jurusan'       => $request->jurusan,
            // INPUT BARU:
            'wali_kelas_id' => $request->wali_kelas_id, 
        ]);

        return response()->json([
            'message' => 'Kelas berhasil ditambahkan dengan Wali Kelas',
            'data'    => $kelas_baru,
        ], 201);
    }

    public function update(Request $request,$id)
    {
        $kelas = Kelas::find($id);

        if (!$kelas){
            return response()->json(['message' => 'Kelas tidak ditemukan'],404);
        }
        $kelas->update($request->all());

        return response()->json([
            'message' => 'Data kelas berhasil diubah',
            'data' => $kelas
        ],200);
    }

    public function delete($id)
    {
        $kelas = Kelas::find($id);
        if(!$kelas){
            return response()->json([
                'message' => 'Kelas tidak ditemukan!'
            ],404);
        }

        $kelas->delete();
        return response()->json([
            'message' => 'Kelas berhasil dihapus permanen'
        ],200);
    }
}
