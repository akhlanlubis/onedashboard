@extends('dashboard.partials.layouts.master')

@section('title', 'Penilaian Kepala Produksi')

@section('title-sub', 'List')
@section('pagetitle', 'HRD')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/prismjs/themes/prism-coy.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/base.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
    <style>
        /* Membuat Choices.js bekerja dengan baik di dalam Bootstrap input-group */
        .input-group .choices {
            flex: 1 1 auto;
            width: 1% !important;
            /* Trik agar flexbox bekerja dengan benar */
            margin-bottom: 0;
        }

        .choices.is-open {
            z-index: 20 !important;
        }

        .input-group .choices__inner {
            border-radius: 0.375rem 0 0 0.375rem !important;
            /* Menyesuaikan border-radius sisi kiri */
            min-height: 40px;
            /* Samakan dengan tinggi tombol Bootstrap */
            background-color: #fff;
        }

        /* Pastikan dropdown tetap berada di atas elemen lain */
        .choices {
            z-index: 10;
        }

        [data-bs-theme="dark"] .choices__inner,
        [data-bs-theme="dark"] .choices__list--dropdown {
            background-color: var(--pe-secondary-bg) !important;
            /* Ikut background body dark */
            color: var(--bs-body-color) !important;
            /* Ikut warna teks dark */
        }
    </style>
@endsection

