<!DOCTYPE html>
<html lang="en">

<meta charset="utf-8" />
<title>@yield('title', ' | PT. Farika Riau Perkasa')</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
<meta content="PT. Farika Riau Perkasa" name="description" />
<meta content="Pixeleyez" name="author" />

<!-- layout setup -->
<script type="module" src="{{ asset('assets/js/layout-setup.js') }}"></script>

<!-- App favicon -->
{{-- <link rel="shortcut icon" href="{{ asset('assets/images/k_favicon_32x.png') }}"> --}}
<link rel="shortcut icon" href="{{ asset('compro/assets/img/logo.png') }}">

@yield('css')
@include('dashboard.partials.head-css')

<body>

    @include('dashboard.partials.header')
    @include('dashboard.partials.sidebar')

    <main class="app-wrapper">
        <div class="container-fluid">
            @include('dashboard.partials.page-title')

            @yield('content')

            @include('dashboard.partials.switcher')
            @include('dashboard.partials.scroll-to-top')
            @include('dashboard.partials.footer')

            @include('dashboard.partials.vendor-scripts')

            @yield('js')

</body>

</html>
