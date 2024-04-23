        @extends('layout.master')
        @section('content-breadcrumb')
            <li class="breadcrumb-item active" aria-current="page">Home</li>
        @endsection
        @section('content')
            <!-- Page Content  -->
            <div id="content-page" class="content-page">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6 col-lg-3">
                            <div class="iq-card iq-card-block iq-card-stretch iq-card-height overflow-hidden">
                                <div class="iq-card-body pb-4">
                                    <div class="rounded-circle iq-card-icon iq-bg-primary"><i class="ri-book-2-line"></i>
                                    </div>
                                    <span class="float-right line-height-6">Total Buku</span>
                                    <div class="clearfix"></div>
                                    <div class="text-center">
                                        <h2 class="mb-0"><span class="counter">{{ $totalJumlahBuku }}</span></h2>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="iq-card iq-card-block iq-card-stretch iq-card-height overflow-hidden">
                                <div class="iq-card-body pb-4">
                                    <div class="rounded-circle iq-card-icon iq-bg-warning"><i class="ri-group-line"></i>
                                    </div>
                                    <span class="float-right line-height-6">Total Member</span>
                                    <div class="clearfix"></div>
                                    <div class="text-center">
                                        <h2 class="mb-0"><span class="counter">{{ $totalJumlahMember }}</span></h2>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="iq-card iq-card-block iq-card-stretch iq-card-height overflow-hidden">
                                <div class="iq-card-body pb-4">
                                    <div class="rounded-circle iq-card-icon iq-bg-success"><i
                                            class="las la-exchange-alt"></i></div>
                                    <span class="float-right line-height-6">Total Peminjaman</span>
                                    <div class="clearfix"></div>
                                    <div class="text-center">
                                        <h2 class="mb-0"><span class="counter">{{ $totalJumlahPeminjaman }}</h2>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="iq-card iq-card-block iq-card-stretch iq-card-height overflow-hidden">
                                <div class="iq-card-body pb-4">
                                    <div class="rounded-circle iq-card-icon iq-bg-danger"><i
                                            class="ri-price-tag-3-line"></i></div>
                                    <span class="float-right line-height-6">Total Kategori Buku</span>
                                    <div class="clearfix"></div>
                                    <div class="text-center">
                                        <h2 class="mb-0"><span class="counter">{{ $totalJumlahKategori }}</h2>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-8">
                            <div class="iq-card iq-card-block iq-card-stretch iq-card-height overflow-hidden">
                                <div class="iq-card-header d-flex justify-content-between">
                                    <div class="iq-header-title">
                                        <h4 class="card-title">Peminjaman Buku Bulan
                                            {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('F') }}</h4>
                                    </div>
                                    <div class="iq-card-header-toolbar d-flex align-items-center">
                                        <ul class="nav nav-pills">
                                            <li class="nav-item">
                                                <span class="nav-link active">{{ $tahunIni }}</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="iq-card-body">
                                    <div class="d-flex justify-content-around">
                                        <div class="price-week-box mr-5">
                                            <span>Bulan
                                                {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('F') }}</span>
                                            <h2>{{ $countPeminjamanBulanIni }} <span
                                                    style="font-size: 20px">Peminjaman</span></h2>
                                        </div>
                                        <div class="price-week-box">
                                            <span>Bulan
                                                {{ \Carbon\Carbon::now()->subMonth()->locale('id')->translatedFormat('F') }}</span>
                                            <h2>{{ $countPeminjamanBulanLalu }} <span
                                                    style="font-size: 20px">Peminjaman</span></h2>
                                        </div>
                                    </div>
                                </div>
                                <div id="chart-5"></div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                                <div class="iq-card-header d-flex justify-content-between">
                                    <div class="iq-header-title">
                                        <h4 class="card-title">Denda Peminjaman {{ $tahunIni }}</h4>
                                    </div>
                                    <div class="iq-card-header-toolbar d-flex align-items-center">

                                    </div>
                                </div>
                                <div class="iq-card-body">
                                    <div id="Dash1DonetChart">

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 col-lg-12">
                            <div class="iq-card iq-card-block iq-card-stretch iq-card-height overflow-hidden wow fadeInUp">
                                <div class="iq-card-header d-flex justify-content-between">
                                    <div class="iq-header-title">
                                        <h4 class="card-title">Statistik Peminjaman Buku Tahun {{ $tahunIni }}</h4>
                                    </div>
                                    <div class="iq-card-header-toolbar d-flex align-items-center">
                                        <ul class="nav nav-pills">
                                            <li class="nav-item">
                                                <a href="#" class="nav-link active">{{ $tahunIni }}</a>
                                            </li>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="iq-card-body p-0">

                                    <div id="chart-11"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <!-- Page Content - END -->

            <script>
                $(document).ready(function() {
                    /*--------------Chart 5----------------*/
                    var peminjamanCountMonthIni = <?php echo $peminjamanCountMonthIniJSON; ?>;
                    var peminjamanCountMonthLalu = <?php echo $peminjamanCountMonthLaluJSON; ?>;

                    var countsIni = Object.values(peminjamanCountMonthIni);
                    var countsLalu = Object.values(peminjamanCountMonthLalu);
                    var dates = Object.keys(peminjamanCountMonthIni);

                    var options = {
                        chart: {
                            height: 200,
                            type: 'line',
                            sparkline: {
                                enabled: true
                            },
                            stacked: false,
                        },
                        stroke: {
                            width: [2, 3],
                            curve: 'smooth',
                            dashArray: [0, 5]
                        },
                        plotOptions: {
                            bar: {
                                columnWidth: '50%'
                            }
                        },
                        colors: ['#00ca00', '#007bff'],
                        series: [{
                            name: 'Peminjaman Bulan Ini',
                            type: 'area',
                            data: countsIni
                        }, {
                            name: 'Peminjaman Bulan Lalu',
                            type: 'line',
                            data: countsLalu
                        }],
                        fill: {
                            opacity: [0.2, 1],
                            gradient: {
                                inverseColors: false,
                                shade: 'light',
                                type: "vertical",
                                opacityFrom: 1,
                                opacityTo: 1,
                                stops: [0, 100, 100, 100]
                            }
                        },
                        labels: dates,
                        markers: {
                            size: 0
                        },
                        xaxis: {
                            type: 'datetime'
                        },
                        yaxis: {
                            min: 0
                        },
                        tooltip: {
                            shared: true,
                            intersect: false,
                            y: {
                                formatter: function(y) {
                                    if (typeof y !== "undefined") {
                                        return y.toFixed(0) + " views";
                                    }
                                    return y;
                                }
                            }
                        },
                        legend: {
                            labels: {
                                useSeriesColors: true
                            },
                            markers: {
                                customHTML: [
                                    function() {
                                        return ''
                                    },
                                    function() {
                                        return ''
                                    },
                                    function() {
                                        return ''
                                    }
                                ]
                            }
                        }
                    };

                    if (jQuery('#chart-5').length) {
                        var chart = new ApexCharts(
                            document.querySelector("#chart-5"),
                            options
                        );
                        chart.render();
                    }


                    /*----------------- Chart-11 ----------------*/
                    var peminjamanCounts = <?php echo $peminjamanCountsJSON; ?>;
                    var chart11 = {
                        chart: {
                            height: 407,
                            type: 'line',
                            zoom: {
                                enabled: false
                            },
                            toolbar: {
                                show: false
                            },
                        },
                        dataLabels: {
                            enabled: false
                        },
                        stroke: {
                            width: [5, 7, 5],
                            curve: 'straight',
                            dashArray: [0, 8, 5]
                        },
                        series: [{
                            name: "Peminjaman Buku",
                            data: peminjamanCounts 
                        }],
                        legend: {
                            show: false
                        },
                        markers: {
                            size: 0,
                            hover: {
                                sizeOffset: 6
                            }
                        },
                        xaxis: {
                            categories: ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus",
                                "September",
                                "Oktober", "November", "Desember"
                            ]
                        },
                        yaxis: {
                            labels: {
                                show: false
                            }
                        },
                        tooltip: {
                            y: [{
                                title: {
                                    formatter: function(val) {
                                        return val + " (mins)"
                                    }
                                }
                            }, {
                                title: {
                                    formatter: function(val) {
                                        return val + " per session"
                                    }
                                }
                            }, {
                                title: {
                                    formatter: function(val) {
                                        return val;
                                    }
                                }
                            }]
                        },
                        grid: {
                            borderColor: '#f1f1f1',
                        }
                    };

                    if (jQuery('#chart-11').length) {
                        var chart_3 = new ApexCharts(
                            document.querySelector("#chart-11"),
                            chart11
                        );
                        chart_3.render();
                    }



                    var dendaCategory = <?php echo $dendaCategoryJSON; ?>;
                    var values = Object.values(dendaCategory);
                    var options = {
                        chart: {
                            height: 235,
                            type: 'donut',
                        },
                        plotOptions: {
                            pie: {
                                donut: {
                                    size: '55%'
                                }
                            }
                        },
                        series: values, // Use the values from the parsed data
                        colors: ['#00ca00', '#e64141', '#ffd700'],
                        labels:  ['Telat Mengembalikan', 'Buku Hilang', 'Buku Rusak'], // Use the labels from the parsed data
                        legend: {
                            position: 'bottom'
                        }
                    };
                    if ($('#Dash1DonetChart').length) {
                        var chart = new ApexCharts(document.querySelector("#Dash1DonetChart"), options);
                        chart.render();
                    }

                });

                
            </script>
        @endsection
