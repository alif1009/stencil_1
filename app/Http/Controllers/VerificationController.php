<?php

namespace App\Http\Controllers;

use App\Models\Stencil;
use App\Models\StencilVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class VerificationController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('q', ''));
        $status = $request->query('status') === 'belum' ? 'belum' : '';

        $query = Stencil::query();
        if ($status === 'belum') {
            $query->whereNull('result');
        }
        if ($cari !== '') {
            $like = '%'.addcslashes($cari, '\\%_').'%';
            $query->where(function ($w) use ($like) {
                foreach (['item', 'customer', 'model', 'label', 'ref', 'stencil_no'] as $kolom) {
                    $w->orWhere($kolom, 'like', $like);
                }
            });
        }

        // yang belum diverifikasi tampil paling atas
        $daftar = $query->orderByRaw('result IS NULL DESC')->orderBy('stencil_no')->orderBy('id')->paginate(30)->withQueryString();

        // stencil yang sedang diperiksa: pilihan di URL, kalau tidak ada ambil yang pertama di daftar
        $dipilih = $request->filled('s') ? Stencil::find($request->query('s')) : null;
        $dipilih ??= $daftar->getCollection()->first();

        return view('verification.index', [
            'daftar' => $daftar,
            'dipilih' => $dipilih,
            'riwayat' => $dipilih ? $dipilih->verifications()->limit(30)->get() : collect(),
            'belumJumlah' => Stencil::whereNull('result')->count(),
            'status' => $status,
            'cari' => $cari,
            'halaman' => $daftar->currentPage() > 1 ? $daftar->currentPage() : null,
        ]);
    }

    public function simpan(Request $request, Stencil $stencil)
    {
        $data = $request->validate([
            'result' => ['required', Rule::in(['MATCH', 'MISMATCH'])],
            'discrepancy' => ['nullable', 'required_if:result,MISMATCH', 'string', 'max:2000'],
            'verification_date' => ['required', 'date'],
            'verify_by' => ['required', 'string', 'max:255'],
            'acknowledge_by' => ['nullable', 'string', 'max:255'],
        ], [
            'result.required' => 'Pilih MATCH atau MISMATCH dulu.',
            'result.in' => 'Hasil harus MATCH atau MISMATCH.',
            'discrepancy.required_if' => 'DISCREPANCY wajib diisi kalau hasilnya MISMATCH.',
            'verification_date.required' => 'VERIFICATION DATE wajib diisi.',
            'verification_date.date' => 'VERIFICATION DATE bukan tanggal yang valid.',
            'verify_by.required' => 'VERIFY BY wajib diisi.',
            'max' => ':attribute terlalu panjang (maksimal :max karakter).',
        ], [
            'discrepancy' => 'DISCREPANCY', 'verify_by' => 'VERIFY BY', 'acknowledge_by' => 'ACKNOWLEDGE BY',
        ]);

        // MATCH tidak punya discrepancy
        if ($data['result'] === 'MATCH') {
            $data['discrepancy'] = null;
        }

        DB::transaction(function () use ($stencil, $data) {
            // data terbaru tetap disimpan di stencil, dan setiap penyimpanan masuk ke riwayat
            $stencil->update($data);
            StencilVerification::create($data + [
                'stencil_id' => $stencil->id,
                'dicatat_oleh' => auth()->user()?->name,
            ]);
        });

        return redirect()->route('verification.index', array_filter([
            's' => $stencil->id,
            'q' => $request->input('q'),
            'status' => $request->input('status'),
        ]))->with('sukses', "Verification {$stencil->stencil_no} berhasil disimpan ({$data['result']}).");
    }
}
