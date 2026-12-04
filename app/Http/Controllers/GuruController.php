<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $mapel = DB::table('tbl_mapel')
            ->select('nama_mapel')
            ->distinct()
            ->orderBy('nama_mapel')
            ->get();

        $guru = DB::table('tbl_guru')
            ->join('tbl_mapel', 'tbl_guru.id_mapel', '=', 'tbl_mapel.id_mapel')
            ->select(
                'tbl_guru.*',
                'tbl_mapel.nama_mapel'
            )
            ->when($request->cari, function ($query, $cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('tbl_guru.nama_guru', 'like', "%$cari%")
                      ->orWhere('tbl_mapel.nama_mapel', 'like', "%$cari%");
                });
            })
            ->get();

        return view('guru', compact('guru', 'mapel'));
    }
}