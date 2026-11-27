<table>
    {{-- Header --}}
    <thead>
        <tr>
            <th rowspan="2">No</th>
            <th rowspan="2">NIK</th>
            <th rowspan="2">Nama</th>
            <th colspan="{{ count($days) }}">Bulan : {{ ucwords($bulan) }} {{ $tahun }}</th>
            <th colspan="7">ABSEN</th>
            <th rowspan="2">Total Hadir Kerja</th>
            <th rowspan="2">UM/day</th>
            <th rowspan="2">UT/day</th>
            <th rowspan="2">Uang Makan</th>
            <th rowspan="2">Uang Transport</th>
            <th rowspan="2">Total UMUT</th>
            <th rowspan="2">Denda Telat</th>
            <th rowspan="2">Potongan Lainnya</th>
            <th rowspan="2">UMUT Didapat</th>
        </tr>
        <tr>
            @foreach ($days as $d)
                <th>{{ $d }}</th>
            @endforeach
            <th>X</th>
            <th>T</th>
            <th>Z</th>
            <th>S</th>
            <th>C</th>
            <th>PC</th>
            <th>UC</th>
        </tr>
    </thead>

    {{-- Body --}}
    <tbody>
        @foreach ($rekap as $no => $r)
            <tr>
                <td>{{ $no + 1 }}</td>
                <td class="px-2 py-2 text-start border-x">{{ $r['nik'] }}</td>
                <td class="px-2 py-2 text-start border-x">{{ $r['nama'] }}</td>

                @foreach ($days as $d)
                    <td>{{ $r['data'][$d] ?? null }}</td>
                @endforeach

                <td>{{ $r['totalX'] }}</td>
                <td>{{ $r['totalT'] }}</td>
                <td>{{ $r['totalZ'] }}</td>
                <td>{{ $r['totalS'] }}</td>
                <td>{{ $r['totalC'] }}</td>
                <td>{{ $r['totalPC'] }}</td>
                <td>{{ $r['totalUC'] }}</td>
                <td>{{ $r['totalAll'] }}</td>
                <td>{{ number_format($r['meal'], 0, '.', ',') }}</td>
                <td>{{ number_format($r['transport'], 0, '.', ',') }}</td>
                <td>
                    {{ number_format($r['uang_makan'], 0, '.', ',') }}</td>
                <td>
                    {{ number_format($r['uang_transport'], 0, '.', ',') }}</td>
                <td>
                    {{ number_format($r['total_umut'], 0, '.', ',') }}
                </td>
                <td>
                    {{ number_format($r['denda_telat'], 0, '.', ',') }}</td>
                <td></td>
                <td>
                    {{ number_format($r['umut_didapat'], 0, '.', ',') }}
                </td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="{{ count($days) + 13 }}">TOTAL</td>
            <td>
                {{ number_format($totalAkhir['uang_makan'], 0, '.', ',') }} <!-- Uang Makan -->
            </td>
            <td>
                {{ number_format($totalAkhir['uang_transport'], 0, '.', ',') }} <!-- Uang Transport -->
            </td>
            <td>
                {{ number_format($totalAkhir['total_umut'], 0, '.', ',') }} <!-- Total UMUT -->
            </td>
            <td>
                {{ number_format($totalAkhir['denda_telat'], 0, '.', ',') }} <!-- Denda Telat -->
            </td>
            <td></td>
            <td>
                {{ number_format($totalAkhir['umut_didapat'], 0, '.', ',') }} <!-- UMUT Didapat -->
            </td>
        </tr>
    </tfoot>
</table>
