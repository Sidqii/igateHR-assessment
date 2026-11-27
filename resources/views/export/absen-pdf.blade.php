<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Report Absen</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('img/favicon.png') }}" type="image/png">
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th {
            text-align: center;
        }

        td {
            padding: 5px;
            text-align: left;
        }

        header {
            top: -40px;
            left: 0px;
            right: 0px;
            height: 100px;
            text-align: left;
        }

        footer {
            position: fixed;
            bottom: -30px;
            left: 0px;
            right: 0px;
            height: 30px;
            text-align: center;
            font-size: 10px;
        }

        .pagenum:before {
            content: counter(page);
        }
    </style>
</head>

<body>
    <header>
        <div style="text-align: center"><img src="{{ $logoBase64 }}" alt="Company Logo" height="50"></div>
        <div style="font-size:14px; font-weight:bold; text-align: center">LAPORAN ABSENSI KARYAWAN</div>
        <div style="font-size:12px; margin-top: 10px;">
            Karyawan : {{ $id_karyawan }} - {{ $nama_depan }} {{ $nama_belakang }}<br>
            @if ($periode === 'range_tgl')
                Periode : {{ \Carbon\Carbon::parse($tglAwal)->translatedFormat('d F Y') }} -
                {{ \Carbon\Carbon::parse($tglAkhir)->translatedFormat('d F Y') }}<br>
            @else
                Periode : {{ ucwords($periode) }} | {{ ucwords($range) }}<br>
            @endif
            Branch : {{ $branch }}
        </div>
    </header>

    <footer>
        <hr>
        <div>© {{ date('Y') }} PT. Danpac Pharma. All rights reserved.</div>
        <div>Page <span class="pagenum"></span></div>
    </footer>

    <main>
        <div style="text-align:center; margin-top: 10px;">
            <table>
                <tr>
                    <td width="170">
                        Total Hari Kerja : {{ $nilaiHariKerja }}<br>
                        Total Kehadiran : {{ $nilaiKehadiran }}
                    </td>
                    <td style="text-align: center">
                        <img src="{{ $hadirPie }}" alt="Hadir Pie" width="250">
                    </td>
                </tr>
            </table>
            <table>
                <tr>
                    <td width="170">
                        Total Ontime : {{ $nilaiOntime }}<br>
                        Total Telat <= 15 Menit : {{ $nilaiTelat15 }}<br>
                            Total Telat > 15 Menit : {{ $nilaiTelatLebih15 }}
                    </td>
                    <td style="text-align: center">
                        <img src="{{ $telatPie }}" alt="Telat Pie" width="250">
                    </td>
                </tr>
            </table>
            <table>
                <tr>
                    <td width="170">
                        Jumlah Cuti : {{ $saldoAwalCuti ?? 0 }}<br>
                        Terpakai : {{ $cutiTerpakai ?? 0 }}<br>
                        Sisa : {{ $cutiSisa ?? 0 }}
                    </td>
                    <td style="text-align: center">
                        <img src="{{ $cutiPie }}" alt="Cuti Pie" width="250">
                    </td>
                </tr>
            </table>
        </div>

        <div style="page-break-before: always;"></div>

        <div style="text-align:center">
            <table>
                <tr>
                    <td style="font-size:12px; font-weight:bold; text-align: center">
                        Kehadiran
                    </td>
                </tr>
                <tr>
                    <td>
                        <img src="{{ $hadirBar }}" alt="Hadir Bar" width="700" height="240">
                    </td>
                </tr>
            </table>

            <table>
                <tr>
                    <td style="font-size:12px; font-weight:bold; text-align: center">
                        Keterlambatan
                    </td>
                </tr>
                <tr>
                    <td>
                        <img src="{{ $telatBar }}" alt="Telat Bar" width="700" height="240">
                    </td>
                </tr>
            </table>

            <table>
                <tr>
                    <td style="font-size:12px; font-weight:bold; text-align: center">
                        Cuti
                    </td>
                </tr>
                <tr>
                    <td>
                        <img src="{{ $cutiBar }}" alt="Cuti Bar" width="700" height="240">
                    </td>
                </tr>
            </table>

        </div>

        <!-- PAKSA HALAMAN BARU -->
        <div style="page-break-before: always;"></div>

        <table>
            <thead>
                <tr>
                    <th>NO</th>
                    <th>TANGGAL</th>
                    <th>SCHEDULE IN</th>
                    <th>SCHEDULE OUT</th>
                    <th>CLOCK IN</th>
                    <th>CLOCK OUT</th>
                    <th>LOKASI</th>
                    <th>KATEGORI</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($absensiLengkap as $index => $att)
                    @if (
                        $att['clock_in'] &&
                            $att['clock_in'] > $att['shift_in'] &&
                            \Carbon\Carbon::parse($att['clock_in']) > \Carbon\Carbon::parse($att['shift_in'])->addSeconds(59) &&
                            \Carbon\Carbon::parse($att['clock_in']) <= \Carbon\Carbon::parse($att['shift_in'])->addSeconds(959))
                        <tr style="background-color: orange">
                            <td>
                                {{ $index + 1 }}
                            </td>
                            <td>
                                @if ($att['shift_in'] == '00:00:00')
                                    <div style="color: red;">
                                        {{ $att['hari'] }},
                                        {{ \Carbon\Carbon::parse($att['tanggal'])->translatedFormat('d F Y') }}
                                    </div>
                                @else
                                    {{ $att['hari'] }},
                                    {{ \Carbon\Carbon::parse($att['tanggal'])->translatedFormat('d F Y') }}
                                @endif
                            </td>
                            <td>{{ $att['shift_in'] }}</td>
                            <td>{{ $att['shift_out'] }}</td>
                            <td>
                                {{ $att['clock_in'] }}
                            </td>
                            <td>
                                {{ $att['clock_out'] }}
                            </td>
                            <td>
                                {{ $att['lokasi'] }}
                            </td>
                            <td>
                                {{ $att['timeoff'] }} {{ $att['req_type'] }}
                            </td>
                        </tr>
                    @elseif (
                        $att['clock_in'] &&
                            $att['clock_in'] > $att['shift_in'] &&
                            \Carbon\Carbon::parse($att['clock_in']) > \Carbon\Carbon::parse($att['shift_in'])->addSeconds(959))
                        <tr style="background-color: red">
                            <td>
                                {{ $index + 1 }}
                            </td>
                            <td>
                                @if ($att['shift_in'] == '00:00:00')
                                    <div style="color: red;">
                                        {{ $att['hari'] }},
                                        {{ \Carbon\Carbon::parse($att['tanggal'])->translatedFormat('d F Y') }}
                                    </div>
                                @else
                                    {{ $att['hari'] }},
                                    {{ \Carbon\Carbon::parse($att['tanggal'])->translatedFormat('d F Y') }}
                                @endif
                            </td>
                            <td>{{ $att['shift_in'] }}</td>
                            <td>{{ $att['shift_out'] }}</td>
                            <td>
                                {{ $att['clock_in'] }}
                            </td>
                            <td>
                                {{ $att['clock_out'] }}
                            </td>
                            <td>
                                {{ $att['lokasi'] }}
                            </td>
                            <td>
                                {{ $att['timeoff'] }} {{ $att['req_type'] }}
                            </td>
                        </tr>
                    @else
                        <tr>
                            <td>
                                {{ $index + 1 }}
                            </td>
                            <td>
                                @if ($att['shift_in'] == '00:00:00')
                                    <div style="color: red;">
                                        {{ $att['hari'] }},
                                        {{ \Carbon\Carbon::parse($att['tanggal'])->translatedFormat('d F Y') }}
                                    </div>
                                @else
                                    {{ $att['hari'] }},
                                    {{ \Carbon\Carbon::parse($att['tanggal'])->translatedFormat('d F Y') }}
                                @endif
                            </td>
                            <td>{{ $att['shift_in'] }}</td>
                            <td>{{ $att['shift_out'] }}</td>
                            <td>
                                {{ $att['clock_in'] }}
                            </td>
                            <td>
                                {{ $att['clock_out'] }}
                            </td>
                            <td>
                                {{ $att['lokasi'] }}
                            </td>
                            <td>
                                {{ $att['timeoff'] }} {{ $att['req_type'] }}
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    </main>

</body>

</html>
