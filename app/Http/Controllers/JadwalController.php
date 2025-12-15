<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;

class JadwalController extends Controller
{
    // 1. READ (Menampilkan Jadwal Lengkap)
    public function read()
    {
        $jadwal = Jadwal::with(['kelas', 'guru', 'mapel'])->get();

        return response()->json([
            'message' => 'Data Jadwal berhasil diambil',
            'data'    => $jadwal
        ], 200);
    }

    // 2. CREATE (Membuat Jadwal Baru)
    public function create(Request $request)
    {
        $request->validate([
            'hari'        => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai'   => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai', 
            
            'kelas_id'    => 'required|exists:kelas,id',
            'guru_id'     => 'required|exists:Gurus,id', 
            'mapel_id'    => 'required|exists:mapels,id',
        ]);

        $jadwal = Jadwal::create([
            'hari'        => $request->hari,
            'jam_mulai'   => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'kelas_id'    => $request->kelas_id,
            'guru_id'     => $request->guru_id,
            'mapel_id'    => $request->mapel_id,
        ]);

        return response()->json([
            'message' => 'Jadwal berhasil ditambahkan',
            'data'    => $jadwal
        ], 201);
    }

    // 4. UPDATE (Edit Jadwal)
    public function update(Request $request, $id)
    {
        $jadwal = Jadwal::find($id);
        if (!$jadwal) {
            return response()->json(['message' => 'Jadwal tidak ditemukan'], 404);
        }
        $request->validate([
            'hari'        => 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu', 
            'jam_mulai'   => 'date_format:H:i',
            'jam_selesai' => 'date_format:H:i|after:jam_mulai', 
            'kelas_id'    => 'exists:kelas,id',
            'guru_id'     => 'exists:Gurus,id',
            'mapel_id'    => 'exists:mapels,id',
        ]);
        $jadwal->update($request->all());
        return response()->json([
            'message' => 'Jadwal berhasil diperbarui',
            'data'    => $jadwal
        ], 200);
    }

    public function delete($id)
    {
        $jadwal = Jadwal::find($id);
        if (!$jadwal) {
            return response()->json(['message' => 'Jadwal tidak ditemukan'], 404);
        }
        $jadwal->delete();
        return response()->json(['message' => 'Jadwal berhasil dihapus'], 200);
    }
}