<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class WebsiteController extends Controller
{
    // DASHBOARD ADMIN
    public function dashboard()
    {
        $data = DB::table('tbl_halaman')
            ->where('halaman', 'dashboard')
            ->first();

        return view('dashboard', compact('data'));
    }

    // DASHBOARD PENGUNJUNG
    public function pengunjungDashboard()
    {
        $data = DB::table('tbl_halaman')
            ->where('halaman', 'dashboard')
            ->first();

        return view('pengunjung.dashboard', compact('data'));
    }

    // ABOUT ADMIN
    public function about()
    {
        $data = DB::table('tbl_halaman')
            ->where('halaman', 'about')
            ->first();

        return view('about', compact('data'));
    }

    // ABOUT PENGUNJUNG
    public function pengunjungAbout()
    {
        $data = DB::table('tbl_halaman')
            ->where('halaman', 'about')
            ->first();

        return view('pengunjung.about', compact('data'));
    }

    // FORM EDIT DASHBOARD DAN ABOUT
    public function edit($halaman)
    {
        if (!in_array($halaman, ['dashboard', 'about'])) {
            abort(404);
        }

        $data = DB::table('tbl_halaman')
            ->where('halaman', $halaman)
            ->first();

        if (!$data) {
            abort(404);
        }

        return view('halaman-edit', compact('data', 'halaman'));
    }

    // SIMPAN PERUBAHAN DASHBOARD DAN ABOUT
    public function update(Request $request, $halaman)
    {
        if (!in_array($halaman, ['dashboard', 'about'])) {
            abort(404);
        }

        $data = DB::table('tbl_halaman')
            ->where('halaman', $halaman)
            ->first();

        if (!$data) {
            abort(404);
        }

        if ($halaman === 'dashboard') {
            $field = [
                'judul',
                'subjudul',
                'deskripsi',
                'informasi',
                'fasilitas',
                'visi',
                'misi'
            ];
        } else {
            $field = [
                'judul',
                'subjudul',
                'nama',
                'status',
                'kelas',
                'sekolah',
                'jurusan',
                'deskripsi',
                'informasi',
                'foto',
                'email',
                'instagram',
                'whatsapp'
            ];
        }

        $input = $request->only($field);

        if (Schema::hasColumn('tbl_halaman', 'updated_at')) {
            $input['updated_at'] = now();
        }

        DB::table('tbl_halaman')
            ->where('halaman', $halaman)
            ->update($input);

        return redirect()
            ->route($halaman === 'dashboard' ? 'dashboard' : 'about')
            ->with('success', 'Halaman berhasil diperbarui.');
    }
}