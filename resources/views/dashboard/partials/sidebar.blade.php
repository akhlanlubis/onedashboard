{{-- <aside class="pe-app-sidebar" id="sidebar">
    <div class="pe-app-sidebar-logo px-6 d-flex align-items-center position-relative">
        <!--begin::Brand Image-->
        <a href="{{ route('dashboard.admin') }}" class="fs-18 fw-semibold">
            <img height="50" class="pe-app-sidebar-logo-default d-none" alt="Logo"
                src="{{ asset('assets/images/logo-pc.png') }}">
            <img height="50" class="pe-app-sidebar-logo-light d-none" alt="Logo"
                src="{{ asset('assets/images/logo-pc.png') }}">
            <img height="30" class="pe-app-sidebar-logo-minimize d-none" alt="Logo"
                src="{{ asset('assets/images/logo-mobile.png') }}">
            <img height="30" class="pe-app-sidebar-logo-minimize-light d-none" alt="Logo"
                src="{{ asset('assets/images/logo-mobile.png') }}">
            <!-- FabKin -->
        </a>
        <!--end::Brand Image-->
    </div>

    <nav class="pe-app-sidebar-menu nav nav-pills" data-simplebar id="sidebar-simplebar">
        <ul class="pe-main-menu list-unstyled">
            @foreach ($menus as $menu)
                <li class="pe-menu-title">
                    {{ $menu->name }}
                </li>

                @if ($menu->subMenus?->count() > 0)
                    @foreach ($menu->subMenus as $sub)
                        <li class="pe-slide pe-has-sub">
                            <a href="{{ url($sub->url) }}"
                                class="pe-nav-link {{ request()->is(ltrim($sub->url, '/').'*') ? 'active' : '' }} ajax-link">
                                <i class="{{ $sub->icon }} pe-nav-icon"></i>
                                <span class="pe-nav-content">{{ $sub->name }}</span>
                            </a>
                        </li>
                    @endforeach
                @endif
            @endforeach

        </ul>
    </nav>
</aside> --}}


{{-- Old --}}

