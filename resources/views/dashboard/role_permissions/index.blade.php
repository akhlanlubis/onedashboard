@extends('dashboard.partials.layouts.master')

@section('title', 'Divisi')
@section('title-sub', 'Divisi')
@section('pagetitle', 'Divisi')

@section('content')
    <form action="{{ route('role_permissions.store') }}" method="POST">
        @csrf

        <div class="card shadow-sm p-4">
            <h4 class="mb-3">Pengaturan Role & Permissions</h4>

            <div class="mb-3">
                <label class="form-label fw-bold">Pilih Role:</label>
                <select name="role_id" id="roleSelect" class="form-select">
                    <option value="">-- Pilih Role --</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>

            <div id="permissionsTable" class="mt-4" style="display:none;">
                @foreach ($menus as $menu)
                    <div class="mt-4">
                        <h5 class="fw-bold text-primary">{{ $menu->name }}</h5>
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr class="text-center">
                                    <th width="35%">Sub Menu</th>
                                    <th width="10%">Create</th>
                                    <th width="10%">Read</th>
                                    <th width="10%">Update</th>
                                    <th width="10%">Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($menu->subMenus as $sub)
                                    <tr>
                                        <td>{{ $sub->name }}</td>
                                        @foreach (['create', 'read', 'update', 'delete'] as $op)
                                            <td class="text-center">
                                                <input type="checkbox" name="permissions[{{ $sub->id }}][]"
                                                    value="{{ $op }}" class="form-check-input perm-checkbox"
                                                    data-sub="{{ $sub->id }}" data-op="{{ $op }}">
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endforeach

                <div class="text-end mt-3">
                    <button class="btn btn-primary px-4">Simpan Permissions</button>
                </div>
            </div>
        </div>
    </form>

    </main>
@endsection

@section('js')
    <script>
        document.getElementById('roleSelect').addEventListener('change', function() {
            const roleId = this.value;
            const table = document.getElementById('permissionsTable');

            if (!roleId) {
                table.style.display = 'none';
                return;
            }

            fetch(`/dashboard/role-permissions/${roleId}`)
                .then(res => res.json())
                .then(data => {
                    document.querySelectorAll('.perm-checkbox').forEach(cb => cb.checked = false);

                    data.forEach(p => {
                        if (p.can_create) document.querySelector(
                            `[data-sub="${p.sub_menu_id}"][data-op="create"]`).checked = true;
                        if (p.can_read) document.querySelector(
                            `[data-sub="${p.sub_menu_id}"][data-op="read"]`).checked = true;
                        if (p.can_update) document.querySelector(
                            `[data-sub="${p.sub_menu_id}"][data-op="update"]`).checked = true;
                        if (p.can_delete) document.querySelector(
                            `[data-sub="${p.sub_menu_id}"][data-op="delete"]`).checked = true;
                    });

                    table.style.display = 'block';
                })
                .catch(err => console.error('Gagal mengambil data permissions:', err));
        });
    </script>

    {{-- datatables & libs --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>

    <script src="{{ asset('assets/js/table/datatable.init.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
@endsection
