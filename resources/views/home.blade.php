@extends('layout')

@section('konten')
    <div class="bg-white rounded-lg mb-4 p-4">
        <h2 class="text-2xl font-bold">Halo {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</h2>
        <p class="text-gray-600">Hari ini {{ $hari }},
            {{ $today }}</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 mb-2">
        <div class="bg-white border-2 border-blue-300 rounded-lg dark:border-gray-600 h-85 lg:h-64 lg:w-full p-2">
            <h4 class="font-bold text-lg text-center">Total Kehadiran</h4>
            <div class="grid grid-cols-1 lg:grid-cols-2 h-50 mt-1">
                <div class="lg:border-2 lg:rounded-bl-md lg:rounded-tl-md lg:border-gray-400">
                    <div class="lg:ml-2 mt-2">
                        <p class="text-sm font-medium">Periode : {{ $awalTahun }} - {{ $bulanIni }}</p>
                        <p class="text-sm font-medium">Total Hari Kerja : {{ $totalHariKerja }}</p>
                        <p class="text-sm font-medium">Total Kehadiran : {{ $totalKehadiran }}</p>
                    </div>
                </div>
                <div id="hadirPieChart"
                    class="flex justify-center items-center lg:border-2 lg:rounded-br-md lg:rounded-tr-md lg:border-gray-400">
                </div>
            </div>
        </div>
        <div class="bg-white border-2 rounded-lg border-blue-300 dark:border-gray-600 h-85 lg:h-64 p-2">
            <h4 class="font-bold text-lg text-center">Keterlambatan</h4>
            <div class="grid grid-cols-1 lg:grid-cols-2 h-50 mt-1">
                <div class="lg:border-2 lg:rounded-bl-md lg:rounded-tl-md lg:border-gray-400">
                    <div class="lg:ml-2 mt-2">
                        <p class="text-sm font-medium">Periode : {{ $awalTahun }} - {{ $bulanIni }}</p>
                        <p class="text-sm font-medium">Total Ontime : {{ $telat['onTime'] }}</p>
                        <p class="text-sm font-medium">Total Telat &le; 15 Menit : {{ $telat['telat_≤15_menit'] }}</p>
                        <p class="text-sm font-medium">Total Telat &gt; 15 Menit : {{ $telat['telat_>15_menit'] }}</p>
                    </div>
                </div>
                <div id="telatPieChart"
                    class="flex justify-center items-center lg:border-2 lg:rounded-br-md lg:rounded-tr-md lg:border-gray-400">
                </div>
            </div>
        </div>
        <div class="bg-white border-2 rounded-lg border-blue-300 dark:border-gray-600 h-85 lg:h-64 p-2">
            <h4 class="font-bold text-lg text-center">Cuti</h4>
            <div class="grid grid-cols-1 lg:grid-cols-2 h-50 mt-1">
                <div class="lg:border-2 lg:rounded-bl-md lg:rounded-tl-md lg:border-gray-400">
                    <div class="lg:ml-2 mt-2">
                        <p class="text-sm font-medium">Periode : {{ $awalTahun }} - {{ $bulanIni }}</p>
                        <p class="text-sm font-medium">Jumlah Cuti : {{ $saldoAwalCuti }}</p>
                        <p class="text-sm font-medium">Terpakai : {{ $cutiTerpakai }}</p>
                        <p class="text-sm font-medium">Hangus : {{ $cutiHangus }}</p>
                        <p class="text-sm font-medium">Sisa : {{ $cutiSisa }}</p>
                    </div>
                </div>
                <div id="cutiPieChart"
                    class="flex justify-center items-center lg:border-2 lg:rounded-br-md lg:rounded-tr-md lg:border-gray-400">
                </div>
            </div>
        </div>
    </div>
    <div class="bg-white border-2 rounded-lg border-blue-300 dark:border-gray-600 h-96 mb-4 p-2">
        <h4 class="font-bold text-lg">Kehadiran</h4>
        <div id="hadirChart"></div>
    </div>

    <div class="bg-white border-2 rounded-lg border-blue-300 dark:border-gray-600 h-96 mb-4 p-2">
        <h4 class="font-bold text-lg">Keterlambatan</h4>
        <div id="telatChart"></div>
    </div>

    <div class="bg-white border-2 rounded-lg border-blue-300 dark:border-gray-600 h-96 mb-4 p-2">
        <h4 class="font-bold text-lg">Cuti</h4>
        <div id="cutiChart"></div>
    </div>
@endsection

@section('charts')
    <!-- Apex Chart -->

    <!-- Kehadiran Pie Chart -->
    <script>
        var options = {
            series: [
                {{ $totalKehadiran }},
                {{ $tidakHadir }}
            ],
            chart: {
                type: 'pie',
                width: '100%',
                height: '100%',
            },
            labels: ['Kehadiran', 'Tidak Hadir'],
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
                colors: ['#3498db', '#e74c3c']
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

        var chart = new ApexCharts(document.querySelector("#hadirPieChart"), options);
        chart.render();
    </script>

    <!-- Keterlambatan Pie Chart -->
    <script>
        var options = {
            series: [
                {{ $telat['onTime'] }},
                {{ $telat['telat_≤15_menit'] }},
                {{ $telat['telat_>15_menit'] }}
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

        var chart = new ApexCharts(document.querySelector("#telatPieChart"), options);
        chart.render();
    </script>

    <!-- Cuti Pie Chart -->
    <script>
        var options = {
            series: [
                {{ $cutiSisa }},
                {{ $cutiTerpakai }}
            ],
            chart: {
                type: 'pie',
                width: '100%',
                height: '100%',
            },
            labels: ['Sisa Cuti', 'Terpakai'],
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
                colors: ['#3498db', '#2ecc71']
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

        var chart = new ApexCharts(document.querySelector("#cutiPieChart"), options);

        chart.render();
    </script>

    <!-- Kehadiran Column Chart -->
    <script>
        var options = {
            series: [{
                    name: 'Hari Kerja',
                    data: @json($chartKehadiran['hari_kerja'])
                },
                {
                    name: 'Kehadiran',
                    data: @json($chartKehadiran['kehadiran'])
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
                enabled: true
            },
            stroke: {
                show: true,
                width: 2,
                colors: ['transparent']
            },
            xaxis: {
                categories: @json($chartKehadiran['bulan']),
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

        var chart = new ApexCharts(document.querySelector("#hadirChart"), options);
        chart.render();
    </script>

    <!-- Keterlambatan Column Chart -->
    <script>
        var options = {
            series: [{
                    name: 'Ontime',
                    data: @json($chartKehadiran['ontime'])
                },
                {
                    name: 'Telat <= 15',
                    data: @json($chartKehadiran['telatB15'])
                },
                {
                    name: 'Telat > 15',
                    data: @json($chartKehadiran['telatA15'])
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
                enabled: true
            },
            stroke: {
                show: true,
                width: 2,
                colors: ['transparent']
            },
            xaxis: {
                categories: @json($chartKehadiran['bulan']),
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

        var chart = new ApexCharts(document.querySelector("#telatChart"), options);
        chart.render();
    </script>

    <!-- Cuti Column Chart -->
    <script>
        var options = {
            series: [{
                    name: 'Cuti',
                    data: @json($chartTimeoff['cuti'])
                },
                {
                    name: 'Sakit',
                    data: @json($chartTimeoff['sakit'])
                },
                {
                    name: 'Unpaid Leave',
                    data: @json($chartTimeoff['unpaid'])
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
                enabled: true
            },
            stroke: {
                show: true,
                width: 2,
                colors: ['transparent']
            },
            xaxis: {
                categories: @json($chartTimeoff['bulan']),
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

        var chart = new ApexCharts(document.querySelector("#cutiChart"), options);
        chart.render();
    </script>
    <!-- End Apex Chart -->
@endsection