<aside class="pe-app-sidebar" id="sidebar">
    <div class="pe-app-sidebar-logo px-6 d-flex align-items-center position-relative">
        <!--begin::Brand Image-->
        <a href="{{ route('dashboard.admin') }}" class="fs-18 fw-semibold">
            <img height="50" class="pe-app-sidebar-logo-default d-none" alt="Logo"
                src="{{ asset('assets/images/logo-pc.png') }}">
            <img height="50" class="pe-app-sidebar-logo-light d-none" alt="Logo"
                src="{{ asset('assets/images/logo-pc.png') }}">
            <img height="30" class="pe-app-sidebar-logo-minimize d-none" alt="Logo"
                src="{{ asset('assets/images/logo-mobile.png') }}">
            <img height="30" class="pe-app-sidebar-logo-minimize-light d-none" alt="Logo"
                src="{{ asset('assets/images/logo-mobile.png') }}">
            <!-- FabKin -->
        </a>
        <!--end::Brand Image-->
    </div>
    <nav class="pe-app-sidebar-menu nav nav-pills" data-simplebar id="sidebar-simplebar">
        <ul class="pe-main-menu list-unstyled">
            @if (Auth::user()->role_id === 1)
                <li class="pe-menu-title">
                    Master Data
                </li>

                <li class="pe-slide pe-has-sub">
                    <a href="{{ route('index.company') }}" {{-- class="pe-nav-link {{ Request::routeIs('index.company') ? 'active' : '' }} ajax-link"> --}}
                        class="pe-nav-link {{ Request::routeIs('index.company') ? 'active' : '' }}">
                        <i class="bi bi-buildings pe-nav-icon"></i>
                        <span class="pe-nav-content">Company</span>
                    </a>
                </li>

                <li class="pe-slide pe-has-sub">
                    <a href="{{ route('division.index') }}"
                        class="pe-nav-link {{ Request::is('division*') ? 'active' : '' }}">
                        <i class="bi bi-building pe-nav-icon"></i>
                        <span class="pe-nav-content">Division</span>
                    </a>
                </li>

                <li class="pe-slide pe-has-sub">
                    <a href="{{ route('department.index') }}"
                        class="pe-nav-link {{ Request::is('department*') ? 'active' : '' }}">
                        <i class="bi bi-building-add pe-nav-icon"></i>
                        <span class="pe-nav-content">Department</span>
                    </a>
                </li>

                <li class="pe-slide pe-has-sub">
                    <a href="{{ route('position.index') }}"
                        class="pe-nav-link {{ Request::is('position*') ? 'active' : '' }}">
                        <i class="bi bi-journal-bookmark pe-nav-icon"></i>
                        <span class="pe-nav-content">Position</span>
                    </a>
                </li>
            @endif

            {{-- WLA --}}
            @php
                $divisionId = Auth::user()->employee->division_id;

                $topLeader = \App\Models\User::whereHas('employee', function ($q) use ($divisionId) {
                    $q->where('division_id', $divisionId)->where('AKTIF', 'Y')->where('BKNKARYAWAN', 'N');
                })
                    ->whereHas('role')
                    ->with('role')
                    ->get()
                    ->sortBy(fn($u) => $u->role->level)
                    ->first();
            @endphp

            @if (Auth::user()->role_id === 6 ||
                    (Auth::user()->role_id === 3 && Str::contains(Auth::user()->employee?->position?->name, 'HRD')) ||
                    (Auth::user()->role_id === 4 && Str::contains(Auth::user()->employee?->position?->name, 'HRD')))
                <li class="pe-menu-title">
                    Master Data
                </li>

                <li class="pe-slide pe-has-sub">
                    <a href="{{ route('wla.index', encrypt(Auth::user()->nik)) }}"
                        class="pe-nav-link {{ Request::routeIs('wla.index') ? 'active' : '' }}">
                        <i class="bi bi-archive pe-nav-icon"></i>
                        <span class="pe-nav-content">Master WLA</span>
                    </a>
                </li>
            @endif
            {{-- End WLA --}}


            <li class="pe-menu-title">
                Applications
            </li>

            <li class="pe-slide pe-has-sub">
                <a href="{{ route('vote.index') }}" class="pe-nav-link">
                    <i class="bi bi-hand-thumbs-up"></i>
                    <span class="pe-nav-content">Voting</span>
                </a>
            </li>


            <li class="pe-slide pe-has-sub">
                <a href="{{ route('ticketing.index') }}" class="pe-nav-link">
                    <i class="bi bi-receipt pe-nav-icon"></i>
                    <span class="pe-nav-content">Ticketing</span>
                </a>
            </li>



            <li class="pe-slide pe-has-sub">
                <a href="{{ route('leave_request.index') }}" class="pe-nav-link">
                    <i class="bi bi-calendar-check pe-nav-icon"></i>
                    <span class="pe-nav-content">Pengajuan Cuti</span>
                </a>
            </li>

            <li class="pe-slide pe-has-sub">
                <a href="{{ route('resignation_request.index') }}" class="pe-nav-link">
                    <i class="bi bi-door-open pe-nav-icon"></i>
                    <span class="pe-nav-content">Pengajuan Resign</span>
                </a>
            </li>

            <li class="pe-slide pe-has-sub">
                <a href="{{ route('assessment.index', encrypt(Auth::user()->nik)) }}" class="pe-nav-link">
                    <i class="bi bi-star pe-nav-icon"></i>
                    <span class="pe-nav-content">Penilaian Staff</span>
                </a>
            </li>

            {{-- Yang memiliki bawahan --}}

            @php
                $employee = app\Models\Employee::where('PENILAI_1', Auth::user()->nik)->get();
            @endphp

            @if ($employee->count() > 0)
                <li class="pe-slide pe-has-sub">
                    <a href="{{ route('list_leave_requests') }}" class="pe-nav-link">
                        <i class="bi bi-door-open pe-nav-icon"></i>
                        <span class="pe-nav-content">Daftar Pengajuan Cuti</span>
                    </a>
                </li>

                <li class="pe-slide pe-has-sub">
                    <a href="{{ route('task_assessment.index', encrypt(Auth::user()->nik)) }}" class="pe-nav-link">
                        <i class="bi bi-pen pe-nav-icon"></i>
                        <span class="pe-nav-content">Penilaian Tugas</span>
                    </a>
                </li>

                <li class="pe-slide pe-has-sub">
                    <a href="/dashboard/employee_requests" class="pe-nav-link">
                        <i class="bi bi-people pe-nav-icon"></i>
                        <span class="pe-nav-content">Pengajuan Rekrutmen</span>
                    </a>
                </li>
            @endif
            {{-- End --}}

            @php
                $roleName = Auth::user()->role->name;
                $parts = explode(' ', trim($roleName));
                $firstPart = strtolower($parts[0]);
            @endphp

            @if (
                (Str::contains(strtolower($roleName), 'kadept') || Str::contains(strtolower($roleName), 'kadiv')) &&
                    strtolower($roleName) != 'kadiv hr')
                <li class="pe-slide pe-has-sub">
                    <a href="/dashboardd/employee_requests/{{ $firstPart }}/{{ Auth::user()->role->name }}"
                        class="pe-nav-link">
                        <i class="bi bi-people pe-nav-icon"></i>
                        <span class="pe-nav-content">Daftar Pengajuan</span>
                    </a>
                </li>
            @elseif (Auth::user()->role->name == 'Kadiv HR')
                <li class="pe-slide pe-has-sub">
                    <a href="/dashboardd/employee_requests/kadiv_hr" class="pe-nav-link">
                        <i class="bi bi-people pe-nav-icon"></i>
                        <span class="pe-nav-content">Daftar Pengajuan</span>
                    </a>
                </li>
            @elseif (Auth::user()->role->name == 'Direktur Utama')
                <li class="pe-slide pe-has-sub">
                    <a href="/dashboardd/employee_requests/dirut" class="pe-nav-link">
                        <i class="bi bi-people pe-nav-icon"></i>
                        <span class="pe-nav-content">Daftar Pengajuan</span>
                    </a>
                </li>
            @elseif (in_array(Auth::user()->role->name, ['Kadiv HR', 'Staff HR']))
                <li class="pe-slide pe-has-sub">
                    <a href="/dashboard/job_applications" class="pe-nav-link">
                        <i class="bi bi-people pe-nav-icon"></i>
                        <span class="pe-nav-content">Posting Lowongan Kerja</span>
                    </a>
                </li>
            @endif

            @auth
                @if (Auth::user()->role_id === 6 ||
                        (Auth::user()->role_id === 3 && Str::contains(Auth::user()->employee?->position?->name, 'HRD')) ||
                        (Auth::user()->role_id === 4 && Str::contains(Auth::user()->employee?->position?->name, 'HRD')))
                    <li class="pe-menu-title">
                        HRD
                    </li>

                    <li class="pe-slide pe-has-sub">
                        <a href="{{ route('workorder.index') }}" class="pe-nav-link {{ Request::routeIs('workorder.index') ? 'active' : '' }}">
                            <i class="bi bi-clipboard-check pe-nav-icon"></i>
                            <span class="pe-nav-content">Surat Perintah Kerja</span>
                        </a>
                    </li>

                    <li class="pe-slide pe-has-sub">
                        <a href="{{ route('employee_management.index') }}"
                            class="pe-nav-link {{ Request::routeIs('employee_management.index') ? 'active' : '' }}">
                            <i class="bi bi-people pe-nav-icon"></i>
                            <span class="pe-nav-content">Employee Management</span>
                        </a>
                    </li>

                    <li class="pe-slide pe-has-sub">
                        <a href="{{ route('index.hrd') }}"
                            class="pe-nav-link {{ Request::routeIs('index.hrd') ? 'active' : '' }}">
                            <i class="bi-person-plus pe-nav-icon"></i>
                            <span class="pe-nav-content">Recruitment</span>
                        </a>
                    </li>

                    <li class="pe-slide pe-has-sub">
                        <a href="{{ route('attendance.index') }}"
                            class="{{ Request::routeIs('attendance.index') ? 'active' : '' }} pe-nav-link">
                            <i class="bi bi-alarm pe-nav-icon"></i>
                            <span class="pe-nav-content">Attendance Management</span>
                        </a>
                    </li>

                    <li class="pe-slide pe-has-sub">
                        <a href="{{ route('hrd.performance') }}"
                            class="{{ Request::routeIs('hrd.performance') ? 'active' : '' }} pe-nav-link">
                            <i class="bi bi-graph-up pe-nav-icon"></i>
                            <span class="pe-nav-content">Performance Management</span>
                        </a>
                    </li>

                    <li class="pe-slide pe-has-sub">
                        <a href="{{ route('leave_permission') }}" class="pe-nav-link">
                            <i class="bi bi-clock-history pe-nav-icon"></i>
                            <span class="pe-nav-content">Leave & Permission</span>
                        </a>
                    </li>

                    <li class="pe-slide pe-has-sub">
                        <a href="#" class="pe-nav-link">
                            <i class="bi bi-cash-stack pe-nav-icon"></i>
                            <span class="pe-nav-content">Payroll & Compensation</span>
                        </a>
                    </li>

                    <li class="pe-slide pe-has-sub">
                        <a href="{{ route('report') }}" class="pe-nav-link">
                            <i class="bi bi-folder2-open pe-nav-icon"></i>
                            <span class="pe-nav-content">Report</span>
                        </a>
                    </li>
                @elseif (Auth::user()->role_id === 1)
                    <li class="pe-slide pe-has-sub">
                        <a href="{{ route('index.hrd') }}"
                            class="pe-nav-link {{ Request::routeIs('index.hrd') ? 'active' : '' }}">
                            <i class="bi-person-plus pe-nav-icon"></i>
                            <span class="pe-nav-content">Recruitment</span>
                        </a>
                    </li>
                @endif
            @endauth
        </ul>
    </nav>
</aside>
