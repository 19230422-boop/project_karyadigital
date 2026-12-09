@extends('admin.layouts.app')

@section('title', 'Perhitungan SMART')
@section('page_title', 'Perhitungan SMART')

@section('content')
<style>
    .smart-heading { margin: 0 0 16px; color: #5a3825; font-size: 1.15rem; }
    .smart-card { background: #fff; border: 1px solid #efe3d8; border-radius: 12px; box-shadow: 0 5px 16px rgba(90,56,37,.07); margin-bottom: 20px; overflow: hidden; }
    .smart-card-title { margin: 0; padding: 12px 16px; color: #fff; background: #5a3825; font-size: .92rem; }
    .smart-card-body { padding: 16px; }
    .criteria-grid { display: grid; grid-template-columns: repeat(auto-fit,minmax(210px,1fr)); gap: 12px; }
    .criteria-item { padding: 13px; border: 1px solid #eadbcc; border-radius: 10px; background: #fdf8f3; }
    .criteria-item strong { display: block; color: #5a3825; margin-bottom: 5px; }
    .criteria-meta { color: #6b625b; font-size: .83rem; }
    .upload-row { display: flex; flex-wrap: wrap; align-items: end; gap: 10px; }
    .upload-field { flex: 1 1 320px; }
    .upload-field input { width: 100%; }
    .smart-button { display: inline-flex; align-items: center; gap: 7px; border: 0; border-radius: 8px; padding: 9px 14px; cursor: pointer; color: #fff; background: #5a3825; text-decoration: none; font-size: .85rem; font-weight: 600; }
    .smart-button:hover { background: #7a4f35; color: #fff; }
    .smart-button.light { color: #5a3825; background: #f3e7db; }
    .smart-button.danger { background: #a33b2f; }
    .data-note { color: #6b625b; font-size: .84rem; margin: 0 0 12px; }
    .smart-tabs { display: flex; gap: 6px; padding: 8px 12px 0; border-bottom: 1px solid #eadbcc; background: #fffaf5; }
    .smart-tab { margin-bottom: -1px; border: 1px solid transparent; border-radius: 9px 9px 0 0; padding: 10px 14px; color: #705b4b; background: transparent; cursor: pointer; font: inherit; font-size: .84rem; font-weight: 650; }
    .smart-tab:hover { color: #5a3825; background: #f5ece3; }
    .smart-tab[aria-selected="true"] { color: #5a3825; background: #fff; border-color: #eadbcc #eadbcc #fff; }
    .smart-tab:focus-visible { outline: 2px solid #c8a882; outline-offset: 2px; }
    .smart-tab-panel { padding: 14px; }
    .table-responsive { width: 100%; overflow-x: auto; overscroll-behavior-x: contain; border-radius: 8px; }
    .smart-table { width: 100%; min-width: 1120px; border-collapse: separate; border-spacing: 0; }
    .smart-table th { padding: 7px 8px; color: #fff; background: #7a4f35; font-size: .75rem; line-height: 1.3; text-align: center; white-space: nowrap; border-right: 1px solid rgba(255,255,255,.12); }
    .smart-table td { padding: 6px 8px; color: #43372f; font-size: .76rem; text-align: center; white-space: nowrap; border-right: 1px solid #f0e6dc; border-bottom: 1px solid #f0e6dc; }
    .smart-table tbody tr:nth-child(odd) td { background: #fff; }
    .smart-table tbody tr:nth-child(even) td { background: #fdf8f3; }
    .smart-table .sticky-no, .smart-table .sticky-name { position: sticky; z-index: 2; }
    .smart-table .sticky-no { left: 0; width: 46px; min-width: 46px; }
    .smart-table .sticky-name { left: 46px; width: 190px; min-width: 190px; max-width: 220px; text-align: left; white-space: normal; }
    .smart-table thead .sticky-no, .smart-table thead .sticky-name { z-index: 4; background: #7a4f35; }
    .smart-table tbody .sticky-no, .smart-table tbody .sticky-name { background: #fff; }
    .smart-table tbody tr:nth-child(even) .sticky-no, .smart-table tbody tr:nth-child(even) .sticky-name { background: #fdf8f3; }
    .smart-table th:last-child, .smart-table td:last-child { border-right: 0; }
    .result-shortcut { display: inline-flex; align-items: center; gap: 6px; margin: 0 0 14px; padding: 8px 12px; border-radius: 8px; color: #5a3825; background: #f3e7db; font-size: .83rem; font-weight: 650; text-decoration: none; }
    .result-shortcut:hover { color: #3b1f0e; background: #ead7c5; }
    .notice { margin-bottom: 14px; padding: 11px 14px; border-radius: 8px; font-size: .86rem; }
    .notice.success { color: #166534; background: #f0fdf4; border: 1px solid #bbf7d0; }
    .notice.error { color: #991b1b; background: #fef2f2; border: 1px solid #fecaca; }
    .empty-state { color: #766b64; padding: 4px 0; font-size: .88rem; }
    @media (max-width: 600px) { .smart-card-body { padding: 12px; } }
    @media print {
        .smart-tabs, .result-shortcut { display: none !important; }
        .smart-tab-panel[hidden] { display: block !important; }
        .table-responsive { overflow: visible !important; }
        .smart-table { min-width: 0; font-size: 7pt; }
        .smart-table th, .smart-table td { position: static !important; padding: 3px; font-size: 7pt; white-space: normal; }
    }
</style>

<h2 class="smart-heading"><i class="fa-solid fa-calculator"></i> Import & Perhitungan Metode SMART</h2>

@if(session('success'))
    <div class="notice success">
        {{ session('success') }}
        @if($import)
            <a href="{{ route('admin.perhitungan.hasil') }}" style="color:#166534;font-weight:700;">Lihat Hasil Akhir →</a>
        @endif
    </div>
@endif
@if(session('error'))
    <div class="notice error">{{ session('error') }}</div>
@endif
@if($errors->any())
    <div class="notice error">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<section class="smart-card">
    <h3 class="smart-card-title"><i class="fa-solid fa-scale-balanced"></i> Kriteria & Bobot Tetap</h3>
    <div class="smart-card-body">
        <div class="criteria-grid">
            @foreach($criteria as $code => $criterion)
                <div class="criteria-item">
                    <strong>{{ $code }} — {{ $criterion['name'] }}</strong>
                    <div class="criteria-meta">Bobot {{ number_format($criterion['weight'] * 100, 0) }}% · {{ $criterion['type'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="smart-card">
    <h3 class="smart-card-title"><i class="fa-solid fa-file-import"></i> Upload Data Responden</h3>
    <div class="smart-card-body">
        <p class="data-note">Gunakan sheet pertama dengan header pada baris pertama dan 13 kolom sesuai template. Jika workbook memiliki sheet <strong>Perhitungan nilai akhir</strong>, rincian utilitas dan nilai akhir diambil dari sheet tersebut. Data upload baru menggantikan dataset SMART saat ini.</p>
        <div class="upload-row">
            <form class="upload-field" action="{{ route('admin.perhitungan.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <label for="smart-file">File Excel (.xlsx atau .xls)</label>
                <input id="smart-file" type="file" name="file" accept=".xlsx,.xls" required>
                <div style="margin-top: 12px;">
                    <button class="smart-button" type="submit"><i class="fa-solid fa-upload"></i> Upload & Hitung</button>
                </div>
            </form>
            <a class="smart-button light" href="{{ route('admin.perhitungan.template') }}"><i class="fa-solid fa-download"></i> Download Template Excel</a>
            <form action="{{ route('admin.perhitungan.reset') }}" method="POST" onsubmit="return confirm('Hapus seluruh dataset perhitungan SMART saat ini?')">
                @csrf
                @method('DELETE')
                <button class="smart-button danger" type="submit"><i class="fa-solid fa-rotate-left"></i> Reset Data</button>
            </form>
        </div>
    </div>
</section>

@if($import)
    <p class="data-note">Dataset: <strong>{{ $import->filename }}</strong> · {{ $import->respondent_count }} responden · diimpor {{ $import->created_at->format('d/m/Y H:i') }}</p>

    <div class="smart-card">
        <div class="smart-tabs" role="tablist" aria-label="Rincian perhitungan SMART">
            <button id="smart-tab-converted" class="smart-tab" type="button" role="tab"
                    aria-controls="smart-panel-converted" aria-selected="true" tabindex="0">
                Data Konversi Angka ({{ $import->respondent_count }})
            </button>
            <button id="smart-tab-utility" class="smart-tab" type="button" role="tab"
                    aria-controls="smart-panel-utility" aria-selected="false" tabindex="-1">
                Utilitas & Nilai Akhir
            </button>
        </div>

        <section id="smart-panel-converted" class="smart-tab-panel" role="tabpanel"
                 aria-labelledby="smart-tab-converted">
            <div class="table-responsive">
                <table class="smart-table">
                    <thead>
                        <tr>
                            <th class="sticky-no" rowspan="2">No.</th>
                            <th class="sticky-name" rowspan="2">Nama Responden</th>
                            @foreach($alternatives as $code => $name)
                                <th colspan="4">{{ $code }} — {{ $name }}</th>
                            @endforeach
                        </tr>
                        <tr>
                            @foreach($alternatives as $name)
                                @foreach(array_keys($criteria) as $criterionCode)
                                    <th>{{ $criterionCode }}</th>
                                @endforeach
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($import->responses as $index => $response)
                            <tr>
                                <td class="sticky-no">{{ $index + 1 }}</td>
                                <td class="sticky-name">{{ $response->respondent_name }}</td>
                                @foreach($alternatives as $code => $name)
                                    @foreach(array_keys($criteria) as $criterionCode)
                                        <td>{{ $response->ratings[$code][$criterionCode] }}</td>
                                    @endforeach
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section id="smart-panel-utility" class="smart-tab-panel" role="tabpanel"
                 aria-labelledby="smart-tab-utility" hidden>
            <div class="table-responsive">
                <table class="smart-table">
                    <thead>
                        <tr>
                            <th class="sticky-no" rowspan="2">No.</th>
                            <th class="sticky-name" rowspan="2">Nama Responden</th>
                            @foreach($alternatives as $code => $name)
                                <th colspan="5">{{ $code }} — {{ $name }}</th>
                            @endforeach
                        </tr>
                        <tr>
                            @foreach($alternatives as $name)
                                @foreach(array_keys($criteria) as $criterionCode)
                                    <th>U {{ $criterionCode }}</th>
                                @endforeach
                                <th>Skor U</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($import->responses as $index => $response)
                            <tr>
                                <td class="sticky-no">{{ $index + 1 }}</td>
                                <td class="sticky-name">{{ $response->respondent_name }}</td>
                                @foreach($alternatives as $code => $name)
                                    @foreach(array_keys($criteria) as $criterionCode)
                                        <td>{{ number_format($response->utilities[$code][$criterionCode], 4) }}</td>
                                    @endforeach
                                    <td><strong>{{ number_format($response->scores[$code], 4) }}</strong></td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@else
    <div class="empty-state">Belum ada data. Unggah file Excel untuk memulai perhitungan SMART.</div>
@endif
@endsection

@section('scripts')
<script>
    (() => {
        const tablist = document.querySelector('[aria-label="Rincian perhitungan SMART"]');
        if (!tablist) return;

        const tabs = Array.from(tablist.querySelectorAll('[role="tab"]'));

        function activateTab(activeTab, moveFocus) {
            tabs.forEach((tab) => {
                const isActive = tab === activeTab;
                tab.setAttribute('aria-selected', String(isActive));
                tab.tabIndex = isActive ? 0 : -1;
                document.getElementById(tab.getAttribute('aria-controls')).hidden = !isActive;
            });

            if (moveFocus) activeTab.focus();
        }

        tabs.forEach((tab, index) => {
            tab.addEventListener('click', () => activateTab(tab, false));
            tab.addEventListener('keydown', (event) => {
                let nextIndex = index;
                if (event.key === 'ArrowRight') nextIndex = (index + 1) % tabs.length;
                else if (event.key === 'ArrowLeft') nextIndex = (index - 1 + tabs.length) % tabs.length;
                else if (event.key === 'Home') nextIndex = 0;
                else if (event.key === 'End') nextIndex = tabs.length - 1;
                else return;

                event.preventDefault();
                activateTab(tabs[nextIndex], true);
            });
        });
    })();
</script>
@endsection
