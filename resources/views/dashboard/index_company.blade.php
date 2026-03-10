@extends('partials.layouts.master')

@section('title', 'Halaman Utama Perusahaan Afiliasi PT. Farika Riau Perkasa | FabKin Admin & Dashboards Template')

@section('title-sub', 'Base UI')
@section('pagetitle', 'Perusahaan Afiliasi PT. Farika Riau Perkasa')
@section('content')

    <!--begin::App-->
    <div id="layout-wrapper">

        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card card-h-100">
                    <!--start::card-->
                    <div class="card-header">
                        <h5 class="card-title mb-0"> Daftar Perusahaan Afiliasi PT. Farika Riau Perkasa </h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-4">
                            Berikut adalah daftar Perusahaan Afiliasi PT. Farika Riau Perkasa.
                        </p>
                        <!-- start:: Bordered Table -->
                        <div class="table-responsive" data-simplebar>
                            <table class="table text-nowrap table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">Nomor</th>
                                        <th scope="col">Nama Perusahaan</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($companies as $company)
                                        <tr>
                                            <td class="fw-medium">{{ $loop->iteration }}</td>
                                            <td>{{ $company->nama_company }}</td>
                                            <td>
                                                {!! ($company->status ? '<span class="btn btn-light-success border-success">Aktif</span>' : '<span class="btn btn-light-danger border-danger">Tidak Aktif</span>') !!}
                                            </td>
                                            <td>
                                                <div class="hstack gap-3">
                                                    <a href="{{ route('detail-company', $company->id) }}"
                                                        class="btn btn-light-info border-info">
                                                        Lihat Detail
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="12" class="text-center">Tidak ada data.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>

                        </div>
                        <!-- end:: Bordered Table -->
                    </div>
                </div>
                <!--end::card-->
            </div>

        </div><!--End row-->
    </div><!--End container-fluid-->
    </main><!--End app-wrapper-->
@endsection

@section('js')
    <script type="module" src="assets/js/app.js"></script>
@endsection
