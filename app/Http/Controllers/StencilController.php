<?php

namespace App\Http\Controllers;

use App\Models\Stencil;
use App\Models\StencilLog;
use App\Services\StencilExporter;
use App\Services\StencilImporter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class StencilController extends Controller
{
    private const REMARK = ['RUNNING', 'SCRAP', 'OBS', 'PROTOTYPE', 'LAINNYA'];

    private const SIDE = ['TOP', 'BOT', 'TOP & BOT'];

    /** kolom yang boleh dipakai untuk mengurutkan tabel */
    private const URUT = ['item', 'customer', 'model', 'date', 'stencil_no', 'result', 'verification_date', 'remark'];

    /** Terapkan filter + urutan dari URL. Dipakai oleh tabel dan export supaya hasilnya selalu sama. */
    private function saring(Request $request): array
    {
        $cari = trim((string) $request->query('q', ''));
        $customer = (string) $request->query('customer', '');
        $result = (string) $request->query('result', '');
        $remark = (string) $request->query('remark', '');
        $tanggal = (string) $request->query('date', '');
        $urut = in_array($request->query('sort'), self::URUT, true) ? $request->query('sort') : 'item';
        $arah = $request->query('dir') === 'desc' ? 'desc' : 'asc';

        $query = Stencil::query();

        if ($cari !== '') {
            $like = '%'.addcslashes($cari, '\\%_').'%';
            $query->where(function ($w) use ($like) {
                foreach (['item', 'customer', 'model', 'label', 'ref', 'stencil_no'] as $kolom) {
                    $w->orWhere($kolom, 'like', $like);
                }
            });
        }
        if ($customer !== '') {
            $query->where('customer', $customer);
        }
        if ($result === 'BELUM') {
            $query->whereNull('result');
        } elseif (in_array($result, ['MATCH', 'MISMATCH'], true)) {
            $query->where('result', $result);
        }
        if (in_array($remark, self::REMARK, true)) {
            $query->where('remark', $remark);
        }
        if ($tanggal !== '' && strtotime($tanggal) !== false) {
            $query->whereDate('date', $tanggal);
        }

        if ($urut === 'item') {
            $query->orderByRaw('CAST(item AS UNSIGNED) '.$arah);
        } else {
            $query->orderBy($urut, $arah);
        }
        $query->orderBy('id');

        return [
            $query,
            ['q' => $cari, 'customer' => $customer, 'result' => $result, 'remark' => $remark, 'date' => $tanggal],
            $urut,
            $arah,
        ];
    }

    public function index(Request $request)
    {
        [$query, $f, $urut, $arah] = $this->saring($request);

        $customers = Stencil::query()->distinct()->orderBy('customer')->pluck('customer');

        return view('stencils.index', [
            'stencils' => $query->paginate(25)->withQueryString(),
            'customers' => $customers,
            'notis' => StencilImporter::customerMirip($customers),
            'f' => $f,
            'urut' => $urut,
            'arah' => $arah,
            'urutUrl' => fn (string $k) => route('stencils.index', array_merge($request->query(), [
                'sort' => $k,
                'dir' => ($urut === $k && $arah === 'asc') ? 'desc' : 'asc',
                'page' => null,
            ])),
            'daftarRemark' => self::REMARK,
        ]);
    }

    /** Export ke Excel: semua data sesuai filter/pencarian/urutan yang sedang aktif (bukan hanya halaman ini). */
    public function export(Request $request, StencilExporter $ekspor)
    {
        [$query] = $this->saring($request);

        $file = $ekspor->buat($query->cursor());

        return response()->download($file, 'stencil-'.now()->format('Y-m-d-His').'.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    public function create()
    {
        return view('stencils.form', $this->dataForm(new Stencil(['remark' => 'RUNNING'])));
    }

    public function store(Request $request)
    {
        $stencil = Stencil::create($this->validasi($request, null));

        return redirect()->route('stencils.index')
            ->with('sukses', "Stencil {$stencil->stencil_no} berhasil ditambahkan.");
    }

    public function show(Stencil $stencil)
    {
        return view('stencils.show', ['stencil' => $stencil]);
    }

    public function edit(Stencil $stencil)
    {
        return view('stencils.form', $this->dataForm($stencil));
    }

    public function update(Request $request, Stencil $stencil)
    {
        $stencil->update($this->validasi($request, $stencil));

        return redirect()->route('stencils.index')
            ->with('sukses', "Stencil {$stencil->stencil_no} berhasil diperbarui.");
    }

    public function destroy(Stencil $stencil)
    {
        $no = $stencil->stencil_no;
        $stencil->delete();

        return back()->with('sukses', "Stencil {$no} dihapus. Masih bisa dipulihkan dari menu Stencil terhapus.");
    }

    // ---------- stencil terhapus ----------

    public function terhapus()
    {
        return view('stencils.trash', [
            'daftar' => Stencil::onlyTrashed()->orderByDesc('deleted_at')->paginate(25),
        ]);
    }

    public function pulihkan(int $id)
    {
        $stencil = Stencil::onlyTrashed()->findOrFail($id);

        $dipakai = Stencil::where('stencil_no', $stencil->stencil_no)->first();
        if ($dipakai) {
            return back()->with('gagal', "Tidak bisa dipulihkan: STENCIL NO {$stencil->stencil_no} sekarang dipakai ITEM {$dipakai->item}. Ubah atau hapus yang itu dulu.");
        }

        $stencil->restore();

        return redirect()->route('stencils.trash')->with('sukses', "Stencil {$stencil->stencil_no} sudah dipulihkan.");
    }

    // ---------- Import Excel ----------

    public function importForm()
    {
        return view('stencils.import');
    }

    public function importUnggah(Request $request)
    {
        $request->validate(
            ['file' => 'required|file|mimes:xlsx|max:10240'],
            [
                'file.required' => 'Pilih file Excel dulu.',
                'file.mimes' => 'File harus berformat .xlsx.',
                'file.max' => 'Ukuran file maksimal 10 MB.',
                'file.uploaded' => 'File gagal diunggah.',
            ]
        );

        $this->hapusTemp();
        $path = $request->file('file')->storeAs('import-tmp', Str::uuid().'.xlsx');
        session(['import_file' => $path]);

        return redirect()->route('stencils.import.preview');
    }

    public function importPratinjau(StencilImporter $impor)
    {
        $hasil = $this->analisis($impor);
        if ($hasil instanceof \Illuminate\Http\RedirectResponse) {
            return $hasil;
        }

        return view('stencils.import-preview', ['hasil' => $hasil]);
    }

    public function importKonfirmasi(StencilImporter $impor)
    {
        $hasil = $this->analisis($impor);
        if ($hasil instanceof \Illuminate\Http\RedirectResponse) {
            return $hasil;
        }

        $berhasil = DB::transaction(fn () => $impor->simpan($hasil['valid']));
        $this->hapusTemp();
        StencilLog::catat('impor', null, null, "{$berhasil} stencil diimpor dari Excel ({$hasil['dibaca']} baris dibaca)");

        return redirect()->route('stencils.import')->with('laporan', [
            'dibaca' => $hasil['dibaca'],
            'berhasil' => $berhasil,
            'gagal' => count($hasil['invalid']),
            'dilewati' => count($hasil['duplikat']),
            'invalid' => $hasil['invalid'],
            'duplikat' => $hasil['duplikat'],
        ]);
    }

    public function importBatal()
    {
        $this->hapusTemp();

        return redirect()->route('stencils.index')->with('sukses', 'Import dibatalkan. File sementara sudah dihapus.');
    }

    // ---------- bantuan ----------

    /** @return array|\Illuminate\Http\RedirectResponse */
    private function analisis(StencilImporter $impor)
    {
        $path = session('import_file');
        if (! $path || ! str_starts_with($path, 'import-tmp/') || ! Storage::exists($path)) {
            return redirect()->route('stencils.import')->withErrors(['file' => 'Unggah file Excel dulu.']);
        }

        try {
            return $impor->analyze(Storage::path($path));
        } catch (RuntimeException $e) {
            $pesan = $e->getMessage();
        } catch (\Throwable) {
            $pesan = 'File tidak bisa dibaca. Pastikan file asli .xlsx dan tidak rusak.';
        }

        $this->hapusTemp();

        return redirect()->route('stencils.import')->withErrors(['file' => $pesan]);
    }

    private function hapusTemp(): void
    {
        $path = session()->pull('import_file');
        if ($path && str_starts_with($path, 'import-tmp/')) {
            Storage::delete($path);
        }
    }

    private function dataForm(Stencil $stencil): array
    {
        return [
            'stencil' => $stencil,
            'kolomTeks' => [
                ['item', 'ITEM', true],
                ['customer', 'CUSTOMER', true],
                ['model', 'MODEL', true],
                ['ref', 'REF', true],
                ['thk', 'THK (mils)', true],
                ['stencil_no', 'STENCIL NO', true],
                ['rev', 'REV', false],
            ],
            'daftarRemark' => self::REMARK,
            'daftarSide' => self::SIDE,
            'customers' => Stencil::query()->distinct()->orderBy('customer')->pluck('customer'),
        ];
    }

    private function validasi(Request $request, ?Stencil $sendiri): array
    {
        $data = $request->validate([
            'item' => 'required|string|max:255',
            'customer' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'label' => 'nullable|string',
            'ref' => 'required|string|max:255',
            'thk' => 'required|string|max:255',
            'date' => 'nullable|date',
            'rev' => 'nullable|string|max:100',
            'stencil_no' => 'required|string|max:255',
            'side' => ['nullable', Rule::in(self::SIDE)],
            'remark' => ['required', Rule::in(self::REMARK)],
            'remark_other' => ['nullable', 'required_if:remark,LAINNYA', 'string', 'max:255'],
        ], [
            'required' => ':attribute wajib diisi.',
            'required_if' => ':attribute wajib diisi kalau REMARK = LAINNYA.',
            'max' => ':attribute terlalu panjang (maksimal :max karakter).',
            'date' => ':attribute bukan tanggal yang valid.',
            'in' => 'Pilihan :attribute tidak valid.',
        ], [
            'item' => 'ITEM', 'customer' => 'CUSTOMER', 'model' => 'MODEL', 'label' => 'LABEL',
            'ref' => 'REF', 'thk' => 'THK', 'date' => 'DATE', 'rev' => 'REV',
            'stencil_no' => 'STENCIL NO', 'side' => 'SIDE', 'remark' => 'REMARK',
            'remark_other' => 'REMARK LAINNYA',
        ]);

        // rapikan: CUSTOMER kapital tanpa spasi berlebih (sama seperti import)
        $data['customer'] = mb_strtoupper(trim(preg_replace('/\s+/u', ' ', $data['customer'])));
        if ($data['remark'] !== 'LAINNYA') {
            $data['remark_other'] = null;
        }

        $data['item'] = trim($data['item']);
        $data['stencil_no'] = trim($data['stencil_no']);
        $this->periksaDuplikat($request, $data, $sendiri);

        return $data;
    }

    /**
     * STENCIL NO yang sama selalu ditolak.
     * MODEL + REF yang sama ditolak juga, kecuali kotak "tetap simpan" dicentang.
     */
    private function periksaDuplikat(Request $request, array $data, ?Stencil $sendiri): void
    {
        $lain = fn () => Stencil::query()->when($sendiri, fn ($q) => $q->where('id', '!=', $sendiri->id));

        $samaNomor = $lain()->where('stencil_no', $data['stencil_no'])->first();
        if ($samaNomor) {
            throw ValidationException::withMessages([
                'stencil_no' => "STENCIL NO {$data['stencil_no']} sudah dipakai ITEM {$samaNomor->item} ({$samaNomor->model}).",
            ]);
        }

        if (! $request->boolean('abaikan_duplikat')) {
            $samaModel = $lain()->where('model', $data['model'])->where('ref', $data['ref'])->first();
            if ($samaModel) {
                throw ValidationException::withMessages([
                    'duplikat' => "MODEL {$data['model']} dengan REF {$data['ref']} sudah ada (ITEM {$samaModel->item}, STENCIL NO {$samaModel->stencil_no}). "
                        .'Kalau memang sengaja, centang "Tetap simpan" lalu simpan lagi.',
                ]);
            }
        }
    }
}
