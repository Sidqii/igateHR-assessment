@extends('layouts.app')

@section('title', $pageTitle)

@section('content')
    <x-page-heading
        eyebrow="Aktivitas"
        :title="$pageTitle"
        :description="$pageDescription"
    />
    
    <section class="dashboard-columns dashboard-columns--single">
        @if ($showBalance)
            @if ($balance !== null)
                @php
                    $balanceDate = \Illuminate\Support\Carbon::parse($balance->tanggal)
                        ->translatedFormat('d M Y');
                @endphp

                <section class="metric-ribbon" aria-label="Ringkasan saldo cuti">
                    <div class="metric metric--accent">
                        <span class="metric-label">Saldo tersedia</span>
                        <strong class="metric-value">
                            {{ rtrim(rtrim(number_format((float) $balance->ending_balance, 2, ',', '.'), '0'), ',') }}
                            <small>hari</small>
                        </strong>
                        <span class="metric-note">Data per {{ $balanceDate }}</span>
                    </div>

                    <div class="metric">
                        <span class="metric-label">Cuti terpakai</span>
                        <strong class="metric-value">
                            {{ rtrim(rtrim(number_format((float) $balance->timeoff_taken, 2, ',', '.'), '0'), ',') }}
                            <small>hari</small>
                        </strong>
                        <span class="metric-note">Pada catatan saldo terakhir</span>
                    </div>

                    <div class="metric">
                        <span class="metric-label">Cuti hangus</span>
                        <strong class="metric-value">
                            {{ rtrim(rtrim(number_format((float) $balance->expired, 2, ',', '.'), '0'), ',') }}
                            <small>hari</small>
                        </strong>
                        <span class="metric-note">Pada catatan saldo terakhir</span>
                    </div>

                    <div class="metric">
                        <span class="metric-label">Cuti hangus</span>
                        <strong class="metric-value">
                            {{ rtrim(rtrim(number_format((float) $balance->expired, 2, ',', '.'), '0'), ',') }}
                            <small>hari</small>
                        </strong>
                        <span class="metric-note">Pada catatan saldo terakhir</span>
                    </div>
                </section>
            @else
                <section class="panel" aria-labelledby="leave-balance-heading">
                    <div class="panel-header">
                        <div>
                            <h2 id="leave-balance-heading">Saldo cuti terakhir</h2>
                        </div>
                    </div>
                    <div class="empty-state">
                        <strong>Saldo cuti belum tersedia</strong>
                        <span>Belum ada catatan saldo cuti untuk akun Anda.</span>
                    </div>
                </section>
            @endif
        @endif
    </section>

    <section class="dashboard-columns dashboard-columns--single">
        <div class="panel" aria-labelledby="timeoff-history-heading">
            <div class="panel-header">
                <div>
                    <h2 id="timeoff-history-heading">Riwayat {{ $pageTitle }}</h2>
                    <p>Pengajuan ditampilkan dari tanggal terbaru.</p>
                </div>
            </div>

            @if ($records->isEmpty())
                <div class="empty-state">
                    <strong>Belum ada riwayat {{ strtolower($pageTitle) }}</strong>
                    <span>Riwayat pengajuan akan muncul di sini setelah tercatat.</span>
                </div>
            @else
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th scope="col">Periode</th>
                                <th scope="col">Durasi</th>
                                <th scope="col">Jenis</th>
                                <th scope="col">Tipe pengajuan</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($records as $record)
                                @php
                                    $normalizedStatus = strtolower(trim((string) $record['status']));
                                    $statusLabel = match ($normalizedStatus) {
                                        'approved' => 'Disetujui',
                                        'pending' => 'Menunggu',
                                        'rejected' => 'Ditolak',
                                        'canceled', 'cancelled' => 'Dibatalkan',
                                        default => $record['status'] ?: 'Tidak diketahui',
                                    };
                                    $statusClass = match ($normalizedStatus) {
                                        'approved' => 'status-tag--green',
                                        'pending' => 'status-tag--warning',
                                        'rejected', 'canceled', 'cancelled' => 'status-tag--red',
                                        default => '',
                                    };
                                    $requestType = match (strtolower((string) $record['request_type'])) {
                                        'full day' => 'Sehari penuh',
                                        'half day before break' => 'Setengah hari (sebelum istirahat)',
                                        'half day after break' => 'Setengah hari (setelah istirahat)',
                                        default => $record['request_type'] ?: '—',
                                    };
                                @endphp
                                <tr>
                                    <td>
                                        @php
                                            $startDate = \Illuminate\Support\Carbon::parse($record['start_date'])
                                                ->translatedFormat('d M Y');
                                            $endDate = \Illuminate\Support\Carbon::parse($record['end_date'])
                                                ->translatedFormat('d M Y');
                                        @endphp
                                        {{ $startDate === $endDate ? $startDate : "{$startDate} – {$endDate}" }}
                                    </td>
                                    <td>
                                        {{ rtrim(rtrim(number_format((float) $record['days'], 2, ',', '.'), '0'), ',') }}
                                        hari
                                    </td>
                                    <td>{{ $record['policy_name'] }}</td>
                                    <td>{{ $requestType }}</td>
                                    <td>
                                        <span class="status-tag {{ $statusClass }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>
@endsection
