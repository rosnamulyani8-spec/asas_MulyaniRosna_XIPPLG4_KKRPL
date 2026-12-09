<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GuruController extends Controller
{
    // HALAMAN DATA GURU ADMIN
    public function index(Request $request)
    {
        $mapel = DB::table('tbl_mapel')
            ->orderBy('nama_mapel')
            ->get();

        $guru = DB::table('tbl_guru')
            ->join('tbl_mapel', 'tbl_guru.id_mapel', '=', 'tbl_mapel.id_mapel')
            ->select('tbl_guru.*', 'tbl_mapel.nama_mapel')
            ->when($request->cari, function ($query, $cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('tbl_guru.nama_guru', 'like', "%{$cari}%")
                      ->orWhere('tbl_guru.nip', 'like', "%{$cari}%")
                      ->orWhere('tbl_mapel.nama_mapel', 'like', "%{$cari}%");
                });
            })
            ->get();

        return view('guru', compact('guru', 'mapel'));
    }

    // HALAMAN DATA GURU PENGUNJUNG
    public function pengunjung()
    {
        $mapel = DB::table('tbl_mapel')
            ->orderBy('nama_mapel')
            ->get();

        $guru = DB::table('tbl_guru')
            ->join('tbl_mapel', 'tbl_guru.id_mapel', '=', 'tbl_mapel.id_mapel')
            ->select('tbl_guru.*', 'tbl_mapel.nama_mapel')
            ->get();

        return view('pengunjung.guru', compact('guru', 'mapel'));
    }

    // FORM TAMBAH GURU
    public function create()
    {
        $mapel = DB::table('tbl_mapel')->get();

        return view('guru-tambah', compact('mapel'));
    }

    // SIMPAN GURU BARU
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip' => 'required|string|max:20',
            'nama_guru' => 'required|string|max:100',
            'id_mapel' => 'required|exists:tbl_mapel,id_mapel',
            'jenis_kelamin' => 'required|string|max:15',
            'no_hp' => 'required|string|max:15',
        ]);

        DB::table('tbl_guru')->insert($validated);

        return redirect()->route('guru')
            ->with('success', 'Data guru berhasil ditambahkan.');
    }

    // FORM EDIT GURU
    public function edit($id)
    {
        $guru = DB::table('tbl_guru')
            ->where('id_guru', $id)
            ->first();

        if (!$guru) {
            abort(404);
        }

        $mapel = DB::table('tbl_mapel')->get();

        return view('guru-edit', compact('guru', 'mapel'));
    }

    // SIMPAN PERUBAHAN GURU
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nip' => 'required|string|max:20',
            'nama_guru' => 'required|string|max:100',
            'id_mapel' => 'required|exists:tbl_mapel,id_mapel',
            'jenis_kelamin' => 'required|string|max:15',
            'no_hp' => 'required|string|max:15',
        ]);

        $guru = DB::table('tbl_guru')
            ->where('id_guru', $id)
            ->first();

        if (!$guru) {
            abort(404);
        }

        DB::table('tbl_guru')
            ->where('id_guru', $id)
            ->update($validated);

        return redirect()->route('guru')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    // HAPUS GURU
    public function destroy($id)
    {
        $guru = DB::table('tbl_guru')
            ->where('id_guru', $id)
            ->first();

        if (!$guru) {
            abort(404);
        }

        DB::table('tbl_guru')
            ->where('id_guru', $id)
            ->delete();

        return redirect()->route('guru')
            ->with('success', 'Data guru berhasil dihapus.');
    }
}