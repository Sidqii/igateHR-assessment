<?php

namespace App\Exports;

use App\Models\Umut;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RekapUmutExport implements FromView, WithStyles, ShouldAutoSize, WithEvents

{
    protected $umuts, $days, $tahun, $bulan, $rekap, $schedules, $pt, $totalHari, $totalAkhir;

    public function __construct($umuts, $days, $tahun, $bulan, $rekap, $schedules, $pt, $totalHari, $totalAkhir)
    {
        $this->umuts = $umuts;
        $this->days = $days;
        $this->tahun = $tahun;
        $this->bulan = $bulan;
        $this->rekap = $rekap;
        $this->schedules = $schedules;
        $this->pt = $pt;
        $this->totalHari = $totalHari;
        $this->totalAkhir = $totalAkhir;
    }

    public function view(): View
    {
        return view('export.umut-excel', [
            'umuts' => $this->umuts,
            'days' => $this->days,
            'tahun' => $this->tahun,
            'bulan' => $this->bulan,
            'rekap' => $this->rekap,
            'schedules' => $this->schedules,
            'pt' => $this->pt,
            'totalHari' => $this->totalHari,
            'totalAkhir' => $this->totalAkhir,

        ]);
    }

    public function styles(Worksheet $sheet)
    {
        // Tebalkan header
        $sheet->getStyle('A1:AX2')->getFont()->setBold(true);

        $sheet->getStyle('A1:AX2')
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('FFD9D9D9');

        // Tambahkan border ke seluruh tabel
        $lastRow = $sheet->getHighestRow();
        $lastColumn = $sheet->getHighestColumn();
        $sheet->getStyle("A1:{$lastColumn}{$lastRow}")
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        // Rata tengah untuk semua isi tabel
        $sheet->getStyle("A1:{$lastColumn}{$lastRow}")
            ->getAlignment()
            ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
            ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        // Rata kiri untuk NIK dan Nama di kolom B dan C
        $sheet->getStyle("B3:C{$lastRow}")
            ->getAlignment()
            ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

        // Rata kanan untul format angka
        $sheet->getStyle("AP3:AX{$lastRow}")
            ->getAlignment()
            ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);

        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastRow = $sheet->getHighestRow();

                // Mapping warna simbol
                $colorMap = [
                    'Z'  => 'FFFF9900', // orange
                    'S'  => 'FF00B050', // hijau
                    'C'  => '00FFFF', // aqua
                    'PC' => '00FFFF', // aqua
                    'UC' => '00FFFF', // aqua
                ];

                $warnaMerah = 'FFFF0000'; // warna merah untuk dayoff / holiday

                // Loop data baris (mulai dari row 3, karena header di row 1-2)
                foreach ($this->rekap as $index => $r) {
                    $rowNumber = $index + 3; // baris data di excel

                    foreach ($this->days as $colIndex => $day) {
                        // Kolom dimulai dari D (karena A=No, B=NIK, C=Nama)
                        $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex + 4);
                        $cellCoordinate = $columnLetter . $rowNumber;

                        $symbol = $r['data'][$day] ?? null;
                        // warna sesuai symbol Z,S,PC,C,UC
                        if ($symbol && isset($colorMap[$symbol])) {
                            $sheet->getStyle($cellCoordinate)->getFill()->setFillType(Fill::FILL_SOLID)
                                ->getStartColor()->setARGB($colorMap[$symbol]);

                            // optional: set warna font
                            $fontColor = 'FF000000';
                            $sheet->getStyle($cellCoordinate)->getFont()->getColor()->setARGB($fontColor);
                        }

                        // Mendapatkan shift_name
                        $shiftName = null;
                        if (isset($this->schedules[$r['user_id']])) {
                            $scheduleHari = $this->schedules[$r['user_id']]->get(\Carbon\Carbon::create($this->tahun, monthToNumber($this->bulan), $day)->toDateString());
                            $shiftName = $scheduleHari->shift_name ?? null;
                        }

                        // Cek untuk apakah shift hari tsb dayoff /National Holiday / No Working Hours
                        if (in_array($shiftName, ['dayoff', 'National Holiday', 'No Working Hours'])) {
                            // Warnai cell harinya merah
                            $sheet->getStyle($cellCoordinate)->getFill()
                                ->setFillType(Fill::FILL_SOLID)
                                ->getStartColor()
                                ->setARGB($warnaMerah);

                            // Set warna font hitam
                            $sheet->getStyle($cellCoordinate)->getFont()->getColor()->setARGB('FFFFFF');
                        }
                    }
                }

                // Untuk header tanggal di merahkan yang dayoff dan Libur Nasional
                foreach ($this->days as $colIndex => $day) {
                    // Kolom dimulai dari D (karena A=No, B=NIK, C=Nama)
                    $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex + 4);
                    $headerCell = $columnLetter . '2';  // Baris tanggal di header ada di row 2

                    // Gunakan user pertama untuk referensi jadwal
                    $firstUser = $this->rekap[0]['user_id'] ?? null;
                    $shiftName = null;

                    if ($firstUser && isset($this->schedules[$firstUser])) {
                        $scheduleHari = $this->schedules[$firstUser]->get(
                            \Carbon\Carbon::create($this->tahun, monthToNumber($this->bulan), $day)->toDateString()
                        );
                        $shiftName = $scheduleHari->shift_name ?? null;
                    }

                    if (in_array($shiftName, ['dayoff', 'National Holiday'])) {
                        $sheet->getStyle($headerCell)->getFont()
                            ->getColor()->setARGB($warnaMerah);
                    }
                }
            },
        ];
    }
}
