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
                <div class="folder-name">HR</div>
            </div>

            {{-- <div class="folder-item">
                <div class="folder-icon"></div>
                <div class="folder-name">2025</div>
            </div>

            <div class="folder-item">
                <div class="folder-icon"></div>
                <div class="folder-name">HRD</div>
            </div>

            <div class="folder-item">
                <div class="folder-icon"></div>
                <div class="folder-name">Fartrans</div>
            </div>

            <div class="folder-item">
                <div class="folder-icon"></div>
                <div class="folder-name">Amanah apk</div>
            </div> --}}
        </div>
    </div>

    </main>
@endsection

@section('js')
    <script>
        document.querySelectorAll('.folder-item').forEach(item => {
            item.addEventListener('click', function() {
                let folderName = this.querySelector('.folder-name').textContent.trim();
                window.location.href = "/dashboard/folder/" + encodeURIComponent(folderName.toLowerCase().trim().replace(/[^\w\s-]/g, '').replace(/\s+/g, '_').replace(/-+/g, '_'));
            });
        });
    </script>
@endsection