@section('content')
    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center gap-3">
                        <h5 class="card-title mb-0 flex-grow-1">
                            Daftar Penilaian Kepala Produksi PT. Farika Riau Perkasa Bulan {{ $bulan }}
                        </h5>

                        <div>
                            <a href="{{ route('indikator.export') }}" class="btn btn-primary">Export</a>
                        </div>
                        <div>
                            <button class="btn btn-success" data-bs-toggle="modal"
                                data-bs-target="#modalTambahIndikator">Tambah Indikator +</button>
                        </div>
                    </div>

                </div>
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm d-flex align-items-center"
                        role="alert">
                        <svg xmlns="http://www.w3.org" width="20" height="20" fill="currentColor"
                            class="bi bi-exclamation-triangle-fill me-2" viewBox="0 0 16 16">
                            <path
                                d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
                        </svg>
                        <div>
                            {{ session('error') }}
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <div class="card-body pt-0 mb-3">
                    <form method="GET">
                        <div class="row align-items-center">

                            <div class="col-md-3">
                                <label class="form-label">Start Date</label>
                                <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">End Date</label>
                                <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
                            </div>

                            <div class="col-md-2">
                                <button class="btn btn-primary w-100">
                                    Filter
                                </button>
                            </div>

                            <div class="col-md-2">
                                <a href="{{ url()->current() }}" class="btn btn-secondary w-100">
                                    Reset
                                </a>
                            </div>

                            <div class="col-md-2">
                                <a href="{{ url()->current() }}" class="btn btn-secondary w-100">
                                    Reset
                                </a>
                            </div>

                        </div>
                    </form>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="profile-tab-pane" role="tabpanel"
                            aria-labelledby="profile-tab" tabindex="0">
                            <div class="table-responsive" data-simplebar>
                                <table class="table text-nowrap table-bordered mb-0" id="alternative-pagination">
                                    <thead>
                                        <th scope="col">#</th>
                                        <th scope="col" class="text-center">Nama</th>
                                        <th scope="col" class="text-center">Indikator</th>
                                        <th scope="col" class="text-center">Target</th>
                                        <th scope="col" class="text-center">Bulan</th>
                                        <th scope="col" class="text-center">Aksi</th>
                                    </thead>
                                    <tbody>
                                        @forelse ($ms_pic_indiks as $item)
                                            <tr>
                                                <td class="fw-medium">{{ $loop->iteration }}</td>
                                                @if ($item->ms_pic)
                                                    <td class="text-center">{{ $item->ms_pic->user->name }}</td>
                                                @else
                                                    <td class="text-center"><i>Nama</i></td>
                                                @endif
                                                <td class="text-center">{{ $item->ms_indikator->nama }}</td>
                                                <td class="text-center">{{ $item->target }}</td>
                                                <td class="text-center">
                                                    {{ \Carbon\Carbon::parse($item->bulan)->format('y-M') }}
                                                </td>
                                                <td class="text-center">
                                                    <button class="btn btn-info btnEdit py-1" data-id="{{ $item->id }}"
                                                        data-pic="{{ $item->ms_pic_id }}"
                                                        data-type="{{ $item->ms_indikator->type }}"
                                                        data-indikator="{{ $item->ms_indikator_id }}"
                                                        data-target="{{ $item->target }}"
                                                        data-bulan="{{ \Carbon\Carbon::parse($item->bulan)->format('Y-m') }}">
                                                        Edit
                                                    </button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="12" class="text-center">Tidak ada data penilaian kepala produksi.
                                                </td>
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
    </div>
    </main>

    {{-- Modal Tambah Indikator PIC --}}
    <div class="modal fade" id="modalTambahIndikator" tabindex="-1" aria-labelledby="modalTambahIndikatorLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahIndikatorLabel">Tambah Indikator Penilaian</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('indikator.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="type" class="form-label">Tipe Indikator</label>
                            <select class="form-select" name="type" id="type" required>
                                <option value="a">Tipe A</option>
                                <option value="b">Tipe B</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="ms_pic_id" class="form-label">Nama PIC</label>
                            <div class="input-group">
                                <select name="ms_pic_id" id="ms_pic_id" class="form-select">
                                    <option value="">Pilih PIC...</option>
                                    @foreach ($ms_pic as $pic)
                                        <option value="{{ $pic->id }}">{{ $pic->user->name }}</option>
                                    @endforeach
                                </select>
                                {{-- Tambah user PIC baru --}}
                                <select name="user_id" id="user_id" class="form-select d-none">
                                    <option value="">Pilih Untuk Tambah PIC...</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-outline-info fw-bolder" type="button" id="btnTambahPic">+</button>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="ms_indikator_id" class="form-label">Nama Indikator</label>
                            <div class="input-group">
                                <select name="ms_indikator_id" id="ms_indikator_id" class="form-select" style="width:85%">
                                    <option value="">Pilih Indikator...</option>
                                    @foreach ($ms_indikator as $indik)
                                        <option value="{{ $indik->id }}" data-type="{{ $indik->type }}">{{ $indik->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                {{-- Tambah Indikator Baru --}}
                                <input type="text" class="form-control mb-0 d-none" name="nama" id="nama"
                                    placeholder="Tambah Indikator Baru...">
                                <button class="btn btn-outline-info fw-bolder" type="button"
                                    id="btnTambahIndikator">+</button>
                            </div>
                        </div>
                        <div class="mb-3">
                            {{-- Dibuat ketika tipe indikator B maka akan prefill value menjadi 25 --}}
                            <label for="target" class="form-label">Target</label>
                            <input type="number" class="form-control" id="target" name="target"
                                placeholder="Masukkan Target..." required>
                        </div>
                        <div class="mb-3">
                            <label for="bulan" class="form-label">Bulan</label>
                            <input type="month" class="form-control" id="bulan" name="bulan" value="{{ date('Y-m') }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Data</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    {{-- Modal Edit Indikator PIC --}}
    <div class="modal fade" id="modalEditIndikator" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Penilaian</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form id="formEdit" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="modal-body">

                        <div class="mb-3">
                            <label for="type_edit" class="form-label">Tipe Indikator</label>
                            <select class="form-select" name="type_edit" id="type_edit" required>
                                <option value="a">Tipe A</option>
                                <option value="b">Tipe B</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="ms_pic_id" class="form-label">Nama PIC</label>
                            <div class="input-group">
                                <select name="ms_pic_id" id="edit_pic" class="form-select" style="width:85%">
                                    <option value="">Pilih PIC...</option>
                                    @foreach ($ms_pic as $pic)
                                        <option value="{{ $pic->id }}">
                                            {{ $pic->user->name }}
                                        </option>
                                    @endforeach
                                </select>
                                {{-- Tambah PIC baru dari Data Users --}}
                                <select name="user_id" id="edit_user_id" class="form-select d-none" style="width:85%">
                                    <option value="">Pilih Untuk Tambah PIC...</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-outline-info fw-bolder" type="button"
                                    id="btnTambahPic_edit">+</button>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="ms_indikator_id" class="form-label">Nama Indikator</label>
                            <div class="input-group">
                                <select name="ms_indikator_id" id="edit_indikator" class="form-select" style="width:85%">
                                    <option value="">Pilih Indikator...</option>
                                    @foreach ($ms_indikator as $indik)
                                        <option value="{{ $indik->id }}" data-type="{{ $indik->type }}">{{ $indik->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                {{-- Tambah Indikator Baru --}}
                                <input type="text" class="form-control d-none" name="nama" id="nama_edit"
                                    placeholder="Tambah Indikator Baru...">
                                <button class="btn btn-outline-info fw-bolder" type="button"
                                    id="btnTambahIndikator_edit">+</button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Target</label>
                            <input type="number" name="target" id="edit_target" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Bulan</label>
                            <input type="month" name="bulan" id="edit_bulan" class="form-control">
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">
                            Batal
                        </button>

                        <button class="btn btn-primary">
                            Update Data
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection

@section('js')
    {{-- Jquery --}}
    <script src="https://cdn.jsdelivr.net"></script>

    {{-- Sweetalert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 1500
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan',
                text: '{{ session('error') }}',
                showConfirmButton: false,
                timer: 1500
            });
        @endif
    </script>

    {{-- Tambah JS --}}
    {{--
    <script>
                $(document).ready(function () {
                    // Logic Tipe Indikator
                    let modeTambahIndikator = false;
                    $('#type').on('change', function () {
                        let type = $(this).val();

                        $('#ms_indikator_id option').each(function () {
                            let indikatorType = $(this).data('type');
                            if (!indikatorType) return;

                            if (type === 'a') {
                                $(this).toggle(indikatorType === 'a');
                            } else if (type === 'b') {
                                $(this).toggle(indikatorType === 'b');
                            }
                        });

                        if (type === 'b') {

                            let indikatorB = $('#ms_indikator_id option[data-type="b"]');
                            let id = indikatorB.val();

                            // Type B ketika modeTambahIndikator
                            $('#ms_indikator_id').show();
                            $('#nama').addClass('d-none').val('');
                            $('#btnTambahIndikator').text('+').removeClass('btn-outline-danger').addClass('btn-outline-info').hide();
                            modeTambahIndikator = false;

                            $('#ms_indikator_id').val(id).trigger('change');

                            $('#ms_indikator_id').prop('disabled', true);

                            $('#target').val(25);

                            $('#nama').val('');
                        } else {
                            $('#ms_indikator_id').prop('disabled', false);
                            $('#ms_indikator_id').val('').trigger('change');

                            $('#target').prop('readonly', false);
                            $('#target').val('');
                        }

                        if (type === 'b') {
                            $('#btnTambahIndikator').hide();
                            $('#nama').hide();
                        } else {
                            $('#btnTambahIndikator').show();
                            $('#nama').show();
                        }
                    })
                    $('#type').trigger('change');

                    // Logic Tambah Indikator 
                    $('#btnTambahIndikator').click(function () {
                        if (!modeTambahIndikator) {
                            $('#ms_indikator_id').val(null).trigger('change').hide();

                            $('#nama').removeClass('d-none');

                            $(this).text('x');

                            $('#btnTambahIndikator').removeClass('btn-outline-info').addClass('btn-outline-danger');

                            modeTambahIndikator = true;
                        } else {
                            $('#ms_indikator_id').show();

                            $('#nama').addClass('d-none').val('');

                            $(this).text('+');

                            $('#btnTambahIndikator').removeClass('btn-outline-danger').addClass('btn-outline-info');

                            modeTambahIndikator = false;
                        }
                    })

                    // Logic Tambah PIC
                    const picChoices = new Choices('#ms_pic_id', config);
                    const userChoices = new Choices('#user_id', config);

                    let modeTambahPIC = false;

                    $('#btnTambahPic').click(function () {
                        // Ambil elemen pembungkus (wrapper) Choices.js
                        const picWrapper = picChoices.containerOuter.element;
                        const userWrapper = userChoices.containerOuter.element;

                        if (!modeTambahPIC) {
                            picChoices.removeActiveItems();
                            picChoices.setChoiceByValue('');

                            $(picWrapper).addClass('d-none');
                            $(userWrapper).removeClass('d-none');

                            $(this).text('x').removeClass('btn-outline-info').addClass('btn-outline-danger');
                            modeTambahPIC = true;
                        } else {
                            userChoices.removeActiveItems();
                            userChoices.setChoiceByValue('');

                            $(picWrapper).removeClass('d-none');
                            $(userWrapper).addClass('d-none');

                            $(this).text('+').removeClass('btn-outline-danger').addClass('btn-outline-info');
                            modeTambahPIC = false;
                        }
                    });

                })
    </script> --}}

    {{-- Limit Target Form Tambah --}}
    <script>
        const targetInput = document.getElementById('target');
        const MAX_VALUE = 2147483647;

        targetInput.addEventListener('input', function () {
            if (this.value > MAX_VALUE) {
                this.value = MAX_VALUE;
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

    {{-- Edit JS --}}
    <script>
        // $('.btnEdit').click(function () {

        //     let id = $(this).data('id');
        //     let pic = $(this).data('pic');
        //     let type = $(this).data('type');
        //     let indikator = $(this).data('indikator');
        //     let target = $(this).data('target');
        //     let bulan = $(this).data('bulan');

        //     $('#edit_pic').val(pic).trigger('change');
        //     $('#type_edit').val(type).trigger('change');
        //     $('#edit_indikator').val(indikator).trigger('change');
        //     $('#edit_target').val(target);
        //     $('#edit_bulan').val(bulan);

        //     let url = "{{ route('indikator.update', ':id') }}";
        //     url = url.replace(':id', id);

        //     $('#formEdit').attr('action', url);

        //     $('#modalEditIndikator').modal('show');

        // });

        // Logic Tipe Indikator
        let modeTambahIndikatorEdit = false;

        $('#type_edit').on('change', function () {

            let type = $(this).val();

            $('#edit_indikator option').each(function () {

                let indikatorType = $(this).data('type');
                if (!indikatorType) return;

                if (type === 'a') {
                    $(this).toggle(indikatorType === 'a');
                } else if (type === 'b') {
                    $(this).toggle(indikatorType === 'b');
                }

            });

            if (type === 'b') {

                let indikatorB = $('#edit_indikator option[data-type="b"]');
                let id = indikatorB.val();

                $('#edit_indikator').show();

                $('#nama_edit').addClass('d-none').val('');

                $('#btnTambahIndikator_edit')
                    .text('+')
                    .removeClass('btn-outline-danger')
                    .addClass('btn-outline-info')
                    .hide();

                modeTambahIndikatorEdit = false;

                $('#edit_indikator').val(id).trigger('change');

                $('#edit_indikator').prop('disabled', true);

                $('#edit_target').val(25);

            } else {

                $('#edit_indikator').prop('disabled', false);
                $('#edit_indikator').val('').trigger('change');


                $('#edit_target').prop('readonly', false);

            }

            if (type === 'b') {
                $('#btnTambahIndikator_edit').hide();
                $('#nama_edit').hide();
            } else {
                $('#btnTambahIndikator_edit').show();
                $('#nama_edit').show();
            }

        });

        // Logic Tambah Indikator Form Update
        $('#btnTambahIndikator_edit').click(function () {

            if (!modeTambahIndikatorEdit) {

                $('#edit_indikator').val(null).trigger('change').hide();

                $('#nama_edit').removeClass('d-none');

                $(this).text('x');

                $(this)
                    .removeClass('btn-outline-info')
                    .addClass('btn-outline-danger');

                modeTambahIndikatorEdit = true;

            } else {

                $('#edit_indikator').show();

                $('#nama_edit').addClass('d-none').val('');

                $(this).text('+');

                $(this)
                    .removeClass('btn-outline-danger')
                    .addClass('btn-outline-info');

                modeTambahIndikatorEdit = false;

            }

        });

        // Logic Tambah PIC Form Update
        let modeTambahPICEdit = false;

        $('#btnTambahPic_edit').click(function () {

            if (!modeTambahPICEdit) {

                $('#edit_pic').val(null).trigger('change').hide();

                $('#edit_user_id').removeClass('d-none');

                $(this).text('x');

                $(this)
                    .removeClass('btn-outline-info')
                    .addClass('btn-outline-danger');

                modeTambahPICEdit = true;

            } else {

                $('#edit_pic').show();

                $('#edit_user_id').addClass('d-none').val('');

                $(this).text('+');

                $(this)
                    .removeClass('btn-outline-danger')
                    .addClass('btn-outline-info');

                modeTambahPICEdit = false;

            }

        });
    </script>

    {{-- Limit Target Form Edit --}}
    <script>
        const edit_targetInput = document.getElementById('edit_target');

        edit_targetInput.addEventListener('input', function () {
            console.log
            if (this.value > MAX_VALUE) {
                this.value = MAX_VALUE;
            }
        });
    </script>

    {{-- Inisialisasi Choices.js --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const choicesConfig = {
                searchEnabled: true,
                itemSelectText: '',
                allowHTML: true,
                shouldSort: true,
                placeholder: true,
            };

            const originalIndikatorOptions = Array.from(document.querySelectorAll('#ms_indikator_id option')).map(opt => ({
                value: opt.value,
                label: opt.text,
                type: opt.dataset.type
            }));

            // Tambah JS
            const picChoices = new Choices('#ms_pic_id', choicesConfig);
            const userChoices = new Choices('#user_id', choicesConfig);
            const indikatorChoices = new Choices('#ms_indikator_id', choicesConfig);

            const picWrapper = picChoices.containerOuter.element;
            const userWrapper = userChoices.containerOuter.element;
            const indWrapper = indikatorChoices.containerOuter.element;


            $(userWrapper).addClass('d-none');

            // let modeTambahPIC = false;
            // // Tambah PIC
            // $('#btnTambahPic').click(function () {
            //     if (!modeTambahPIC) {
            //         picChoices.removeActiveItems();

            //         $(picWrapper).addClass('d-none');
            //         $(userWrapper).removeClass('d-none');

            //         $(this).text('x').removeClass('btn-outline-info').addClass('btn-outline-danger');
            //         modeTambahPIC = true;
            //     } else {
            //         userChoices.removeActiveItems();

            //         $(picWrapper).removeClass('d-none');
            //         $(userWrapper).addClass('d-none');

            //         $(this).text('+').removeClass('btn-outline-danger').addClass('btn-outline-info');
            //         modeTambahPIC = false;
            //     }
            // });

            // Tambah Indikator
            const inputNama = $('#nama');
            // let modeTambahIndikator = false;
            // $('#btnTambahIndikator').click(function () {
            //     if (!modeTambahIndikator) {
            //         indikatorChoices.removeActiveItems();

            //         $(indWrapper).addClass('d-none');
            //         inputNama.removeClass('d-none').focus();

            //         $(this).text('x').removeClass('btn-outline-info').addClass('btn-outline-danger');
            //         modeTambahIndikator = true;
            //     } else {
            //         inputNama.val('').addClass('d-none');

            //         $(indWrapper).removeClass('d-none');

            //         $(this).text('+').removeClass('btn-outline-danger').addClass('btn-outline-info');
            //         modeTambahIndikator = false;
            //     }
            // });

            // Logic Tipe
            $('#type').on('change', function () {
                let type = $(this).val();
                const indWrapper = indikatorChoices.containerOuter.element;

                const filteredOptions = originalIndikatorOptions.filter(opt => {
                    if (!opt.value) return true;
                    return opt.type === type;
                });

                indikatorChoices.clearChoices();
                indikatorChoices.setChoices(filteredOptions, 'value', 'label', true);

                if (type === 'b') {
                    const targetB = originalIndikatorOptions.find(opt => opt.type === 'b');

                    if (targetB) {
                        indikatorChoices.setChoiceByValue(targetB.value);
                    }

                    indikatorChoices.disable();
                    $('#btnTambahIndikator').hide();
                    $(indWrapper).removeClass('d-none');
                    $('#nama').addClass('d-none').val('');

                    $('#target').val(25).prop('readonly', true);
                    modeTambahIndikator = false;
                } else {
                    indikatorChoices.enable();
                    indikatorChoices.setChoiceByValue('');

                    $('#btnTambahIndikator').show();
                    $('#target').val('').prop('readonly', false);
                }
            });

            $('#type').trigger('change');

            // Edit JS
            const picEditChoices = new Choices('#edit_pic', choicesConfig);
            const userEditChoices = new Choices('#edit_user_id', choicesConfig);
            const indikatorEditChoices = new Choices('#edit_indikator', choicesConfig);

            const picEditWrapper = picEditChoices.containerOuter.element;
            const userEditWrapper = userEditChoices.containerOuter.element;
            const indikatorEditWrapper = indikatorEditChoices.containerOuter.element;

            $(userEditWrapper).addClass('d-none');

            // Get edit data
            let globalIndikator = null;

            $('.btnEdit').click(function () {

                let id = $(this).data('id');
                let pic = $(this).data('pic');
                let type = $(this).data('type');
                let indikator = $(this).data('indikator');
                let target = $(this).data('target');
                let bulan = $(this).data('bulan');

                globalIndikator = indikator.toString();

                // $('#edit_pic').val(pic).trigger('change');
                // $('#edit_indikator').val(indikator).trigger('change');
                picEditChoices.setChoiceByValue(pic.toString());
                indikatorEditChoices.setChoiceByValue(indikator.toString());
                $('#type_edit').val(type).trigger('change');
                $('#edit_target').val(target);
                $('#edit_bulan').val(bulan);

                let url = "{{ route('indikator.update', ':id') }}";
                url = url.replace(':id', id);

                $('#formEdit').attr('action', url);

                $('#modalEditIndikator').modal('show');

            });

            // Tambah PIC form update
            let modeTambahPICEdit = false;
            $('#btnTambahPic_edit').click(function () {
                if (!modeTambahPICEdit) {
                    picEditChoices.removeActiveItems();

                    $(picEditWrapper).addClass('d-none');
                    $(userEditWrapper).removeClass('d-none');

                    $(this).text('x').remove('btn-outline-info').addClass('btn-outline-danger');
                    modeTambahPICEdit = true;
                } else {
                    userEditChoices.removeActiveItems();

                    $(picEditWrapper).removeClass('d-none');
                    $(userEditWrapper).addClass('d-none');

                    $(this).text('+').removeClass('btn-outline-danger').addClass('btn-outline-info');
                    modeTambahPICEdit = false;
                }
            });

            // Tambah Indikator form update
            let modeTambahIndikatorEdit = false;

            const inputEditNama = $('#nama_edit');
            $('#btnTambahIndikator_edit').click(function () {
                if (!modeTambahIndikatorEdit) {
                    indikatorEditChoices.removeActiveItems();

                    $(indikatorEditWrapper).addclass('d-none');
                    inputEditNama.removeClass('d-none').focus();

                    $(this).text('x').removeClass('btn-outline-info').addClass('btn-outline-danger');
                    modeTambahIndikatorEdit = true;
                } else {
                    inputEditNama.val('').addClass('d-none');

                    $(indikatorEditWrapper).removeClass('d-none');

                    $(this).text('+').removeClass('btn-outline-danger').addClass('btn-outline-info');
                    modeTambahIndikatorEdit = false;
                }
            });

            // Logic Type Indikator form update
            $('#type_edit').on('change', function () {
                let type = $(this).val();
                const indikatorEditWrapper = indikatorEditChoices.containerOuter.element;

                const filteredOptions = originalIndikatorOptions.filter(opt => {
                    if (!opt.value) return true;
                    return opt.type === type;
                });

                indikatorEditChoices.clearChoices();
                indikatorEditChoices.setChoices(filteredOptions, 'value', 'label', true);

                if (type === 'b') {
                    const targetB = originalIndikatorOptions.find(opt => opt.type === 'b');

                    if (targetB) {
                        indikatorEditChoices.setChoiceByValue(targetB.value);
                    }

                    indikatorEditChoices.disable();
                    $('#btnTambahIndikator_edit').hide();
                    $(indikatorEditWrapper).removeClass('d-none');
                    $('#nama_edit').addClass('d-none').val('');

                    $('#edit_target').val(25).prop('');
                    modeTambahIndikatorEdit = false;
                } else {
                    indikatorEditChoices.enable();
                    indikatorEditChoices.setChoiceByValue(globalIndikator);

                    $('#btnTambahIndikator_edit').show();
                    $('#edit_target').val('').prop('readonly', false);
                }

                if (type === 'b') {
                    $('#btnTambahIndikator_edit').hide();
                    $('#nama_edit').hide();
                } else {
                    $('#btnTambahIndikator_edit').show();
                    $('#nama_edit').show();
                }
            });

            $('#type_edit').trigger('change');
        });

    </script>

    <script src="{{ asset('assets/libs/prismjs/prism.js') }}"></script>
    <script src="{{ asset('assets/libs/sortablejs/Sortable.min.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/ui/modal.init.js') }}"></script>

    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>

    <script src="{{ asset('assets/js/table/datatable.init.js') }}"></script>
    <!--App js-->
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
@endsection