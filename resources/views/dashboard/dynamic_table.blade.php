@extends('dashboard.partials.layouts.master')

@section('title', ucfirst($table))
@section('pagetitle', 'Table: ' . ucfirst($table))

@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="mb-0 text-capitalize">{{ str_replace('_', ' ', $table) }}</h4>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    @foreach ($columns as $col)
                        <th>{{ ucfirst(str_replace('_', ' ', $col)) }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $row)
                    <tr>
                        @foreach ($columns as $col)
                            <td>{{ $row->$col }}</td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($columns) }}" class="text-center">No data available</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
