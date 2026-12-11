<?php

namespace App\Services;

use RuntimeException;
use ZipArchive;

/**
 * Membuat file .xlsx sederhana tanpa library tambahan (hanya ZipArchive).
 * Kolom dan nama header dibuat sama dengan yang dibaca StencilImporter,
 * jadi hasil export bisa langsung di-import lagi.
 */
class StencilExporter
{
    private const KOLOM = [
        ['ITEM', 8], ['CUSTOMER', 26], ['MODEL', 18], ['MODEL / PART NO', 30], ['REF', 14], ['THK(MILS)', 11],
        ['DATE', 13], ['REV', 7], ['STENCIL NO', 14], ['SIDE', 11], ['RESULT', 12], ['DISCREPANCY', 26],
        ['VERIFICATION DATE', 18], ['VERIFY BY', 16], ['ACKNOWLEDGE BY', 18], ['REMARK', 22],
    ];

    /**
     * @param  iterable<\App\Models\Stencil>  $stencils
     * @return string lokasi file .xlsx sementara (hapus setelah dikirim)
     */
    public function buat(iterable $stencils): string
    {
        $baris = [array_column(self::KOLOM, 0)];
        foreach ($stencils as $s) {
            $baris[] = [
                $s->item, $s->customer, $s->model, $s->label, $s->ref, $s->thk,
                $s->date?->format('d-M-Y'), $s->rev, $s->stencil_no, $s->side, $s->result, $s->discrepancy,
                $s->verification_date?->format('d-M-Y'), $s->verify_by, $s->acknowledge_by,
                // teks bebas diekspor sebagai isinya saja supaya bisa di-import lagi
                $s->remark === 'LAINNYA' ? ($s->remark_other ?: 'LAINNYA') : $s->remark,
            ];
        }

        // folder sementara milik aplikasi sendiri (folder temp sistem di Windows sering tidak bisa ditulis)
        $folder = storage_path('app/private/export-tmp');
        if (! is_dir($folder) && ! mkdir($folder, 0775, true) && ! is_dir($folder)) {
            throw new RuntimeException('Folder sementara untuk export tidak bisa dibuat.');
        }
        $file = tempnam($folder, 'stx');
        $zip = new ZipArchive;
        if ($zip->open($file, ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Gagal membuat file Excel.');
        }

        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Stencil" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>');
        $zip->addFromString('xl/styles.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font></fonts><fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF031E9A"/></patternFill></fill></fills><borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="2"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/></cellXfs></styleSheet>');

        $kolom = '';
        foreach (self::KOLOM as $i => [, $lebar]) {
            $kolom .= '<col min="'.($i + 1).'" max="'.($i + 1).'" width="'.$lebar.'" customWidth="1"/>';
        }

        $isi = '';
        foreach ($baris as $r => $sel) {
            $isi .= '<row r="'.($r + 1).'">';
            foreach ($sel as $c => $nilai) {
                if ($nilai === null || $nilai === '') {
                    continue;
                }
                $teks = htmlspecialchars(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', (string) $nilai), ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $isi .= '<c r="'.self::huruf($c).($r + 1).'" t="inlineStr"'.($r === 0 ? ' s="1"' : '').'><is><t xml:space="preserve">'.$teks.'</t></is></c>';
            }
            $isi .= '</row>';
        }

        $zip->addFromString('xl/worksheets/sheet1.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews><cols>'.$kolom.'</cols><sheetData>'.$isi.'</sheetData></worksheet>');
        $zip->close();

        return $file;
    }

    private static function huruf(int $indeks): string
    {
        $h = '';
        for ($n = $indeks + 1; $n > 0; $n = intdiv($n - 1, 26)) {
            $h = chr(65 + ($n - 1) % 26).$h;
        }

        return $h;
    }
}