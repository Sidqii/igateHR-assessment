<h2 style="font-family: Arial, sans-serif; color: #25334a;">REKAP ABSEN</h2>

<p style="margin: 0; font-family: Arial, sans-serif;">
    Karyawan: {{ $idKaryawan->employment_employee_id }} · {{ $idKaryawan->personal_first_name }} {{ $idKaryawan->personal_last_name }}
</p>

<p style="margin: 4px 0; font-family: Arial, sans-serif;">
    Periode: {{ ucfirst($periode) }} · {{ $periode === 'range_tgl' ? \Carbon\Carbon::parse($tglAwal)->format('d/m/Y') . ' – ' . \Carbon\Carbon::parse($tglAkhir)->format('d/m/Y') : ucfirst($range) }}
</p>

<p style="margin: 0 0 12px; font-family: Arial, sans-serif;">Cabang: {{ $idKaryawan->employment_branch }}</p>

<table>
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
