@extends('dashboard.partials.layouts.master')

@section('title', 'Calon Kandidat')

@section('title-sub', 'Pages')
@section('pagetitle', 'Calon Kandidat')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
@endsection

@section('content')

{{-- @dd($data[0]->foto) --}}

<img src="{{ $data->foto }}" width="50">


</main>
@endsection

@section('js')
    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/profile-setting.init.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
@endsection
