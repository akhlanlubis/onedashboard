@extends('dashboard.partials.layouts.master2')

@section('title', 'Echart Gauge | FabKin Admin & Dashboards Template')

@section('content')
<div id="layout-wrapper">
    <div class="row">
        <div class="col-12 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0 fw-semibold">Simple Gauge Chart</h6>
                </div>
                <div class="card-body">
                    <div id="SimpleGaugeChart" class="h-320px" style="height: 320px;"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
    <script src="{{ asset('assets/libs/echarts/echarts.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var chartDom = document.getElementById('SimpleGaugeChart');
            if (!chartDom) {
                console.error('Elemen #SimpleGaugeChart tidak ditemukan!');
                return;
            }

            var myChart = echarts.init(chartDom);

            var option = {
                series: [
                    {
                        type: 'gauge',
                        progress: {
                            show: true
                        },
                        axisLine: {
                            lineStyle: {
                                width: 15
                            }
                        },
                        detail: {
                            valueAnimation: true,
                            formatter: '{value}%'
                        },
                        data: [
                            { value: 70, name: 'Completion' }
                        ]
                    }
                ]
            };

            myChart.setOption(option);
        });
    </script>
@endsection
