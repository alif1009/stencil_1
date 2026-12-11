<?php

namespace App\Http\Controllers;

use App\Models\StencilLog;
use Illuminate\Http\Request;

class LogController extends Controller
{
    public const AKSI = [
        'tambah' => 'DITAMBAH', 'ubah' => 'DIUBAH', 'verifikasi' => 'VERIFIKASI',
        'hapus' => 'DIHAPUS', 'pulihkan' => 'DIPULIHKAN', 'impor' => 'IMPOR EXCEL',
    ];

    public function index(Request $request)
    {
        $cari = trim((string) $request->query('q', ''));
        $aksi = array_key_exists((string) $request->query('aksi'), self::AKSI) ? $request->query('aksi') : '';

        $query = StencilLog::query()->latest('id');
        if ($cari !== '') {
            $like = '%'.addcslashes($cari, '\\%_').'%';
            $query->where(fn ($w) => $w->where('stencil_no', 'like', $like)->orWhere('user_name', 'like', $like)->orWhere('ringkasan', 'like', $like));
        }
        if ($aksi !== '') {
            $query->where('aksi', $aksi);
        }

        return view('log.index', [
            'daftar' => $query->paginate(30)->withQueryString(),
            'cari' => $cari,
            'aksi' => $aksi,
            'daftarAksi' => self::AKSI,
        ]);
    }
}
