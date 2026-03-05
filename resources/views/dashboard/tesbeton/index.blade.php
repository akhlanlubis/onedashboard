@extends('dashboard.partials.layouts.master')

@section('title', 'Tes Beton')

@section('title-sub', 'Dashboard')
@section('pagetitle', 'Tes Beton')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

@endsection

@section('content')

    <div id="layout-wrapper">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-primary py-3 bg-opacity-10">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-3">
                        <div class="shrink-0 d-flex justify-content-center align-items-center rounded-circle bg-primary-subtle text-primary fs-4"
                            style="width:60px; height:60px;">
                            <i class="bi bi-clipboard-data"></i>
                        </div>
                        <h5 class="mb-0 fw-bold">Data Tes Beton</h5>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="card">
                    <div class="mb-5">
                        <form method="GET" action="{{ route('tesbeton.index') }}">
                            <div class="row">
                                <div class="col-xl-4 col-md-12 col-sm-12 mt-2">
                                    <div class="input-group shadow">
                                        <input type="date" id="startDate" name="startDate" class="form-control"
                                            value="{{ request('startDate') }}">
                                        <select name="listCabang" id="listCabang" class="form-select">
                                            <option value="SEMUA CABANG">SEMUA CABANG</option>
                                            @foreach ($cabang as $item)
                                                <option value="{{ $item->CABANG }}"
                                                    {{ request('listCabang') == $item->CABANG ? 'selected' : '' }}>
                                                    {{ $item->CABANG }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-search"></i> Cari
                                        </button>
                                        <a href="{{ route('tesbeton.index') }}" class="btn btn-secondary">
                                            Reset
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>


                    <div class="table-box table-responsive">
                        <table id="alternative-pagination" class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr class="text-center">
                                    <th width="5%">No</th>
                                    <th>TANGGAL</th>
                                    <th>KODE JADWAL</th>
                                    <th>PELANGGAN</th>
                                    <th>CABANG</th>
                                    <th>MUTU</th>
                                    <th>PRINT</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tesbeton as $ts)
                                    @php
                                        $mutubeton1 = $ts->MUTUBETON1;
                                        if ($ts->MUTUBETON1 == 'BP') {
                                            $mutubeton1 = 'BATU PECAH';
                                        } elseif ($ts->MUTUBETON1 == 'BK') {
                                            $mutubeton1 = 'BATU KERIKIL';
                                        } elseif ($ts->MUTUBETON1 == 'BSCREANING') {
                                            $mutubeton1 = 'BATU SCREANING';
                                        } elseif ($ts->MUTUBETON1 == 'MORTAR') {
                                            $mutubeton1 = 'MORTAR';
                                        }
                                    @endphp
                                    <tr class="text-center">
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="text-center">
                                            <p class="text-muted mb-0 font-size-12">
                                                Jadwal :
                                                {{ \Carbon\Carbon::parse($ts->TANGGALJADWAL)->locale('id')->translatedFormat('d M, Y') }}
                                            </p>
                                            <p class="text-muted mb-0 font-size-12">
                                                Tiket :
                                                {{ \Carbon\Carbon::parse($ts->TANGGALTIKET)->locale('id')->translatedFormat('d M, Y') }}
                                            </p>
                                        </td>
                                        <td>{{ $ts->KODEJADWAL }}</td>
                                        <td>{{ $ts->PELANGGAN }}</td>
                                        <td>{{ $ts->CABANG }}</td>
                                        <td class="text-center">
                                            <p class="text-muted mb-0 font-size-12">
                                                {{ $ts->KELAS }} / {{ $ts->MUTUBETON2 }} / SLUMP
                                                {{ intval($ts->SLUMP) }}
                                            </p>
                                            <p class="text-muted mb-0 font-size-12">
                                                {{ $mutubeton1 }}
                                            </p>
                                        </td>
                                        <td>
                                            <a href="{{ route('tesbeton.detail', encrypt($ts->KODEJADWAL)) }}"
                                                class="btn btn-info btn-sm">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </main>

@endsection

@section('js')
    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="{{ asset('assets/js/app/academy-list.init.js') }}"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="{{ asset('assets/js/table/datatable.init.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
@endsection
