<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mapel; 

class MapelController extends Controller
{
    public function read()
    {
        $mapels = Mapel::all();
        return response()->json([
            'message' => 'Data Mapel berhasil diambil',
            'data'    => $mapels
        ], 200);
    }

    public function create(Request $request)
    {
        $request->validate([
            'kode_mapel' => 'required|string|unique:mapels,kode_mapel',
            'nama_mapel' => 'required|string',
            'kkm'        => 'required|integer|min:0|max:100',
        ]);

        $mapel = Mapel::create([
            'kode_mapel' => $request->kode_mapel,
            'nama_mapel' => $request->nama_mapel,
            'kkm'        => $request->kkm,
        ]);

        return response()->json([
            'message' => 'Mapel berhasil ditambahkan',
            'data'    => $mapel
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $mapel = Mapel::find($id);

        if (!$mapel) {
            return response()->json(['message' => 'Mapel tidak ditemukan'], 404);
        }
        $request->validate([
            'kode_mapel' => 'string|unique:mapels,kode_mapel,' . $id,
            'nama_mapel' => 'string',
            'kkm'        => 'integer|min:0|max:100',
        ]);

        $mapel->update($request->all());

        return response()->json([
            'message' => 'Mapel berhasil diupdate',
            'data'    => $mapel
        ], 200);
    }

    public function delete($id)
    {
        $mapel = Mapel::find($id);
        if (!$mapel) {
            return response()->json(['message' => 'Mapel tidak ditemukan'], 404);
        }
        $mapel->delete();
        return response()->json([
            'message' => 'Mapel berhasil dihapus'
        ], 200);
    }
}