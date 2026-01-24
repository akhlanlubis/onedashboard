@extends('dashboard.partials.layouts.master')

@section('title', 'Penilaian')
@section('title-sub', 'Penilaian')
@section('pagetitle', 'Penilaian')
@section('content')

    <div id="layout-wrapper">
        <div class="row">
            @foreach ($alldata as $index => $item)
                @php
                    $chartId = 'SimpleGaugeChart' . ($index + 1);
                @endphp

                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-3">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="card-title mb-0 fw-semibold">
                                {{ $item->NAMA ?? 'Karyawan ' . ($index + 1) }}
                            </h6>
                        </div>

                        <div class="card-body">
                            <a href="{{ route('dashboard.penilaian.show', encrypt($item->NIK)) }}"
                                class="text-decoration-none">
                                <div id="{{ $chartId }}" class="gauge-chart h-320px"
                                    data-value="{{ $item->rata_rata }}">
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    </main>

@endsection

@section('js')
    <script src="{{ asset('assets/libs/echarts/echarts.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const instances = {};

            // Loop semua elemen chart
            document.querySelectorAll('.gauge-chart').forEach(function(el) {
                const chartId = el.id;
                const value = parseFloat(el.dataset.value || 0);
                const chart = echarts.init(el);

                const option = {
                    series: [{
                        type: 'gauge',
                        progress: {
                            show: false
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
                            value: value
                        }]
                    }],
                    graphic: [{
                        type: 'text',
                        left: 'center',
                        top: '80%',
                        style: {
                            text: '🔴 E   🔴 D   🟡C   🟢 B   🔵 A',
                            fontSize: 12,
                            fontWeight: 'bold',
                            fill: '#333'
                        }
                    }]
                };

                chart.setOption(option);
                instances[chartId] = chart;
            });

            // Dropdown select untuk ubah nilai gauge
            document.querySelectorAll('.gauge-select').forEach(select => {
                select.addEventListener('change', function() {
                    const chartId = this.dataset.chart;
                    const chart = instances[chartId];
                    if (!chart) return;
                    const newValue = parseFloat(this.value);
                    const option = chart.getOption();
                    option.series[0].data[0].value = newValue;
                    chart.setOption(option);
                });
            });

            // Resize semua chart
            window.addEventListener('resize', () => {
                Object.values(instances).forEach(chart => chart.resize());
            });
        });
    </script>
@endsection
