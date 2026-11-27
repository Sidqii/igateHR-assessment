<h2 class="judul">REKAP ABSEN</h2>
<div class="info">
    <p style="margin: 0;">Karyawan : {{ $idKaryawan->employment_employee_id }} - {{ $idKaryawan->personal_first_name }}
        {{ $idKaryawan->personal_last_name }}</p>
    <p style="margin: 0;">Periode : {{ ucfirst($periode) }} |
        @if ($periode === 'monthly')
            {{ ucfirst($range) }}
        @elseif($periode === 'quarterly')
            {{ strtoupper($range) }}
        @elseif($periode === 'semester')
            {{ ucfirst(str_replace('semester', 'Semester ', $range)) }}
        @else
            {{ $range }}
        @endif
    </p>
    <p style="margin: 0;">Branch : {{ $idKaryawan->employment_branch }}</p>
    <br>
</div>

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
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $att['hari'] }}, {{ \Carbon\Carbon::parse($att['tanggal'])->translatedFormat('d F Y') }}</td>
                <td>{{ $att['shift_in'] }}</td>
                <td>{{ $att['shift_out'] }}</td>
                <td>{{ $att['clock_in'] }}</td>
                <td>{{ $att['clock_out'] }}</td>
                <td>{{ $att['lokasi'] }}</td>
                <td>{{ $att['timeoff'] }} {{ $att['req_type'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
