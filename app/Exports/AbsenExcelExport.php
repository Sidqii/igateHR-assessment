<?php

namespace App\Exports;

use Carbon\Carbon;
use App\Models\Employee;
use Carbon\CarbonPeriod;
use App\Models\TalentaAbsen;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AbsenExcelExport implements FromView, WithStyles
{
    protected $absensiLengkap, $idKaryawan, $karyawan, $periode, $range;

    public function __construct($absensiLengkap, $idKaryawan, $karyawan, $periode, $range)
    {
        $this->absensiLengkap = $absensiLengkap;
        $this->idKaryawan = $idKaryawan;
        $this->karyawan = $karyawan;
        $this->periode = $periode;
        $this->range = $range;
    }

    public function view(): View
    {
        return view('export.absen-excel', [
            'absensiLengkap' => $this->absensiLengkap,
            'idKaryawan' => $this->idKaryawan,
            'karyawan' => $this->karyawan,
            'periode' => $this->periode,
            'range' => $this->range
        ]);
    }

    public function styles(Worksheet $sheet)
    {
        // Tebalkan header
        $sheet->getStyle('A6:H6')->getFont()->setBold(true);

        $sheet->getStyle('A6:H6')
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('FFD9D9D9');

        // Tambahkan border ke seluruh tabel
        $lastRow = $sheet->getHighestRow();
        $lastColumn = $sheet->getHighestColumn();
        $sheet->getStyle("A6:{$lastColumn}{$lastRow}")
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        // Rata tengah untuk header tabel
        $sheet->getStyle("A6:H6")
            ->getAlignment()
            ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
            ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        // Loop baris isi tabel (mulai dari baris ke-7)
        $row = 7;
        foreach ($this->absensiLengkap as $att) {
            // warna merah jika shift_in = 00:00:00
            if ($att['shift_in'] === '00:00:00') {
                $sheet->getStyle("B{$row}")->getFont()->getColor()->setRGB('FF0000');
            }

            // Jika clock_in tidak kosong dan shift_in valid
            if (!empty($att['clock_in']) && $att['shift_in'] !== '00:00:00') {
                $shiftIn = Carbon::parse($att['shift_in']);
                $clockIn = Carbon::parse($att['clock_in']);

                if ($clockIn->greaterThan($shiftIn)) {
                    $diffSeconds = $shiftIn->diffInSeconds($clockIn);

                    // 0-15 menit = oranye
                    if ($diffSeconds <= 959) {
                        // $sheet->getStyle("E{$row}")->getFont()->getColor()->setRGB('FFA500');
                        $sheet->getStyle("A{$row}:H{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFA500');
                    }
                    // >15 menit = merah
                    elseif ($diffSeconds > 959) {
                        $sheet->getStyle("A{$row}:H{$row}")->getFont()->getColor()->setRGB('FFFFFF');   // warna tulisan putih
                        $sheet->getStyle("A{$row}:H{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FF0000');
                    }
                }
            }

            $row++;
        }

        // Auto-size kolom
        foreach (range('A', 'H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
            }
        ];
    }
}
