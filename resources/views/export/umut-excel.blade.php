<table>
    <thead>
        <tr>
            <th rowspan="2">No.</th>
            <th rowspan="2">NIK</th>
            <th rowspan="2">Nama</th>
            <th colspan="{{ count($days) }}">Bulan: {{ ucwords($bulan) }} {{ $tahun }}</th>
            <th colspan="7">Kehadiran</th>
            <th rowspan="2">Total hadir kerja</th>
            <th rowspan="2">UM/hari</th>
            <th rowspan="2">UT/hari</th>
            <th rowspan="2">Uang makan</th>
            <th rowspan="2">Uang transport</th>
            <th rowspan="2">Total UMUT</th>
            <th rowspan="2">Denda telat</th>
            <th rowspan="2">Potongan lainnya</th>
            <th rowspan="2">UMUT diterima</th>
        </tr>
        <tr>
            @foreach ($days as $day)
            <th>{{ $day }}</th>@endforeach
            <th>X</th>
            <th>T</th>
            <th>Z</th>
            <th>S</th>
            <th>C</th>
            <th>PC</th>
            <th>UC</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($rekap as $index => $row)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $row['nik'] }}</td>
                <td>{{ $row['nama'] }}</td>
                @foreach ($days as $day)
                    <td>{{ $row['data'][$day] ?? '' }}</td>
                @endforeach
                <td>{{ $row['totalX'] }}</td>
                <td>{{ $row['totalT'] }}</td>
                <td>{{ $row['totalZ'] }}</td>
                <td>{{ $row['totalS'] }}</td>
                <td>{{ $row['totalC'] }}</td>
                <td>{{ $row['totalPC'] }}</td>
                <td>{{ $row['totalUC'] }}</td>
                <td>{{ $row['totalAll'] }}</td>
                <td>{{ number_format($row['meal'], 0, '.', ',') }}</td>
                <td>{{ number_format($row['transport'], 0, '.', ',') }}</td>
                <td>{{ number_format($row['uang_makan'], 0, '.', ',') }}</td>
                <td>{{ number_format($row['uang_transport'], 0, '.', ',') }}</td>
                <td>{{ number_format($row['total_umut'], 0, '.', ',') }}</td>
                <td>{{ number_format($row['denda_telat'], 0, '.', ',') }}</td>
                <td></td>
                <td>{{ number_format($row['umut_didapat'], 0, '.', ',') }}</td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="{{ count($days) + 13 }}">TOTAL</td>
            <td>{{ number_format($totalAkhir['uang_makan'], 0, '.', ',') }}</td>
            <td>{{ number_format($totalAkhir['uang_transport'], 0, '.', ',') }}</td>
            <td>{{ number_format($totalAkhir['total_umut'], 0, '.', ',') }}</td>
            <td>{{ number_format($totalAkhir['denda_telat'], 0, '.', ',') }}</td>
            <td></td>
            <td>{{ number_format($totalAkhir['umut_didapat'], 0, '.', ',') }}</td>
        </tr>
    </tfoot>
</table>