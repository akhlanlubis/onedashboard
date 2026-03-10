@extends('dashboard.partials.layouts.master')

@section('title', 'Section')

@section('title-sub', 'Section')
@section('pagetitle', 'Section')
@section('content')

    <div id="layout-wrapper">

        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card card-h-100">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-6">
                                <h5 class="card-title mb-0 mt-3"> Daftar Seksi PT. Farika Riau Perkasa </h5>
                            </div>
                            <div class="col-6 text-end">
                                <a href="{{ route('section.create') }}" class="btn btn-light-info border-info">
                                    Tambah Data
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-4">
                            Berikut adalah daftar Seksi PT. Farika Riau Perkasa.
                        </p>
                        <div class="table-responsive" data-simplebar>
                            <table class="table text-nowrap table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">Nomor</th>
                                        <th scope="col">Nama Seksi</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($sections as $section)
                                        <tr>
                                            <td class="fw-medium">{{ $loop->iteration }}</td>
                                            <td>{{ $section->name }}</td>
                                            <td>
                                                {!! $section->status
                                                    ? '<span class="btn btn-light-success border-success">Aktif</span>'
                                                    : '<span class="btn btn-light-danger border-danger">Tidak Aktif</span>' !!}
                                            </td>
                                            <td>
                                                <div class="hstack gap-3">
                                                    <a href="{{ route('section.show', $section->id) }}"
                                                        class="btn btn-light-info border-info">
                                                        Lihat Detail
                                                    </a>

                                                    <a href="{{ route('section.edit', $section->id) }}"
                                                        class="btn btn-light-success border-success">
                                                        Ubah Data
                                                    </a>

                                                    <form action="{{ route('section.destroy', $section->id) }}" method="post"
                                                        class="d-inline">
                                                        @method('delete')
                                                        @csrf

                                                        <button class="btn btn-light-danger border-danger"
                                                            onclick="return confirm('Are you sure?')">
                                                            Hapus Data
                                                        </button>
                                                    </form>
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
                    </div>
                </div>
            </div>
        </div>
    </div>
    </main>
@endsection

@section('js')
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
@endsection
