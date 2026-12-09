<?php

namespace App\Support;

use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class XlsxFile
{
    /**
     * Menulis berkas .xlsx sementara dan mengembalikan path-nya.
     * Baris pertama tiap sheet dicetak tebal. Teks selalu ditulis sebagai
     * teks (bukan rumus) sehingga aman dari injeksi rumus dan nol di depan
     * (mis. NIP 0123) tidak hilang.
     *
     * @param  array<int, array{title: string, rows: array<int, array<int, mixed>>}>  $sheets
     */
    public static function write(array $sheets): string
    {
        $book = new Spreadsheet();

        foreach (array_values($sheets) as $i => $def) {
            $sheet = $i === 0 ? $book->getActiveSheet() : $book->createSheet();
            $sheet->setTitle(Str::limit(preg_replace('/[\\\\\/\?\*\[\]:]/', '', $def['title']), 31, ''));

            $r = 1;
            $maxCol = 1;
            foreach ($def['rows'] as $row) {
                $c = 1;
                foreach ($row as $val) {
                    $coord = Coordinate::stringFromColumnIndex($c) . $r;
                    if (is_int($val) || is_float($val)) {
                        $sheet->setCellValueExplicit($coord, $val, DataType::TYPE_NUMERIC);
                    } else {
                        $sheet->setCellValueExplicit($coord, (string) ($val ?? ''), DataType::TYPE_STRING);
                    }
                    $c++;
                }
                $maxCol = max($maxCol, $c - 1);
                $r++;
            }

            $last = Coordinate::stringFromColumnIndex($maxCol);
            $sheet->getStyle("A1:{$last}1")->getFont()->setBold(true);
            $sheet->freezePane('A2');
            for ($c = 1; $c <= $maxCol; $c++) {
                $sheet->getColumnDimensionByColumn($c)->setAutoSize(true);
            }
        }

        $book->setActiveSheetIndex(0);

        $tmp = tempnam(sys_get_temp_dir(), 'xlsx');
        (new Xlsx($book))->save($tmp);
        $book->disconnectWorksheets();

        return $tmp;
    }
}
