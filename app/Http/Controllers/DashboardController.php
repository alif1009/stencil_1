<?php

namespace App\Http\Controllers;

use App\Models\Stencil;

class DashboardController extends Controller
{
    public function index()
    {
        $total = Stencil::count();

        $perRemark = Stencil::selectRaw('UPPER(TRIM(remark)) as remark, count(*) as jumlah')
            ->groupBy('remark')->pluck('jumlah', 'remark');
        $perResult = Stencil::selectRaw('result, count(*) as jumlah')
            ->whereNotNull('result')->groupBy('result')->pluck('jumlah', 'result');

        $running = $perRemark['RUNNING'] ?? 0;
        $scrap = $perRemark['SCRAP'] ?? 0;
        $obs = $perRemark['OBS'] ?? 0;
        $prototype = $perRemark['PROTOTYPE'] ?? 0;

        return view('dashboard', [
            'total' => $total,
            'remark' => [
                'running' => $running,
                'scrap' => $scrap,
                'obs' => $obs,
                'prototype' => $prototype,
                // semua remark selain 4 di atas (termasuk kosong)
                'lainnya' => $total - $running - $scrap - $obs - $prototype,
            ],
            'verifikasi' => [
                'match' => $perResult['MATCH'] ?? 0,
                'mismatch' => $perResult['MISMATCH'] ?? 0,
                'belum' => Stencil::whereNull('result')->count(),
            ],
        ]);
    }
}
