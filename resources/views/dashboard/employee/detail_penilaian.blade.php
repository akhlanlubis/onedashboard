@extends('dashboard.partials.layouts.master')

@section('title', 'PT. Farika Riau Perkasa')
@section('title-sub', 'PT. Farika Riau Perkasa')
@section('pagetitle', 'PT. Farika Riau Perkasa')

@section('css')
    <style>
        .score-legend {
            background: #ffffff;
            border-radius: 14px;
            padding: 22px 24px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border: 1px solid #e9ecef;
            max-width: 850px;
            margin: 0 auto;
        }

        .legend-title {
            font-weight: 600;
            font-size: 16px;
            color: #333;
            margin-bottom: 18px;
            text-align: center;
        }

        .legend-layout {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .legend-row {
            display: flex;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .legend-card {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #f8f9fa;
            border-radius: 10px;
            padding: 10px 14px;
            transition: all 0.3s ease;
            border-left: 5px solid transparent;
            flex: 1 1 200px;
            max-width: 260px;
        }

        .legend-card:hover {
            transform: translateY(-3px);
            background: #fdfdfd;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.06);
        }

        .legend-card .grade {
            font-weight: 700;
            font-size: 20px;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }

        .legend-card .info {
            line-height: 1.3;
            font-size: 13px;
            color: #555;
        }

        /* Warna tiap grade */
        .grade-a {
            border-left-color: #0d6efd;
        }

        .grade-a .grade {
            background: linear-gradient(135deg, #007bff, #00bfff);
        }

        .grade-b {
            border-left-color: #20c997;
        }

        .grade-b .grade {
            background: linear-gradient(135deg, #20c997, #66d9a3);
        }

        .grade-c {
            border-left-color: #ffc107;
        }

        .grade-c .grade {
            background: linear-gradient(135deg, #ffc107, #ffda6a);
            color: #333;
        }

        .grade-d {
            border-left-color: #fd7e14;
        }

        .grade-d .grade {
            background: linear-gradient(135deg, #fd7e14, #ffb84d);
        }

        .grade-e {
            border-left-color: #dc3545;
        }

        .grade-e .grade {
            background: linear-gradient(135deg, #dc3545, #ff6b81);
        }

        /* Responsif */
        @media (max-width: 768px) {
            .legend-card {
                flex: 1 1 45%;
                max-width: none;
            }
        }

        @media (max-width: 480px) {
            .legend-card {
                flex: 1 1 100%;
            }
        }
    </style>
@endsection

@section('content')
    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12 col-lg-6">
                <div class="card card-h-100">
                    <div class="card-body">
                        <div id="SimpleGaugeChart0" class="h-320px"></div>
                        <h4 class="fw-semibold text-center mt-4">Penilaian Bulan {{ $currentMonth }}</h4>

                        {{-- <form action="{{ route('dashboard.admin') }}" method="GET" class="mt-3">
                            <input type="hidden" name="nik" value="{{ $nik }}">

                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label for="start_date_4" class="form-label fw-semibold">Start Month</label>
                                    <input type="month" name="start_month" id="start_date_4" class="form-control"
                                        required>
                                </div>
                                <div class="col-6 mb-3">
                                    <label for="end_date_4" class="form-label fw-semibold">End Month</label>
                                    <input type="month" name="end_month" id="end_date_4" class="form-control"
                                        required>
                                </div>
                            </div>

                            <button class="btn btn-primary w-100 fw-semibold mt-2">
                                Filter Penilaian
                            </button>
                        </form> --}}

                        <!-- Keterangan Nilai -->
                        <div class="score-legend mt-4">
                            <h5 class="legend-title">📊 Keterangan Penilaian</h5>
                            <div class="legend-layout">
                                <div class="legend-row">
                                    <div class="legend-card grade-a">
                                        <div class="grade">A</div>
                                        <div class="info">
                                            <strong>90-100</strong><br>
                                            <span>Istimewa · <b>Berpeluang Bonus</b></span>
                                        </div>
                                    </div>
                                    <div class="legend-card grade-b">
                                        <div class="grade">B</div>
                                        <div class="info">
                                            <strong>80-89</strong><br>
                                            <span>Baik · <b>Berpeluang Bonus</b></span>
                                        </div>
                                    </div>
                                    <div class="legend-card grade-c">
                                        <div class="grade">C</div>
                                        <div class="info">
                                            <strong>70-79</strong><br>
                                            <span>Cukup</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="legend-row">
                                    <div class="legend-card grade-d">
                                        <div class="grade">D</div>
                                        <div class="info">
                                            <strong>60-69</strong><br>
                                            <span>Kurang · <b>Punishment</b></span>
                                        </div>
                                    </div>
                                    <div class="legend-card grade-e">
                                        <div class="grade">E</div>
                                        <div class="info">
                                            <strong>&lt; 60</strong><br>
                                            <span>Buruk · <b>Punishment</b></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="card card-h-100">
                    <div class="card-body">
                        <div id="column_with_label" class="apexcharts-container mb-3"></div>

                        <!-- Keterangan Nilai -->
                        <div class="score-legend mt-5">
                            <h5 class="legend-title">📊 Keterangan Penilaian</h5>
                            <div class="legend-layout">
                                <div class="legend-row">
                                    <div class="legend-card grade-a">
                                        <div class="grade">A</div>
                                        <div class="info">
                                            <strong>90–100</strong><br>
                                            <span>Istimewa · <b>Berpeluang Bonus</b></span>
                                        </div>
                                    </div>
                                    <div class="legend-card grade-b">
                                        <div class="grade">B</div>
                                        <div class="info">
                                            <strong>80–89</strong><br>
                                            <span>Baik · <b>Berpeluang Bonus</b></span>
                                        </div>
                                    </div>
                                    <div class="legend-card grade-c">
                                        <div class="grade">C</div>
                                        <div class="info">
                                            <strong>70–79</strong><br>
                                            <span>Cukup</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="legend-row">
                                    <div class="legend-card grade-d">
                                        <div class="grade">D</div>
                                        <div class="info">
                                            <strong>60–69</strong><br>
                                            <span>Kurang · <b>Punishment</b></span>
                                        </div>
                                    </div>
                                    <div class="legend-card grade-e">
                                        <div class="grade">E</div>
                                        <div class="info">
                                            <strong>&lt; 60</strong><br>
                                            <span>Buruk · <b>Punishment</b></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
    </main><!--End app-wrapper-->

@endsection

@section('js')
    <script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/js/dashboard/academy.init.js') }}"></script>
    <script src="{{ asset('assets/libs/echarts/echarts.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const charts = [{
                id: 'SimpleGaugeChart0',
                value: {{ $currentUserData->rata_rata }}
            }, ];

            const instances = {};

            charts.forEach(c => {
                const el = document.getElementById(c.id);
                if (!el) return;

                const chart = echarts.init(el);

                const option = {
                    series: [{
                        type: 'gauge',
                        progress: {
                            show: true
                        },
                        axisLine: {
                            lineStyle: {
                                width: 15,
                                color: [
                                    [0.59, '#f44336'],
                                    [0.69, '#e90003'],
                                    [0.79, '#ffeb3b'],
                                    [0.89, '#4caf50'],
                                    [1, '#0011a7']
                                ]
                            }
                        },
                        detail: {
                            valueAnimation: true,
                            formatter: '{value}',
                            fontSize: Math.max(12, Math.min(chart.getWidth() / 10, 30))
                        },
                        data: [{
                            value: c.value,
                            name: 'Penilaian'
                        }]
                    }],
                };

                chart.setOption(option);
                instances[c.id] = chart;
            });

            // 🎚️ Event listener untuk semua select dropdown
            document.querySelectorAll('.gauge-select').forEach(select => {
                select.addEventListener('change', function() {
                    const chartId = this.getAttribute('data-chart');
                    const chart = instances[chartId];
                    if (!chart) return;

                    const newValue = parseInt(this.value);
                    const option = chart.getOption();
                    option.series[0].data[0].value = newValue;
                    chart.setOption(option);
                });
            });

            // ✅ Resize semua chart + sesuaikan font size lagi
            window.addEventListener('resize', () => {
                Object.values(instances).forEach(chart => {
                    const option = chart.getOption();
                    option.series[0].detail.fontSize = Math.max(12, Math.min(chart.getWidth() / 10,
                        30));
                    chart.setOption(option);
                    chart.resize();
                });
            });

            // Apex Chart
            const chartMonths = @json($chartMonths);
            const chartValues = @json($chartValues);

            // Render Column Chart
            const columnChartEl = document.getElementById('column_with_label');
            if (columnChartEl) {
                const columnChart = new ApexCharts(columnChartEl, {
                    chart: {
                        type: 'bar',
                        height: 350,
                        toolbar: {
                            show: false
                        },
                        animations: {
                            enabled: true,
                            easing: 'easeinout',
                            speed: 800,
                            animateGradually: {
                                enabled: true,
                                delay: 150
                            },
                            dynamicAnimation: {
                                enabled: true,
                                speed: 500
                            }
                        },
                        dropShadow: {
                            enabled: true,
                            top: 4,
                            left: 2,
                            blur: 4,
                            opacity: 0.15
                        }
                    },
                    series: [{
                        name: 'Rata-Rata Nilai',
                        data: chartValues
                    }],
                    xaxis: {
                        categories: chartMonths,
                        title: {
                            text: 'Bulan',
                            style: {
                                fontSize: '13px',
                                fontWeight: 500
                            }
                        },
                        labels: {
                            style: {
                                colors: '#6c757d',
                                fontSize: '12px'
                            }
                        }
                    },
                    yaxis: {
                        min: 0,
                        max: 100,
                        title: {
                            text: 'Nilai',
                            style: {
                                fontSize: '13px',
                                fontWeight: 500
                            }
                        },
                        labels: {
                            formatter: val => val.toFixed(0),
                            style: {
                                colors: '#6c757d',
                                fontSize: '12px'
                            }
                        }
                    },
                    dataLabels: {
                        enabled: true,
                        style: {
                            colors: ['#333']
                        },
                        offsetY: -6,
                        formatter: val => val.toFixed(1)
                    },
                    plotOptions: {
                        bar: {
                            borderRadius: 8,
                            columnWidth: '45%',
                            distributed: true,
                            endingShape: 'rounded',
                            dataLabels: {
                                position: 'top'
                            }
                        }
                    },
                    colors: [
                        "#0d6efd", "#20c997", "#ffc107", "#fd7e14", "#6f42c1", "#0dcaf0"
                    ],
                    tooltip: {
                        theme: 'light',
                        y: {
                            formatter: val => val.toFixed(2) + ' / 100'
                        },
                        style: {
                            fontSize: '13px'
                        }
                    },
                    grid: {
                        borderColor: '#e9ecef',
                        strokeDashArray: 4
                    },
                    title: {
                        text: 'Rata-Rata Nilai Per Bulan',
                        align: 'center',
                        style: {
                            fontSize: '16px',
                            fontWeight: 600,
                            color: '#495057'
                        }
                    },
                    legend: {
                        show: false
                    }
                });

                columnChart.render();
            }

        });
    </script>

    <!-- App js -->
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
@endsection
