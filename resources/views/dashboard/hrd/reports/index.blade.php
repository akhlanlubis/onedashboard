@extends('dashboard.partials.layouts.master')

@section('title', 'Report')

@section('title-sub', 'Report')
@section('pagetitle', 'Report')

@section('css')
    <style>
        .explorer-wrapper {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
        }

        .explorer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
            gap: 25px;
        }

        .folder-item {
            text-align: center;
            cursor: pointer;
            transition: .25s;
            width: 130px;
        }

        .folder-item:hover {
            transform: scale(1.06);
        }

        .folder-icon {
            width: 100%;
            height: 90px;
            background-image: url("https://cdn-icons-png.flaticon.com/512/716/716784.png");
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
            margin-bottom: 6px;
        }

        .folder-name {
            font-size: 14px;
            color: #000;
            font-weight: 500;
            word-break: break-word;
        }
    </style>
@endsection

@section('content')
    <div class="explorer-wrapper">
        <h2>Folders</h2>
        <div class="explorer-grid">
            <div class="folder-item">
                <div class="folder-icon"></div>
                <div class="folder-name">Karyawan Resign</div>
            </div>

            <div class="folder-item">
                <div class="folder-icon"></div>
                <div class="folder-name">Penilaian</div>
            </div>
            <div class="folder-item">
                <div class="folder-icon"></div>
                <div class="folder-name">Hasil Tes</div>
            </div>
            <div class="folder-item">
                <div class="folder-icon"></div>
                <div class="folder-name">Penilaian Kepala Produksi</div>
            </div>
            <div class="folder-item">
                <div class="folder-icon"></div>
                <div class="folder-name">Penilaian Quality Control</div>
            </div>
            <div class="folder-item">
                <div class="folder-icon"></div>
                <div class="folder-name">Penilaian Truck Mixer</div>
            </div>
            <div class="folder-item">
                <div class="folder-icon"></div>
                <div class="folder-name">Penilaian DT</div>
            </div>
            <div class="folder-item">
                <div class="folder-icon"></div>
                <div class="folder-name">Penilaian KT</div>
            </div>
        </div>
    </div>

    </main>
@endsection

@section('js')
    <script>
        document.querySelectorAll('.folder-item').forEach(item => {
            item.addEventListener('click', function () {
                let folderName = this.querySelector('.folder-name').textContent.trim();
                window.location.href = "/dashboard/hrd/reports/" + encodeURIComponent(folderName.toLowerCase().trim().replace(/[^\w\s-]/g, '').replace(/\s+/g, '_').replace(/-+/g, '_'));
            });
        });
    </script>
@endsection