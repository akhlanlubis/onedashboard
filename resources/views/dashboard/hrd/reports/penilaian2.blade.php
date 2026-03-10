@extends('dashboard.partials.layouts.master')

@section('title', 'Daftar Penilaian')
@section('title-sub', 'List')
@section('pagetitle', 'HRD')

@section('css')
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.bootstrap5.min.css">
@endsection


@section('content')

<div id="layout-wrapper">

<div class="row">
<div class="col-12">

<div class="card">

<div class="card-header d-flex align-items-center">
<h5 class="card-title flex-grow-1">
Daftar Penilaian Karyawan PT. Farika Riau Perkasa Bulan {{ $bulan }}
</h5>
</div>

<div class="card-body">

<div class="table-responsive">

<table id="buttons-datatables" class="table table-bordered table-striped">

<thead class="table-light">
<tr>
<th>#</th>
<th>NIK</th>
<th>Nama Supir</th>
<th>Lokasi</th>
<th>KPI</th>
<th>Target</th>
<th>Realisasi</th>
<th>Formula</th>
<th>Score</th>
<th>Bobot</th>
<th>Total Score</th>
<th>Verifikator</th>
</tr>
</thead>

<tbody>

<!-- DRIVER 1 -->

<tr data-order="1">
<td>1</td>
<td>123</td>
<td>JULIADI SAPUTRA</td>
<td>Kubang</td>
<td>% ritasi</td>
<td>28.875%</td>
<td>27.08%</td>
<td>Realisasi/target</td>
<td>97.78%</td>
<td>90%</td>
<td>84.41%</td>
<td>Laporan ritasi</td>
</tr>

<tr data-order="1">
<td></td>
<td></td>
<td></td>
<td></td>
<td>Jumlah Hari Masuk</td>
<td>25</td>
<td>26</td>
<td>Realisasi/target</td>
<td>104.00%</td>
<td>10%</td>
<td>10.40%</td>
<td>Absensi</td>
</tr>

<tr class="table-warning fw-bold" data-order="1">
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td>Total</td>
<td>100.00%</td>
<td></td>
<td>94.81%</td>
<td>A</td>
</tr>


<!-- DRIVER 2 -->

<tr data-order="2">
<td>2</td>
<td>456</td>
<td>SAPUTRA BAHAR</td>
<td>Kubang</td>
<td>% ritasi</td>
<td>28.875%</td>
<td>25.96%</td>
<td>Realisasi/target</td>
<td>89.90%</td>
<td>90%</td>
<td>80.91%</td>
<td>Laporan ritasi</td>
</tr>

<tr data-order="2">
<td></td>
<td></td>
<td></td>
<td></td>
<td>Jumlah Hari Masuk</td>
<td>25</td>
<td>30</td>
<td>Realisasi/target</td>
<td>118.00%</td>
<td>10%</td>
<td>12.00%</td>
<td>Absensi</td>
</tr>

<tr class="table-warning fw-bold" data-order="2">
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td>Total</td>
<td>100.00%</td>
<td></td>
<td>92.91%</td>
<td>A</td>
</tr>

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


<script>

$(document).ready(function(){

$('#buttons-datatables').DataTable({

ordering:false,
pageLength:10

});

});

</script>

@endsection