<!DOCTYPE html>
<html lang="en">

<meta charset="utf-8" />
<title>@yield('title', ' | PT. Farika Riau Perkasa')</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta content="PT. Farika Riau Perkasa" name="description" />
<meta content="Pixeleyez" name="author" />

<!-- layout setup -->
<script type="module" src="{{ asset('assets/js/layout-setup.js') }}"></script>

<!-- App favicon -->
<link rel="shortcut icon" href="{{ asset('assets/images/logo.png') }}">

@yield('css')
@include('dashboard.partials.head-css')

<body>

    @include('dashboard.partials.header')
    @include('dashboard.partials.sidebar')
    @include('dashboard.partials.horizontal')

    <main class="app-wrapper">
        <div class="container-fluid">

            @include('dashboard.partials.page-title')

            {{-- @yield('content') --}}
            <div id="content">
                @yield('content')
            </div>


            @include('dashboard.partials.switcher')
            @include('dashboard.partials.scroll-to-top')
            @include('dashboard.partials.footer')

            @include('dashboard.partials.vendor-scripts')

            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

            @yield('js')

            <script>
                $(document).ready(function() {
                    // ✅ Setup agar Laravel tahu request ini AJAX
                    $.ajaxSetup({
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    // ✅ Klik menu AJAX
                    $(document).on('click', '.ajax-link', function(e) {
                        e.preventDefault();
                        let url = $(this).attr('href');

                        // 🔹 Hapus class active dari semua link di sidebar
                        $('.ajax-link').removeClass('active');
                        $('.pe-slide').removeClass('menu-open');

                        // 🔹 Tambahkan class active ke link yang diklik
                        $(this).addClass('active');
                        $(this).closest('.pe-slide').addClass('menu-open'); // kalau punya parent

                        // 🔹 Muat hanya konten utama via AJAX
                        $.ajax({
                            url: url,
                            type: 'GET',
                            success: function(data) {
                                $('#content').html(data); // Ganti isi konten
                                history.pushState(null, '', url); // Ubah URL tanpa reload
                            },
                            error: function(xhr) {
                                console.error(xhr.responseText);
                                alert('Gagal memuat konten.');
                            }
                        });
                    });

                    // ✅ Saat halaman di-refresh, tandai menu sesuai URL aktif
                    function setActiveMenu() {
                        let currentUrl = window.location.pathname;
                        $('.ajax-link').each(function() {
                            let linkUrl = $(this).attr('href');
                            if (linkUrl === currentUrl) {
                                $('.ajax-link').removeClass('active');
                                $(this).addClass('active');
                                $(this).closest('.pe-slide').addClass('menu-open'); // buka parent kalau ada
                            }
                        });
                    }

                    // Jalankan saat pertama kali
                    setActiveMenu();

                    // ✅ Tangani navigasi browser (Back/Forward)
                    window.onpopstate = function() {
                        $.ajax({
                            url: window.location.href,
                            type: 'GET',
                            success: function(data) {
                                $('#content').html(data);
                                setActiveMenu(); // update menu active
                            }
                        });
                    };
                });
            </script>

</body>

</html>
