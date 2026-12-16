<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">

    <title>Rekap absensi {{ $id_karyawan }}</title>

    <style>
        @page {
            margin: 28px 32px;
        }

        body {
            color: #25334a;
            font: 10px/1.4 DejaVu Sans, sans-serif;
        }

        .header {
            display: table;
            width: 100%;
            padding-bottom: 12px;
            border-bottom: 2px solid #003adc;
        }

        .header-logo,
        .header-title {
            display: table-cell;
            vertical-align: top;
        }

        .header-logo {
            width: 42%;
        }

        .header-logo img {
            max-width: 155px;
            max-height: 52px;
        }

        .header-title {
            text-align: right;
        }

        .header-title strong {
            font-size: 16px;
        }

        .meta {
            margin: 12px 0 15px;
            color: #5d6f87;
            line-height: 1.7;
        }

        .metrics {
            width: 100%;
            margin: 10px 0 16px;
            border-collapse: collapse;
        }

        .metrics td {
            padding: 8px;
            border: 1px solid #dce4ef;
            background: #f0f3f8;
        }

        .metrics strong {
            display: block;
            margin-top: 3px;
            color: #25334a;
            font-size: 14px;
        }

        .charts {
            display: table;
            width: 100%;
            margin: 10px 0 15px;
            table-layout: fixed;
        }

        .chart {
            display: table-cell;
            width: 33.33%;
            padding: 4px;
            text-align: center;
            vertical-align: top;
        }

        .chart img {
            max-width: 100%;
            max-height: 118px;
        }

        h2 {
            margin: 15px 0 6px;
            font-size: 12px;
        }

        table.attendance {
            width: 100%;
            border-collapse: collapse;
            font-size: 8px;
        }

        table.attendance th,
        table.attendance td {
            padding: 5px;
            border: 1px solid #dce4ef;
            text-align: left;
        }

        table.attendance th {
            background: #e7edf7;
            font-size: 7px;
            text-transform: uppercase;
        }

        table.attendance tr:nth-child(even) td {
            background: #f4f6fa;
        }
    </style>
</head>

<body>
    <header class="header">
        <div class="header-logo">
            @if ($logoBase64)<img src="{{ $logoBase64 }}" alt="Danpac Pharma">@endif
        </div>

        <div class="header-title"><strong>REKAP ABSENSI</strong><br>PT. Danpac Pharma</div>
    </header>

    <div class="meta">
        Karyawan: {{ $id_karyawan }} · {{ $nama_depan }} {{ $nama_belakang }}<br>
        Periode:

        @if ($periode === 'range_tgl')
            {{ \Carbon\Carbon::parse($tglAwal)->translatedFormat('d F Y') }} –
            {{ \Carbon\Carbon::parse($tglAkhir)->translatedFormat('d F Y') }}
        @else
            {{ ucfirst($periode) }} · {{ $range }}
        @endif

        <br>Cabang: {{ $branch }}
    </div>

    <table class="metrics">
        <tr>
            <td>
                Hari kerja<strong>{{ $nilaiHariKerja }}</strong>
            </td>
            <td>
                Kehadiran<strong>{{ $nilaiKehadiran }}</strong>
            </td>
            <td>
                Tepat waktu<strong>{{ $nilaiOntime }}</strong>
            </td>
            <td>
                Telat ≤ 15 menit<strong>{{ $nilaiTelat15 }}</strong>
            </td>
            <td>
                Telat &gt; 15 menit<strong>{{ $nilaiTelatLebih15 }}</strong>
            </td>
        </tr>
    </table>

    <div class="meta">
        Saldo cuti awal: {{ $saldoAwalCuti ?? 0 }} · Terpakai: {{ $cutiTerpakai ?? 0 }} · Sisa: {{ $cutiSisa ?? 0 }}
    </div>

    @if ($hadirPie || $telatPie || $cutiPie)
        <div class="charts">
            @foreach ([['image' => $hadirPie, 'label' => 'Kehadiran'], ['image' => $telatPie, 'label' => 'Keterlambatan'], ['image' => $cutiPie, 'label' => 'Saldo cuti']] as $chart)
                @if ($chart['image'])
                    <div class="chart"><img src="{{ $chart['image'] }}" alt="{{ $chart['label'] }}"><br>{{ $chart['label'] }}</div>
                @endif
            @endforeach
        </div>
    @endif

    @if ($hadirBar || $telatBar || $cutiBar)
        <div class="charts">
            @foreach ([['image' => $hadirBar, 'label' => 'Grafik kehadiran'], ['image' => $telatBar, 'label' => 'Grafik keterlambatan'], ['image' => $cutiBar, 'label' => 'Grafik cuti']] as $chart)
                @if ($chart['image'])
                    <div class="chart"><img src="{{ $chart['image'] }}" alt="{{ $chart['label'] }}"><br>{{ $chart['label'] }}</div>
                @endif
            @endforeach
        </div>
    @endif

    <h2>Rincian harian</h2>
    <table class="attendance">
        <thead>
            <tr>
                <th>No.</th>
                <th>Tanggal</th>
                <th>Jadwal masuk</th>
                <th>Jadwal pulang</th>
                <th>Clock-in</th>
                <th>Clock-out</th>
                <th>Lokasi</th>
                <th>Kategori</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($absensiLengkap as $index => $attendanceRow)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        {{ $attendanceRow['hari'] }}, {{ \Carbon\Carbon::parse($attendanceRow['tanggal'])->translatedFormat('d F Y') }}
                    </td>
                    <td>{{ $attendanceRow['shift_in'] }}</td>
                    <td>{{ $attendanceRow['shift_out'] }}</td>
                    <td>{{ $attendanceRow['clock_in'] }}</td>
                    <td>{{ $attendanceRow['clock_out'] }}</td>
                    <td>{{ $attendanceRow['lokasi'] }}</td>
                    <td>{{ $attendanceRow['timeoff'] }} {{ $attendanceRow['req_type'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
