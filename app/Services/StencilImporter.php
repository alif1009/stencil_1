<?php

namespace App\Services;

use App\Models\Stencil;
use RuntimeException;
use ZipArchive;

class StencilImporter
{
    /**
     * Baca file Excel dan periksa isinya tanpa menyimpan apa pun.
     *
     * @return array{dibaca:int, valid:array, invalid:array, duplikat:array, customer:array}
     */
    public function analyze(string $file): array
    {
        $hasil = ['dibaca' => 0, 'valid' => [], 'invalid' => [], 'duplikat' => [], 'customer' => []];

        // data yang sudah ada di database, untuk mendeteksi duplikat
        $nomor = [];
        $modelRef = [];
        $customer = [];
        foreach (Stencil::query()->get(['stencil_no', 'model', 'ref', 'customer']) as $s) {
            $nomor[mb_strtoupper($s->stencil_no)] = 'data yang sudah ada';
            $modelRef[mb_strtoupper($s->model.'|'.$s->ref)] = 'data yang sudah ada';
            $customer[] = $s->customer;
        }

        $kolom = null;

        foreach ($this->bacaXlsx($file) as $baris => $sel) {
            $judul = array_map(fn ($v) => mb_strtoupper($this->rapikan($v)), $sel);

            // baris header (juga yang berulang di tiap halaman) tidak dianggap data
            if (in_array('STENCIL NO', $judul, true) && in_array('CUSTOMER', $judul, true)) {
                if ($kolom === null) {
                    $kolom = array_flip($judul);
                    $hilang = [];
                    foreach (['ITEM', 'CUSTOMER', 'MODEL', 'REF', 'STENCIL NO'] as $k) {
                        if (! isset($kolom[$k])) {
                            $hilang[] = $k;
                        }
                    }
                    if (! isset($kolom['THK(MILS)']) && ! isset($kolom['THK (MILS)']) && ! isset($kolom['THK'])) {
                        $hilang[] = 'THK';
                    }
                    if ($hilang) {
                        throw new RuntimeException('Kolom wajib tidak ditemukan: '.implode(', ', $hilang));
                    }
                }

                continue;
            }

            if ($kolom === null) {
                continue;
            }

            $ambil = function (string ...$nama) use ($kolom, $sel): string {
                foreach ($nama as $n) {
                    if (isset($kolom[$n])) {
                        return $this->rapikan($sel[$kolom[$n]] ?? '');
                    }
                }

                return '';
            };

            $data = [
                'item' => $ambil('ITEM'),
                'customer' => mb_strtoupper($ambil('CUSTOMER')),
                'model' => $ambil('MODEL'),
                'label' => $ambil('MODEL / PART NO', 'LABEL') ?: null,
                'ref' => $ambil('REF'),
                'thk' => $ambil('THK(MILS)', 'THK (MILS)', 'THK'),
                'stencil_no' => $ambil('STENCIL NO'),
            ];

            // baris kosong atau baris judul halaman
            if ($data['customer'] === '' && $data['stencil_no'] === '' && $data['item'] === '') {
                continue;
            }

            $hasil['dibaca']++;
            $customer[] = $data['customer'];
            $info = ['baris' => $baris, 'item' => $data['item'], 'stencil_no' => $data['stencil_no'], 'alasan' => ''];

            $kosong = array_keys(array_filter(array_diff_key($data, ['label' => 1]), fn ($v) => $v === ''));
            if ($kosong) {
                $hasil['invalid'][] = ['alasan' => 'Kolom wajib kosong: '.implode(', ', array_map('strtoupper', $kosong))] + $info;
                continue;
            }

            $tanggal = $ambil('DATE');
            if ($tanggal !== '') {
                if (is_numeric($tanggal)) {
                    // angka serial Excel
                    $tanggal = gmdate('Y-m-d', ((int) $tanggal - 25569) * 86400);
                } elseif (($waktu = strtotime($tanggal)) !== false) {
                    $tanggal = date('Y-m-d', $waktu);
                } else {
                    $hasil['invalid'][] = ['alasan' => "DATE tidak terbaca: {$tanggal}"] + $info;
                    continue;
                }
            }

            $sideAsli = $ambil('SIDE');
            $side = match (preg_replace('/\s+/', '', mb_strtoupper($sideAsli))) {
                '' => null,
                'TOP' => 'TOP',
                'BOT', 'BOTTOM' => 'BOT',
                'T&B', 'TOP&BOT', 'BOT&TOP', 'TOP/BOT', 'BOT/TOP', 'TOP&BOTTOM' => 'TOP & BOT',
                default => false,
            };
            if ($side === false) {
                $hasil['invalid'][] = ['alasan' => "SIDE tidak dikenal: {$sideAsli} (harus TOP, BOT, atau TOP & BOT)"] + $info;
                continue;
            }

            // duplikat: STENCIL NO sama, atau kombinasi MODEL + REF sama
            $kunciNomor = mb_strtoupper($data['stencil_no']);
            $kunciModel = mb_strtoupper($data['model'].'|'.$data['ref']);
            if (isset($nomor[$kunciNomor])) {
                $hasil['duplikat'][] = ['alasan' => "STENCIL NO {$data['stencil_no']} sama dengan ".$this->asal($nomor[$kunciNomor])] + $info;
                continue;
            }
            if (isset($modelRef[$kunciModel])) {
                $hasil['duplikat'][] = ['alasan' => 'MODEL dan REF sama dengan '.$this->asal($modelRef[$kunciModel])] + $info;
                continue;
            }
            $nomor[$kunciNomor] = $modelRef[$kunciModel] = "baris {$baris} di file ini";

            // REMARK / REMARKS: nilai standar dipakai langsung, teks lain menjadi LAINNYA + keterangan
            $remark = $ambil('REMARK') ?: $ambil('REMARKS');
            $catatan = $remark !== '' && ! in_array(mb_strtoupper($remark), ['RUNNING', 'SCRAP', 'OBS', 'PROTOTYPE'], true);

            $rev = $ambil('REV');

            $hasil['valid'][] = [
                'baris' => $baris,
                'data' => $data + [
                    'date' => $tanggal ?: null,
                    'rev' => $rev === '' ? null : ($rev === '0' ? '00' : $rev),
                    'side' => $side,
                    'remark' => $catatan ? 'LAINNYA' : ($remark === '' ? 'RUNNING' : mb_strtoupper($remark)),
                    'remark_other' => $catatan ? $remark : null,
                ],
            ];
        }

        if ($kolom === null) {
            throw new RuntimeException('Baris header (CUSTOMER, STENCIL NO) tidak ditemukan di sheet pertama.');
        }

        $hasil['customer'] = self::customerMirip($customer);

        return $hasil;
    }

