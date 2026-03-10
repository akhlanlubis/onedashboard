<table border="1">
    <thead>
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
        @foreach ($data as $key => $row)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $row->nik }}</td>
                <td>{{ $row->nama }}</td>
                <td>{{ $row->lokasi }}</td>
                <td>{{ $row->kpi }}</td>
                <td>{{ $row->target }}</td>
                <td>{{ $row->realisasi }}</td>
                <td>{{ $row->formula }}</td>
                <td>{{ $row->score }}</td>
                <td>{{ $row->bobot }}</td>
                <td>{{ $row->total_score }}</td>
                <td>{{ $row->verifikator }}</td>
            </tr>
        @endforeach
    </tbody>
</table>