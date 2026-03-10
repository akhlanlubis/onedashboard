@extends('dashboard.partials.layouts.master')

@section('title', 'Work Load Analysis')
@section('title-sub', 'Work Load Analysis')
@section('pagetitle', 'Work Load Analysis')

@section('content')

    <div id="layout-wrapper">

        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card card-h-100">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-6">
                                <h5 class="card-title mb-0 mt-3">
                                    Detail Pengerjaan Work Load Analysis
                                    {{ $tasks->first()?->picUser?->name }}
                                </h5>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="table-responsive">
                            <table class="table table-nowrap table-striped table-bordered w-100 buttons-datatables">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Uraian Tugas</th>
                                        @foreach ($period as $date)
                                            <th>{{ $date->format('m-d') }}</th>
                                        @endforeach
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($groupedTasks as $templateId => $taskList)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                {{ $taskList->first()->wlaTaskTemplate?->uraian_tugas ?? ($taskList->first()->aktivitas ?? '-') }}
                                            </td>
                                            @php
                                                $rowTotal = 0;
                                            @endphp
                                            @foreach ($period as $date)
                                                @php
                                                    $currentDate = $date->format('Y-m-d');
                                                    $taskToday = $taskList->where('tanggal', $currentDate)->first();
                                                    $value = 0;
                                                    if ($taskToday) {
                                                        if ($taskToday->durasi) {
                                                            $value = (float) $taskToday->durasi;
                                                        } elseif (
                                                            $taskToday->wlaTaskTime?->start_time &&
                                                            $taskToday->wlaTaskTime?->end_time
                                                        ) {
                                                            $value = \Carbon\Carbon::parse(
                                                                $taskToday->wlaTaskTime->start_time,
                                                            )->diffInMinutes(
                                                                \Carbon\Carbon::parse(
                                                                    $taskToday->wlaTaskTime->end_time,
                                                                ),
                                                                false,
                                                            );
                                                        }
                                                    }
                                                    $rowTotal += $value;
                                                @endphp
                                                <td>
                                                    {{ $value > 0 ? number_format($value, 2) : '-' }}
                                                </td>
                                            @endforeach
                                            <td class="fw-bold">
                                                {{ $rowTotal > 0 ? number_format($rowTotal, 2) : '-' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                    <tr>
                                        <td>Total</td>
                                        <td></td>
                                        @php
                                            $grandTotalAll = 0;
                                        @endphp
                                        @foreach ($period as $date)
                                            <td>
                                                @php
                                                    $currentDate = $date->format('Y-m-d');
                                                    $tasksToday = $tasks->where('tanggal', $currentDate);
                                                    $totalDuration = $tasksToday->sum(function ($task) {
                                                        if ($task->durasi) {
                                                            return (float) $task->durasi;
                                                        }
                                                        if (
                                                            $task->wlaTaskTime?->start_time &&
                                                            $task->wlaTaskTime?->end_time
                                                        ) {
                                                            return \Carbon\Carbon::parse(
                                                                $task->wlaTaskTime->start_time,
                                                            )->diffInMinutes(
                                                                \Carbon\Carbon::parse($task->wlaTaskTime->end_time),
                                                                false,
                                                            );
                                                        }
                                                        return 0;
                                                    });
                                                    $grandTotalAll += $totalDuration;
                                                @endphp
                                                {{ $totalDuration > 0 ? number_format($totalDuration, 2) : '-' }}
                                            </td>
                                        @endforeach
                                        <td class="fw-bold">
                                            {{ $grandTotalAll > 0 ? number_format($grandTotalAll, 2) : '-' }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </main>
@endsection

@section('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

    <!--datatable js-->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>

    <script>
        let namaUser = @json($tasks->first()?->picUser?->name);
        let nikUser = @json($tasks->first()?->picUser?->nik);
        let jabatanUser = @json($tasks->first()?->picUser?->employee?->position?->name);
        let bulan = @json($startDate->translatedFormat('F Y'));
    </script>
    <script src="{{ asset('assets/js/table/datatable.init.js') }}"></script>

    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
@endsection