    /** Simpan data valid ke database, mengembalikan jumlah yang tersimpan. */
    public function simpan(array $valid): int
    {
        $sekarang = now();
        $jumlah = 0;

        foreach (array_chunk($valid, 200) as $potong) {
            Stencil::insert(array_map(
                fn ($r) => $r['data'] + ['created_at' => $sekarang, 'updated_at' => $sekarang],
                $potong
            ));
            $jumlah += count($potong);
        }

        return $jumlah;
    }

    /**
     * Cari nama CUSTOMER yang mirip dan kemungkinan tidak konsisten,
     * misalnya REVVITY / REVITY atau DRUCKER / DRUCKER DIAGNOSTICS.
     * Hanya memberi tahu, tidak menggabungkan.
     *
     * @return array<int, array{0:string, 1:string}>
     */
    public static function customerMirip(iterable $nama): array
    {
        $unik = [];
        foreach ($nama as $n) {
            if ($n !== null && $n !== '') {
                $unik[$n] = true;
            }
        }
        $unik = array_keys($unik);
        sort($unik);

        $pasangan = [];
        $jumlah = count($unik);
        for ($i = 0; $i < $jumlah; $i++) {
            for ($j = $i + 1; $j < $jumlah; $j++) {
                [$a, $b] = [$unik[$i], $unik[$j]];
                [$pendek, $panjang] = strlen($a) <= strlen($b) ? [$a, $b] : [$b, $a];

                $awalan = str_starts_with($panjang, $pendek.' ');
                $mirip = strlen($pendek) >= 5 && strlen($panjang) - strlen($pendek) <= 1 && levenshtein($a, $b) === 1;

                if ($awalan || $mirip) {
                    $pasangan[] = [$a, $b];
                }
            }
        }

        return $pasangan;
    }

    private function asal(string $asal): string
    {
        return $asal;
    }

    private function rapikan(string $teks): string
    {
        return trim(preg_replace('/\s+/u', ' ', $teks));
    }

    /** Baca sheet pertama file .xlsx: [nomor baris => [indeks kolom => teks]] */
    private function bacaXlsx(string $file): iterable
    {
        $zip = new ZipArchive;
        if ($zip->open($file) !== true) {
            throw new RuntimeException('File bukan .xlsx yang valid.');
        }

        $teksBersama = [];
        if (($xml = $zip->getFromName('xl/sharedStrings.xml')) !== false) {
            foreach (simplexml_load_string($xml)->si as $si) {
                $teks = (string) $si->t;
                foreach ($si->r as $potongan) {
                    $teks .= (string) $potongan->t;
                }
                $teksBersama[] = $teks;
            }
        }

        // cari file XML milik sheet pertama
        $workbook = simplexml_load_string($zip->getFromName('xl/workbook.xml'));
        $id = (string) $workbook->sheets->sheet[0]->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships')['id'];
        $target = 'worksheets/sheet1.xml';
        foreach (simplexml_load_string($zip->getFromName('xl/_rels/workbook.xml.rels'))->Relationship as $rel) {
            if ((string) $rel['Id'] === $id) {
                $target = (string) $rel['Target'];
            }
        }
        $target = str_starts_with($target, '/') ? ltrim($target, '/') : 'xl/'.$target;

        $sheet = simplexml_load_string($zip->getFromName($target));
        $zip->close();

        foreach ($sheet->sheetData->row as $row) {
            $sel = [];
            foreach ($row->c as $c) {
                // "C12" -> indeks kolom 2
                $indeks = 0;
                foreach (str_split(preg_replace('/\d+/', '', (string) $c['r'])) as $huruf) {
                    $indeks = $indeks * 26 + ord($huruf) - 64;
                }

                $sel[$indeks - 1] = match ((string) $c['t']) {
                    's' => $teksBersama[(int) $c->v] ?? '',
                    'inlineStr' => (string) $c->is->t,
                    'str' => (string) $c->v,
                    default => is_numeric((string) $c->v) ? (string) (float) $c->v : (string) $c->v,
                };
            }

            yield (int) $row['r'] => $sel;
        }
    }
}
