@extends('layout')
@section('konten')
    <script>
        window.charts = {
            hadirPie: {},
            telatPie: {},
            cutiPie: {},
            hadirBar: {},
            telatBar: {},
            cutiBar: {}
        };
    </script>

    @foreach ($employees as $index => $emp)
        @php
            $data = $hasil[$emp->user_id];
        @endphp
        <div class="min-h-fit rounded-lg bg-white mb-4 p-2">
            <div
                class="flex flex-col md:flex-row items-start md:items-center justify-between rounded-lg bg-gray-50 px-4 py-3 border border-gray-200 mb-4">
                <div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">REKAP ABSEN</h3>
                    <p class="text-sm text-gray-600">
                        Karyawan : {{ $emp->employment_employee_id }} - {{ $emp->personal_first_name }}
                        {{ $emp->personal_last_name }}
                    </p>
                    <p class="text-sm text-gray-600">Periode:
                        {{ \Carbon\Carbon::parse($tglAwal)->translatedFormat('d F Y') }} -
                        {{ \Carbon\Carbon::parse($tglAkhir)->translatedFormat('d F Y') }}</p>
                    <p class="text-sm text-gray-600">Branch : {{ $emp->employment_branch }}</p>
                </div>
            </div>

            <div class="mt-5">
                <form id="pdfForm_{{ $emp->user_id }}" action="{{ route('export.absen-pdf') }}" method="POST" target="_blank">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ $emp->user_id }}">
                    <input type="hidden" name="id_karyawan" value="{{ $emp->employment_employee_id }}">
                    <input type="hidden" name="first_name" value="{{ $emp->personal_first_name }}">
                    <input type="hidden" name="last_name" value="{{ $emp->personal_last_name }}">
                    <input type="hidden" name="periode" value="{{ $periode }}">
                    <input type="hidden" name="tgl_awal" value="{{ $tglAwal }}">
                    <input type="hidden" name="tgl_akhir" value="{{ $tglAkhir }}">

                    <input type="hidden" name="ev_divisi" value="evaluasi_divisi">

                    <input type="hidden" name="branch" value="{{ $emp->employment_branch }}">

                    <input type="hidden" name="nilai_hari_kerja" value="{{ $data['nilai']['hariKerja'] }}">
                    <input type="hidden" name="nilai_kehadiran" value="{{ $data['nilai']['kehadiran'] }}">
                    <input type="hidden" name="nilai_ontime" value="{{ $data['nilai']['ontime'] }}">
                    <input type="hidden" name="nilai_telat15" value="{{ $data['nilai']['telat15'] }}">
                    <input type="hidden" name="nilai_telat_lebih15" value="{{ $data['nilai']['telatLebih15'] }}">

                    <input type="hidden" name="chart_hadir_pie[{{ $emp->user_id }}]"
                        id="chart_hadir_pie_{{ $emp->user_id }}">
                    <input type="hidden" name="chart_telat_pie[{{ $emp->user_id }}]"
                        id="chart_telat_pie_{{ $emp->user_id }}">
                    <input type="hidden" name="chart_cuti_pie[{{ $emp->user_id }}]"
                        id="chart_cuti_pie_{{ $emp->user_id }}">
                    <input type="hidden" name="chart_hadir_bar[{{ $emp->user_id }}]"
                        id="chart_hadir_bar_{{ $emp->user_id }}">
                    <input type="hidden" name="chart_telat_bar[{{ $emp->user_id }}]"
                        id="chart_telat_bar_{{ $emp->user_id }}">
                    <input type="hidden" name="chart_cuti_bar[{{ $emp->user_id }}]"
                        id="chart_cuti_bar_{{ $emp->user_id }}">

                    <button id="exportBtn_{{ $emp->user_id }}" data-uid = "{{ $emp->user_id }}"
                        class="inline-flex items-center text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                        type="submit">
                        <svg class="w-5 h-5 text-sm text-white dark:text-gray-200" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 30 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 17v-5h1.5a1.5 1.5 0 1 1 0 3H5m12 2v-5h2m-2 3h2M5 10V7.914a1 1 0 0 1 .293-.707l3.914-3.914A1 1 0 0 1 9.914 3H18a1 1 0 0 1 1 1v6M5 19v1a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-1M10 3v4a1 1 0 0 1-1 1H5m6 4v5h1.375A1.627 1.627 0 0 0 14 15.375v-1.75A1.627 1.627 0 0 0 12.375 12H11Z" />
                        </svg>
                        Export PDF
                    </button>

                    <button formaction="{{ route('export.absen-excel') }}"
                        class="inline-flex items-center text-white bg-green-600 hover:bg-green-700 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-4 py-2 text-center dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800"
                        type="submit">

                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="w-5 h-5 text-sm text-white dark:text-gray-200">
                            <path
                                d="M6 22a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h8a2.4 2.4 0 0 1 1.704.706l3.588 3.588A2.4 2.4 0 0 1 20 8v12a2 2 0 0 1-2 2z" />
                            <path d="M14 2v5a1 1 0 0 0 1 1h5" />
                            <path d="m16 13-3.5 3.5-2-2L8 17" />
                        </svg>
                        Export Excel
                    </button>
                </form>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 mt-4 mb-2">
                <div class="bg-white border-2 border-blue-300 rounded-lg dark:border-gray-600 h-80 lg:h-64 lg:w-full p-2">
                    <h4 class="font-bold text-lg text-center">Total Kehadiran</h4>
                    <div class="grid grid-cols-1 lg:grid-cols-2 h-50 mt-1">
                        <div class="lg:border-2 lg:rounded-bl-md lg:rounded-tl-md lg:border-gray-400">
                            <div class="lg:ml-2 mt-2">
                                <p class="text-sm font-medium">Total Hari Kerja : {{ $data['nilai']['hariKerja'] }}</p>
                                <p class="text-sm font-medium">Total Kehadiran : {{ $data['nilai']['kehadiran'] }}</p>
                            </div>
                        </div>
                        <div id="hadirPieChart_{{ $emp->user_id }}"
                            class="flex justify-center items-center lg:border-2 lg:rounded-br-md lg:rounded-tr-md lg:border-gray-400">
                        </div>
                    </div>
                </div>
                <div class="bg-white border-2 rounded-lg border-blue-300 dark:border-gray-600 h-80 lg:h-64 p-2">
                    <h4 class="font-bold text-lg text-center">Keterlambatan</h4>
                    <div class="grid grid-cols-1 lg:grid-cols-2 h-50 mt-1">
                        <div class="lg:border-2 lg:rounded-bl-md lg:rounded-tl-md lg:border-gray-400">
                            <div class="lg:ml-2 mt-2">
                                <p class="text-sm font-medium">Total Ontime : {{ $data['nilai']['ontime'] }}</p>
                                <p class="text-sm font-medium">Total Telat &lt; 15 Menit : {{ $data['nilai']['telat15'] }}
                                </p>
                                <p class="text-sm font-medium">Total Telat &gt; 15 Menit :
                                    {{ $data['nilai']['telatLebih15'] }}
                                </p>
                            </div>
                        </div>
                        <div id="telatPieChart_{{ $emp->user_id }}"
                            class="flex justify-center items-center lg:border-2 lg:rounded-br-md lg:rounded-tr-md lg:border-gray-400">
                        </div>
                    </div>
                </div>
                <div class="bg-white border-2 rounded-lg border-blue-300 dark:border-gray-600 h-80 lg:h-64 p-2">
                    <h4 class="font-bold text-lg text-center">Cuti</h4>
                    <div class="grid grid-cols-1 lg:grid-cols-2 h-50 mt-1">
                        <div class="lg:border-2 lg:rounded-bl-md lg:rounded-tl-md lg:border-gray-400">
                            <div class="lg:ml-2 mt-2">
                                <p class="text-sm font-medium">Jumlah Cuti : {{ $data['saldoAwalCuti'] ?? 0 }}</p>
                                <p class="text-sm font-medium">Terpakai : {{ $data['cutiTerpakai'] ?? 0 }}</p>
                                <p class="text-sm font-medium">Sisa : {{ $data['cutiSisa'] ?? 0 }}</p>
                            </div>
                        </div>
                        <div id="cutiChart_{{ $emp->user_id }}"
                            class="flex justify-center items-center lg:border-2 lg:rounded-br-md lg:rounded-tr-md lg:border-gray-400">
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white border-2 rounded-lg border-blue-300 dark:border-gray-600 h-96 mb-4 p-2">
                <h4 class="font-bold text-lg">Kehadiran</h4>
                <div id="hadirChart_{{ $emp->user_id }}"></div>
            </div>

            <div class="bg-white border-2 rounded-lg border-blue-300 dark:border-gray-600 h-96 mb-4 p-2">
                <h4 class="font-bold text-lg">Keterlambatan</h4>
                <div id="telatChart_{{ $emp->user_id }}"></div>
            </div>

            <div class="bg-white border-2 rounded-lg border-blue-300 dark:border-gray-600 h-96 mb-4 p-2">
                <h4 class="font-bold text-lg">Cuti</h4>
                <div id="cutiColumnChart_{{ $emp->user_id }}"></div>
            </div>

            <div class="relative overflow-x-auto my-4">
                <table id="absensi-table-{{ $index }}"
                    class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th>
                                <span class="flex items-center">
                                    No
                                </span>
                            </th>
                            <th>
                                <span class="flex items-center">Tanggal</span>
                            </th>
                            <th>
                                <span class="flex items-center">Schedule In</span>
                            </th>
                            <th>
                                <span class="flex items-center">Schedule Out</span>
                            </th>
                            <th>
                                <span class="flex items-center">Clock In</span>
                            </th>
                            <th>
                                <span class="flex items-center">Clock Out</span>
                            </th>
                            <th>
                                <span class="flex items-center">Location</span>
                            </th>
                            <th>
                                <span class="flex items-center">Kategori</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data['absensi'] as $no => $att)
                            <tr
                                class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700 border-gray-200">
                                <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    {{ $no + 1 }}</td>
                                <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    @if ($att['shift_in'] == '00:00:00')
                                        <div class="text-red-600">
                                            {{ $att['hari'] }},
                                            {{ \Carbon\Carbon::parse($att['tanggal'])->translatedFormat('d F Y') }}
                                        </div>
                                    @else
                                        {{ $att['hari'] }},
                                        {{ \Carbon\Carbon::parse($att['tanggal'])->translatedFormat('d F Y') }}
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    {{ $att['shift_in'] }}
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    {{ $att['shift_out'] }}
                                </td>
                                <td
                                    class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white hover:text-blue-700 hover:underline">
                                    @if (
                                        $att['clock_in'] &&
                                            $att['clock_in'] > $att['shift_in'] &&
                                            \Carbon\Carbon::parse($att['clock_in']) > \Carbon\Carbon::parse($att['shift_in'])->addSeconds(59) &&
                                            \Carbon\Carbon::parse($att['clock_in']) <= \Carbon\Carbon::parse($att['shift_in'])->addSeconds(959))
                                        <div class="text-orange-300">
                                            @if ($att['photo_in'] == null)
                                                {{ $att['clock_in'] }}
                                            @else
                                                <a href="{{ Str::before($att['photo_in'], '?') }}" target="_blank">
                                                    {{ $att['clock_in'] }}
                                                </a>
                                            @endif
                                        </div>
                                    @elseif (
                                        $att['clock_in'] &&
                                            $att['clock_in'] > $att['shift_in'] &&
                                            \Carbon\Carbon::parse($att['clock_in']) > \Carbon\Carbon::parse($att['shift_in'])->addSeconds(959))
                                        <div class="text-red-600">
                                            @if ($att['photo_in'] == null)
                                                {{ $att['clock_in'] }}
                                            @else
                                                <a href="{{ Str::before($att['photo_in'], '?') }}" target="_blank">
                                                    {{ $att['clock_in'] }}
                                                </a>
                                            @endif
                                        </div>
                                    @else
                                        @if ($att['photo_in'] == null)
                                            {{ $att['clock_in'] }}
                                        @else
                                            <a href="{{ Str::before($att['photo_in'], '?') }}" target="_blank">
                                                {{ $att['clock_in'] }}
                                            </a>
                                        @endif
                                    @endif
                                </td>
                                <td
                                    class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white hover:text-blue-700 hover:underline">
                                    @if ($att['photo_out'] == null)
                                        {{ $att['clock_out'] }}
                                    @else
                                        <a href="{{ Str::before($att['photo_out'], '?') }}" target="_blank">
                                            {{ $att['clock_out'] }}
                                        </a>
                                    @endif
                                </td>

                                <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    {{ $att['lokasi'] }}</td>
                                <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    {{ $att['timeoff'] }} {{ $att['req_type'] }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Simple-DataTables Flowbite -->
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@9.0.3"></script>

        <!-- ApexChart JS -->
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

        <script>
            if (document.getElementById("absensi-table-{{ $index }}") && typeof simpleDatatables.DataTable !==
                'undefined') {
                const dataTable = new simpleDatatables.DataTable("#absensi-table-{{ $index }}", {
                    searchable: true,
                    sensitivity: "base",
                    perPageSelect: false,
                    sortable: true
                });
            }
        </script>


        <!-- Kehadiran Pie Chart -->
        <script>
            var hariKerja = {{ $data['nilai']['hariKerja'] }};
            var kehadiran = {{ $data['nilai']['kehadiran'] }};
            var tidakHadir = hariKerja - kehadiran;

            var options = {
                series: [
                    tidakHadir,
                    kehadiran
                ],
                chart: {
                    type: 'pie',
                    width: '100%',
                    height: '100%',
                },
                labels: ['Tidak Hadir', 'Kehadiran'],
                dataLabels: {
                    enabled: true,
                    formatter: function(val) {
                        return val.toFixed(1) + "%";
                    },
                    style: {
                        fontSize: '14px',
                        fontWeight: 'bold',
                        colors: ['#000']
                    },
                    dropShadow: {
                        enabled: true,
                        top: 1,
                        left: 1,
                        blur: 1,
                        opacity: 0.6
                    }
                },
                plotOptions: {
                    pie: {
                        dataLabels: {
                            offset: -10
                        }
                    }
                },
                fill: {
                    opacity: 1,
                    colors: ['#e74c3c', '#3498db']
                },
                legend: {
                    position: 'bottom',
                    fontSize: '14px',
                    labels: {
                        colors: '#333'
                    }
                },
                responsive: [{
                        breakpoint: 1024,
                        options: {
                            chart: {
                                width: 280
                            },
                            legend: {
                                position: 'bottom'
                            }
                        }
                    },
                    {
                        breakpoint: 768,
                        options: {
                            chart: {
                                width: 220
                            },
                            legend: {
                                position: 'bottom'
                            },
                            dataLabels: {
                                style: {
                                    fontSize: '12px'
                                }
                            }
                        }
                    },
                    {
                        breakpoint: 480,
                        options: {
                            chart: {
                                width: 200
                            },
                            legend: {
                                position: 'bottom'
                            },
                            dataLabels: {
                                style: {
                                    fontSize: '11px'
                                }
                            }
                        }
                    }
                ]
            };

            // var chartHadirPie = new ApexCharts(document.querySelector("#hadirPieChart_{{ $emp->user_id }}"), options);
            // window.chartHadirPie.render();

            window.charts.hadirPie[{{ $emp->user_id }}] =
                new ApexCharts(
                    document.querySelector("#hadirPieChart_{{ $emp->user_id }}"),
                    options
                );

            window.charts.hadirPie[{{ $emp->user_id }}].render();
        </script>

        <!-- Keterlambatan Pie Chart -->
        <script>
            var options = {
                series: [
                    {{ $data['nilai']['ontime'] }},
                    {{ $data['nilai']['telat15'] }},
                    {{ $data['nilai']['telatLebih15'] }}
                ],
                chart: {
                    type: 'pie',
                    width: '100%',
                    height: '100%',
                },
                labels: ['Ontime', '<=15', '>15'],
                dataLabels: {
                    enabled: true,
                    formatter: function(val) {
                        return val.toFixed(1) + "%";
                    },
                    style: {
                        fontSize: '14px',
                        fontWeight: 'bold',
                        colors: ['#000']
                    },
                    dropShadow: {
                        enabled: true,
                        top: 1,
                        left: 1,
                        blur: 1,
                        opacity: 0.6
                    }
                },
                plotOptions: {
                    pie: {
                        dataLabels: {
                            offset: -10
                        }
                    }
                },
                fill: {
                    opacity: 1,
                    colors: ['#3498db', '#e67e22', '#e74c3c']
                },
                legend: {
                    position: 'bottom',
                    fontSize: '14px',
                    labels: {
                        colors: '#333'
                    }
                },
                responsive: [{
                        breakpoint: 1024,
                        options: {
                            chart: {
                                width: 280
                            },
                            legend: {
                                position: 'bottom'
                            }
                        }
                    },
                    {
                        breakpoint: 768,
                        options: {
                            chart: {
                                width: 220
                            },
                            legend: {
                                position: 'bottom'
                            },
                            dataLabels: {
                                style: {
                                    fontSize: '12px'
                                }
                            }
                        }
                    },
                    {
                        breakpoint: 480,
                        options: {
                            chart: {
                                width: 200
                            },
                            legend: {
                                position: 'bottom'
                            },
                            dataLabels: {
                                style: {
                                    fontSize: '11px'
                                }
                            }
                        }
                    }
                ]
            };

            // var chartTelatPie = new ApexCharts(document.querySelector("#telatPieChart_{{ $emp->user_id }}"), options);
            // window.chartTelatPie.render();

            window.charts.telatPie[{{ $emp->user_id }}] =
                new ApexCharts(
                    document.querySelector("#telatPieChart_{{ $emp->user_id }}"),
                    options
                );

            window.charts.telatPie[{{ $emp->user_id }}].render();
        </script>

        <!-- Cuti Pie Chart -->
        <script>
            var options = {
                series: [
                    {{ $data['cutiSisa'] ?? 0 }},
                    {{ $data['cutiTerpakai'] ?? 0 }}
                ],
                chart: {
                    type: 'pie',
                    width: '100%',
                    height: '100%',
                },
                labels: ['Sisa', 'Terpakai'],
                dataLabels: {
                    enabled: true,
                    formatter: function(val) {
                        return val.toFixed(1) + "%";
                    },
                    style: {
                        fontSize: '14px',
                        fontWeight: 'bold',
                        colors: ['#000']
                    },
                    dropShadow: {
                        enabled: true,
                        top: 1,
                        left: 1,
                        blur: 1,
                        opacity: 0.6
                    }
                },
                plotOptions: {
                    pie: {
                        dataLabels: {
                            offset: -10
                        }
                    }
                },
                fill: {
                    opacity: 1,
                    colors: ['#2ecc71', '#3498db']
                },
                legend: {
                    position: 'bottom',
                    fontSize: '14px',
                    labels: {
                        colors: '#333'
                    }
                },
                responsive: [{
                        breakpoint: 1024,
                        options: {
                            chart: {
                                width: 280
                            },
                            legend: {
                                position: 'bottom'
                            }
                        }
                    },
                    {
                        breakpoint: 768,
                        options: {
                            chart: {
                                width: 220
                            },
                            legend: {
                                position: 'bottom'
                            },
                            dataLabels: {
                                style: {
                                    fontSize: '12px'
                                }
                            }
                        }
                    },
                    {
                        breakpoint: 480,
                        options: {
                            chart: {
                                width: 200
                            },
                            legend: {
                                position: 'bottom'
                            },
                            dataLabels: {
                                style: {
                                    fontSize: '11px'
                                }
                            }
                        }
                    }
                ]
            };

            // var chartCutiPie = new ApexCharts(document.querySelector("#cutiChart_{{ $emp->user_id }}"), options);
            // window.chartCutiPie.render();

            window.charts.cutiPie[{{ $emp->user_id }}] =
                new ApexCharts(
                    document.querySelector("#cutiChart_{{ $emp->user_id }}"),
                    options
                );

            window.charts.cutiPie[{{ $emp->user_id }}].render();
        </script>

        <!-- Kehadiran Column Chart -->
        <script>
            const kehadiran_{{ $emp->user_id }} = @json($data['chartColumnKehadiran']);

            var options = {
                series: [{
                        name: 'Hari Kerja',
                        data: kehadiran_{{ $emp->user_id }}.hari_kerja
                    },
                    {
                        name: 'Kehadiran',
                        data: kehadiran_{{ $emp->user_id }}.kehadiran
                    },
                ],
                chart: {
                    type: 'bar',
                    height: 340
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '50%',
                        borderRadius: 3,
                        borderRadiusApplication: 'end'
                    },
                },
                dataLabels: {
                    enabled: true,
                    style: {
                        colors: ['#FFF']
                    }
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                },
                xaxis: {
                    categories: kehadiran_{{ $emp->user_id }}.bulan,
                },
                yaxis: {
                    title: {
                        text: 'Hari'
                    }
                },
                fill: {
                    opacity: 1,
                    colors: ['#2ecc71', '#3498db']
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return val + " hari"
                        }
                    }
                }
            };

            // var chartHadirBar = new ApexCharts(document.querySelector("#hadirChart_{{ $emp->user_id }}"), options);
            // window.chartHadirBar.render();

            window.charts.hadirBar[{{ $emp->user_id }}] =
                new ApexCharts(
                    document.querySelector("#hadirChart_{{ $emp->user_id }}"),
                    options
                );

            window.charts.hadirBar[{{ $emp->user_id }}].render();
        </script>

        <!-- Keterlambatan Column Chart -->
        <script>
            var options = {
                series: [{
                        name: 'Ontime',
                        data: kehadiran_{{ $emp->user_id }}.ontime
                    },
                    {
                        name: 'Telat <= 15',
                        data: kehadiran_{{ $emp->user_id }}.telatB15
                    },
                    {
                        name: 'Telat > 15',
                        data: kehadiran_{{ $emp->user_id }}.telatA15
                    },
                ],
                chart: {
                    type: 'bar',
                    height: 340
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '50%',
                        borderRadius: 3,
                        borderRadiusApplication: 'end'
                    },
                },
                dataLabels: {
                    enabled: true,
                    style: {
                        colors: ['#FFF']
                    }
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                },
                xaxis: {
                    categories: kehadiran_{{ $emp->user_id }}.bulan,
                },
                yaxis: {
                    title: {
                        text: 'Hari'
                    }
                },
                fill: {
                    opacity: 1,
                    colors: ['#3498db', '#e67e22', '#e74c3c']
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return val + " hari"
                        }
                    }
                }
            };

            // var chartTelatBar = new ApexCharts(document.querySelector("#telatChart_{{ $emp->user_id }}"), options);
            // window.chartTelatBar.render();

            window.charts.telatBar[{{ $emp->user_id }}] =
                new ApexCharts(
                    document.querySelector("#telatChart_{{ $emp->user_id }}"),
                    options
                );

            window.charts.telatBar[{{ $emp->user_id }}].render();
        </script>

        <!-- Cuti Column Chart -->
        <script>
            const cuti_{{ $emp->user_id }} = @json($data['chartColumnTimeoff']);

            var options = {
                series: [{
                        name: 'Cuti',
                        data: cuti_{{ $emp->user_id }}.cuti
                    },
                    {
                        name: 'Sakit',
                        data: cuti_{{ $emp->user_id }}.sakit
                    },
                    {
                        name: 'Unpaid Leave',
                        data: cuti_{{ $emp->user_id }}.unpaid
                    },
                ],
                chart: {
                    type: 'bar',
                    height: 340
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '50%',
                        borderRadius: 3,
                        borderRadiusApplication: 'end'
                    },
                },
                dataLabels: {
                    enabled: true,
                    style: {
                        colors: ['#FFF']
                    },
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                },
                xaxis: {
                    categories: cuti_{{ $emp->user_id }}.bulan
                },
                yaxis: {
                    title: {
                        text: 'Hari'
                    }
                },
                fill: {
                    opacity: 1,
                    colors: ['#2ecc71', '#3498db', '#e74c3c']
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return val + " hari"
                        }
                    }
                }
            };

            // var chartCutiBar = new ApexCharts(document.querySelector("#cutiColumnChart_{{ $emp->user_id }}"), options);
            // window.chartCutiBar.render();

            window.charts.cutiBar[{{ $emp->user_id }}] =
                new ApexCharts(
                    document.querySelector("#cutiColumnChart_{{ $emp->user_id }}"),
                    options
                );

            window.charts.cutiBar[{{ $emp->user_id }}].render();
        </script>


        <!-- Render Chart ke PDF-->
        <script>
            document.addEventListener('DOMContentLoaded', function() {

                document.querySelectorAll('[id^="exportBtn_"]').forEach(btn => {
                    btn.addEventListener('click', function(e) {
                        e.preventDefault();

                        const uid = this.dataset.uid;

                        Promise.all([
                            window.charts.hadirPie[uid].dataURI({
                                scale: 3
                            }),
                            window.charts.telatPie[uid].dataURI({
                                scale: 3
                            }),
                            window.charts.cutiPie[uid].dataURI({
                                scale: 3
                            }),
                            window.charts.hadirBar[uid].dataURI({
                                scale: 3
                            }),
                            window.charts.telatBar[uid].dataURI({
                                scale: 3
                            }),
                            window.charts.cutiBar[uid].dataURI({
                                scale: 3
                            }),
                        ]).then(results => {

                            document.getElementById(`chart_hadir_pie_${uid}`).value = results[0]
                                .imgURI;
                            document.getElementById(`chart_telat_pie_${uid}`).value = results[1]
                                .imgURI;
                            document.getElementById(`chart_cuti_pie_${uid}`).value = results[2]
                                .imgURI;
                            document.getElementById(`chart_hadir_bar_${uid}`).value = results[3]
                                .imgURI;
                            document.getElementById(`chart_telat_bar_${uid}`).value = results[4]
                                .imgURI;
                            document.getElementById(`chart_cuti_bar_${uid}`).value = results[5]
                                .imgURI;

                            document.getElementById(`pdfForm_${uid}`).submit();
                        });
                    });
                });

            });
        </script>
    @endforeach
@endsection
