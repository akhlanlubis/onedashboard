@extends('dashboard.partials.layouts.master')

@section('title', 'Pengajuan Cuti')

@section('title-sub', 'Pages')
@section('pagetitle', 'Pengajuan Cuti')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
@endsection

@section('content')

    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center gap-3">
                        <h5 class="card-title mb-0 flex-grow-1">Daftar Calon Pegawai PT. Farika Riau Perkasa</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-6">
                            <ul class="nav nav-pills" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="profile-tab" data-bs-toggle="tab"
                                        data-bs-target="#profile-tab-pane" type="button" role="tab"
                                        aria-controls="profile-tab-pane" aria-selected="false">Buat Pengajuan Cuti</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="information-tab" data-bs-toggle="tab"
                                        data-bs-target="#information-tab-pane" type="button" role="tab"
                                        aria-controls="information-tab-pane" aria-selected="true">Buat Pengajuan
                                        Sakit</button>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="profile-tab-pane" role="tabpanel"
                                aria-labelledby="profile-tab" tabindex="0">
                                <div class="card shadow-sm rounded-3">
                                    <div class="card-body">

                                        <form action="{{ route('leave_request.store') }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf

                                            {{-- User --}}
                                            <input type="hidden" name="user_id" value="{{ Auth::id() }}">

                                            {{-- Start Date --}}
                                            <div class="mb-3">
                                                <label class="form-label">Start Date <span
                                                        class="text-danger">*</span></label>
                                                <input type="date" name="start_date"
                                                    class="form-control @error('start_date') is-invalid @enderror"
                                                    value="{{ old('start_date') }}">
                                                @error('start_date')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- End Date --}}
                                            <div class="mb-3">
                                                <label class="form-label">End Date <span
                                                        class="text-danger">*</span></label>
                                                <input type="date" name="end_date"
                                                    class="form-control @error('end_date') is-invalid @enderror"
                                                    value="{{ old('end_date') }}">
                                                @error('end_date')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- Type --}}
                                            <div class="mb-3">
                                                <label class="form-label">Leave Type <span
                                                        class="text-danger">*</span></label>
                                                <select name="type"
                                                    class="form-select choices @error('type') is-invalid @enderror">
                                                    <option value="">-- Select Leave Type --</option>
                                                    <option value="annual" {{ old('type') == 'annual' ? 'selected' : '' }}>
                                                        Annual Leave
                                                    </option>
                                                    <option value="maternity"
                                                        {{ old('type') == 'maternity' ? 'selected' : '' }}>
                                                        Maternity Leave
                                                    </option>
                                                </select>
                                                @error('type')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- Reason --}}
                                            <div class="mb-3">
                                                <label class="form-label">Reason</label>
                                                <textarea name="reason" rows="4" class="form-control @error('reason') is-invalid @enderror"
                                                    placeholder="Describe your leave reason (optional)...">{{ old('reason') }}</textarea>
                                                @error('reason')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- Attachment --}}
                                            {{-- <div class="mb-3">
                                                <label class="form-label">Attachment (Optional)</label>
                                                <input type="file" name="attachment"
                                                    class="form-control @error('attachment') is-invalid @enderror"
                                                    accept=".jpg,.jpeg,.png,.pdf">
                                                <small class="text-muted">Upload doctor’s letter, emergency proof, etc.</small>
                                                @error('attachment')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div> --}}

                                            {{-- Delegasi Tugas --}}
                                            <div class="card mt-4 border">
                                                <div
                                                    class="card-header bg-light d-flex justify-content-between align-items-center">
                                                    <h6 class="mb-0">Delegasi Tugas (Opsional)</h6>
                                                    <button type="button" class="btn btn-sm btn-outline-primary"
                                                        id="addTask">
                                                        <i class="bi bi-plus"></i> Tambah Tugas
                                                    </button>
                                                </div>

                                                <div class="card-body" id="taskContainer">

                                                    {{-- Task Item --}}
                                                    <div class="task-item border rounded p-3 mb-3">
                                                        <div class="row">

                                                            {{-- Delegated To --}}
                                                            <div class="col-md-4 mb-3">
                                                                <label class="form-label">Delegated To</label>
                                                                <select id="state-choice"
                                                                    name="delegations[0][delegated_to]" class="form-select">
                                                                    <option value="">-- Pilih User --</option>
                                                                    @foreach ($employees as $employee)
                                                                        <option value="{{ $employee->user->id }}">
                                                                            {{ $employee->user->name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>

                                                            {{-- Task Title --}}
                                                            <div class="col-md-4 mb-3">
                                                                <label class="form-label">Task Title</label>
                                                                <input type="text" name="delegations[0][task_title]"
                                                                    class="form-control"
                                                                    placeholder="Contoh: Approval Invoice">
                                                            </div>

                                                            {{-- Remove --}}
                                                            <div class="col-md-4 mb-3 d-flex align-items-end">
                                                                <button type="button"
                                                                    class="btn btn-outline-danger w-100 removeTask">
                                                                    <i class="bi bi-trash"></i> Hapus
                                                                </button>
                                                            </div>

                                                            {{-- Task Description --}}
                                                            <div class="col-12">
                                                                <label class="form-label">Task Description</label>
                                                                <textarea name="delegations[0][task_description]" rows="3" class="form-control"
                                                                    placeholder="Deskripsi tugas (opsional)..."></textarea>
                                                            </div>

                                                        </div>
                                                    </div>

                                                </div>
                                            </div>

                                            {{-- Buttons --}}
                                            <div class="d-flex justify-content-end mt-4">
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="bi bi-save"></i> Submit Leave Request
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="information-tab-pane" role="tabpanel"
                                aria-labelledby="information-tab" tabindex="0">
                                <div class="card shadow-sm rounded-3">
                                    <div class="card-body">

                                        <form action="{{ route('leave_request.store') }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf

                                            {{-- User --}}
                                            <input type="hidden" name="user_id" value="{{ Auth::id() }}">

                                            {{-- Start Date --}}
                                            <div class="mb-3">
                                                <label class="form-label">Start Date <span
                                                        class="text-danger">*</span></label>
                                                <input type="date" name="start_date"
                                                    class="form-control @error('start_date') is-invalid @enderror"
                                                    value="{{ old('start_date') }}">
                                                @error('start_date')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- End Date --}}
                                            <div class="mb-3">
                                                <label class="form-label">End Date <span
                                                        class="text-danger">*</span></label>
                                                <input type="date" name="end_date"
                                                    class="form-control @error('end_date') is-invalid @enderror"
                                                    value="{{ old('end_date') }}">
                                                @error('end_date')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- Type --}}
                                            <input type="hidden" name="type" value="sick">

                                            {{-- Reason --}}
                                            <div class="mb-3">
                                                <label class="form-label">Reason</label>
                                                <textarea name="reason" rows="4" class="form-control @error('reason') is-invalid @enderror"
                                                    placeholder="Describe your leave reason (optional)...">{{ old('reason') }}</textarea>
                                                @error('reason')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- Attachment --}}
                                            <div class="mb-3">
                                                <label class="form-label">Attachment (Optional)</label>
                                                <input type="file" name="attachment"
                                                    class="form-control @error('attachment') is-invalid @enderror"
                                                    accept=".jpg,.jpeg,.png,.pdf">
                                                <small class="text-muted">Upload doctor’s letter, emergency proof,
                                                    etc.</small>
                                                @error('attachment')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- Buttons --}}
                                            <div class="d-flex justify-content-end mt-4">
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="bi bi-save"></i> Submit Sick Request
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    </main>

@endsection

@section('js')
    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/profile-setting.init.js') }}"></script>
    <script>
        let taskIndex = 1;

        document.getElementById('addTask').addEventListener('click', function() {
            const container = document.getElementById('taskContainer');

            const html = `
                <div class="task-item border rounded p-3 mb-3">
                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Delegated To</label>
                            <select name="delegations[${taskIndex}][delegated_to]" class="form-select">
                                <option value="">-- Pilih User --</option>
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->user->id }}">
                                        {{ $employee->user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Task Title</label>
                            <input type="text"
                                name="delegations[${taskIndex}][task_title]"
                                class="form-control"
                                placeholder="Judul tugas">
                        </div>

                        <div class="col-md-4 mb-3 d-flex align-items-end">
                            <button type="button" class="btn btn-outline-danger w-100 removeTask">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Task Description</label>
                            <textarea
                                name="delegations[${taskIndex}][task_description]"
                                rows="3"
                                class="form-control"></textarea>
                        </div>

                    </div>
                </div>
            `;

            container.insertAdjacentHTML('beforeend', html);
            taskIndex++;
        });

        document.addEventListener('click', function(e) {
            if (e.target.closest('.removeTask')) {
                e.target.closest('.task-item').remove();
            }
        });
    </script>
@endsection
