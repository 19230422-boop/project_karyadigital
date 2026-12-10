@extends('admin.layouts.app')

@section('title', 'Perhitungan SMART')
@section('page_title', 'Perhitungan SMART')

@section('content')
<style>
    .smart-page { --smart-brown: #5a3825; --smart-brown-light: #7a4f35; --smart-cream: #fdf8f3; --smart-border: #eadbcc; max-width: 1500px; margin: 0 auto; }
    .smart-page-header { display: flex; align-items: center; justify-content: space-between; gap: 18px; margin-bottom: 22px; }
    .smart-title-group { display: flex; align-items: center; gap: 14px; }
    .smart-title-icon { display: grid; width: 48px; height: 48px; flex: 0 0 48px; place-items: center; border: 1px solid #eadbcc; border-radius: 15px; color: var(--smart-brown); background: linear-gradient(145deg,#fff 0%,#f3e7db 100%); box-shadow: 0 5px 14px rgba(90,56,37,.08); font-size: 1.15rem; }
    .smart-eyebrow { margin: 0 0 3px; color: #9a7557; font-size: .7rem; font-weight: 750; letter-spacing: .12em; text-transform: uppercase; }
    .smart-heading { margin: 0; color: var(--smart-brown); font-size: clamp(1.2rem,2vw,1.55rem); line-height: 1.25; }
    .smart-subheading { margin: 5px 0 0; color: #766b64; font-size: .88rem; }
    .smart-card { margin-bottom: 20px; overflow: hidden; border: 1px solid #efe3d8; border-radius: 16px; background: #fff; box-shadow: 0 8px 24px rgba(90,56,37,.055); }
    .smart-card-title { display: flex; align-items: center; gap: 9px; margin: 0; padding: 14px 18px; color: #fff; background: linear-gradient(110deg,#5a3825,#70482f); font-size: .92rem; font-weight: 700; }
    .smart-card-title i { color: #efd6b9; }
    .smart-card-body { padding: 18px; }
    .criteria-grid { display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,230px),1fr)); gap: 14px; }
    .criteria-item { min-width: 0; padding: 16px; border: 1px solid var(--smart-border); border-radius: 13px; background: linear-gradient(145deg,#fff 0%,var(--smart-cream) 100%); transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease; }
    .criteria-item:hover { transform: translateY(-2px); border-color: #d7bea5; box-shadow: 0 8px 18px rgba(90,56,37,.08); }
    .criteria-label { display: flex; align-items: flex-start; gap: 10px; min-height: 42px; }
    .criteria-code { display: inline-grid; width: 34px; height: 30px; flex: 0 0 34px; place-items: center; border-radius: 9px; color: var(--smart-brown); background: #f0e2d3; font-size: .78rem; font-weight: 800; }
    .criteria-item strong { display: block; padding-top: 3px; color: var(--smart-brown); font-size: .92rem; line-height: 1.35; }
    .criteria-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 7px; margin-top: 13px; color: #6b625b; font-size: .8rem; }
    .criteria-weight { color: var(--smart-brown); font-weight: 750; }
    .criteria-type { margin-left: auto; padding: 4px 9px; border: 1px solid #eadbcc; border-radius: 999px; color: #76563e; background: #fff; font-size: .7rem; font-weight: 700; }
    .upload-intro { max-width: 850px; margin: 0 0 16px; color: #766b64; font-size: .86rem; line-height: 1.65; }
    .upload-row { display: grid; grid-template-columns: minmax(0,1.5fr) minmax(230px,.7fr); gap: 16px; align-items: stretch; }
    .upload-field { min-width: 0; padding: 16px; border: 1px dashed #d9c2aa; border-radius: 13px; background: #fdfaf7; }
    .upload-label { display: flex; align-items: center; gap: 8px; margin-bottom: 10px; color: var(--smart-brown); font-size: .88rem; font-weight: 700; }
    .upload-label i { color: #9a7557; }
    .upload-field input[type="file"] { width: 100%; min-height: 46px; padding: 6px; border: 1px solid #e6d9cd; border-radius: 9px; background: #fff; color: #51463e; font-size: .82rem; }
    .upload-field input[type="file"]::file-selector-button { margin-right: 10px; padding: 8px 11px; border: 0; border-radius: 6px; color: var(--smart-brown); background: #f3e7db; cursor: pointer; font: inherit; font-weight: 650; }
    .upload-field input[type="file"]:focus-visible { outline: 3px solid rgba(200,168,130,.45); outline-offset: 2px; }
    .field-help { margin: 8px 0 14px; color: #85786e; font-size: .76rem; line-height: 1.5; }
    .upload-actions { display: flex; flex-direction: column; justify-content: center; gap: 10px; padding: 16px; border: 1px solid #f0e7df; border-radius: 13px; background: #fff; }
    .smart-button { display: inline-flex; min-height: 42px; align-items: center; justify-content: center; gap: 8px; border: 0; border-radius: 9px; padding: 10px 14px; cursor: pointer; color: #fff; background: var(--smart-brown); text-decoration: none; font-size: .84rem; font-weight: 700; transition: transform .16s ease, background .16s ease, box-shadow .16s ease; }
    .smart-button:hover { transform: translateY(-1px); color: #fff; background: var(--smart-brown-light); box-shadow: 0 5px 12px rgba(90,56,37,.16); }
    .smart-button:focus-visible { outline: 3px solid rgba(200,168,130,.6); outline-offset: 2px; }
    .smart-button.light { color: var(--smart-brown); background: #f3e7db; }
    .smart-button.light:hover { color: #3b1f0e; background: #ead7c5; }
    .smart-button.danger { color: #963b31; background: #fff1ef; border: 1px solid #f2d4d0; }
    .smart-button.danger:hover { color: #fff; background: #a33b2f; }
    .upload-actions form { margin: 0; }
    .upload-actions .smart-button { width: 100%; }
    .data-note { color: #6b625b; font-size: .84rem; margin: 0 0 12px; }
    .dataset-banner { display: flex; align-items: center; gap: 12px; margin: 4px 0 14px; padding: 13px 15px; border: 1px solid #eadbcc; border-radius: 12px; background: linear-gradient(110deg,#fffaf5,#fff); }
    .dataset-icon { display: grid; width: 38px; height: 38px; flex: 0 0 38px; place-items: center; border-radius: 11px; color: #5a3825; background: #f3e7db; }
    .dataset-details { min-width: 0; flex: 1; }
    .dataset-label { display: block; margin-bottom: 2px; color: #9a7557; font-size: .68rem; font-weight: 750; letter-spacing: .09em; text-transform: uppercase; }
    .dataset-name { display: block; overflow-wrap: anywhere; color: #493426; font-size: .87rem; }
    .dataset-meta { display: block; margin-top: 3px; color: #766b64; font-size: .76rem; }
    .smart-tabs { display: flex; flex-wrap: wrap; gap: 7px; padding: 12px 14px; border-bottom: 1px solid #efe3d8; background: #fffaf5; }
    .smart-tab { display: inline-flex; align-items: center; gap: 8px; min-height: 40px; margin: 0; border: 1px solid transparent; border-radius: 9px; padding: 9px 13px; color: #705b4b; background: transparent; cursor: pointer; font: inherit; font-size: .82rem; font-weight: 650; transition: color .16s ease, background .16s ease, border-color .16s ease; }
    .smart-tab:hover { color: #5a3825; background: #f5ece3; }
    .smart-tab[aria-selected="true"] { color: #fff; background: #5a3825; border-color: #5a3825; box-shadow: 0 3px 8px rgba(90,56,37,.16); }
    .smart-tab:focus-visible { outline: 3px solid rgba(200,168,130,.65); outline-offset: 2px; }
    .smart-tab-panel { padding: 16px; }
    .table-hint { display: none; margin: 0 0 9px; color: #85786e; font-size: .74rem; }
    .table-responsive { width: 100%; overflow-x: auto; overscroll-behavior-x: contain; border: 1px solid #efe3d8; border-radius: 10px; }
    .smart-table { width: 100%; min-width: 1120px; border-collapse: separate; border-spacing: 0; }
    .smart-table th { padding: 10px 9px; color: #fff; background: #7a4f35; font-size: .75rem; line-height: 1.3; text-align: center; white-space: nowrap; border-right: 1px solid rgba(255,255,255,.12); }
    .smart-table td { padding: 8px 9px; color: #43372f; font-size: .76rem; text-align: center; white-space: nowrap; border-right: 1px solid #f0e6dc; border-bottom: 1px solid #f0e6dc; }
    .smart-table tbody tr:nth-child(odd) td { background: #fff; }
    .smart-table tbody tr:nth-child(even) td { background: #fdf8f3; }
    .smart-table tbody tr:hover td { background: #f6ede4; }
    .smart-table .sticky-no, .smart-table .sticky-name { position: sticky; z-index: 2; }
    .smart-table .sticky-no { left: 0; width: 46px; min-width: 46px; }
    .smart-table .sticky-name { left: 46px; width: 190px; min-width: 190px; max-width: 220px; text-align: left; white-space: normal; }
    .smart-table thead .sticky-no, .smart-table thead .sticky-name { z-index: 4; background: #7a4f35; }
    .smart-table tbody .sticky-no, .smart-table tbody .sticky-name { background: #fff; }
    .smart-table tbody tr:nth-child(even) .sticky-no, .smart-table tbody tr:nth-child(even) .sticky-name { background: #fdf8f3; }
    .smart-table th:last-child, .smart-table td:last-child { border-right: 0; }
    .result-shortcut { display: inline-flex; align-items: center; justify-content: center; gap: 7px; flex: 0 0 auto; padding: 10px 14px; border: 1px solid #eadbcc; border-radius: 10px; color: #5a3825; background: #fff; box-shadow: 0 3px 10px rgba(90,56,37,.05); font-size: .82rem; font-weight: 700; text-decoration: none; transition: background .16s ease, transform .16s ease; }
    .result-shortcut:hover { color: #3b1f0e; background: #ead7c5; }
    .notice { margin-bottom: 14px; padding: 13px 15px; border-radius: 10px; font-size: .86rem; line-height: 1.5; }
    .notice.success { color: #166534; background: #f0fdf4; border: 1px solid #bbf7d0; }
    .notice.error { color: #991b1b; background: #fef2f2; border: 1px solid #fecaca; }
    .empty-state { display: flex; align-items: center; gap: 15px; padding: 20px; border: 1px dashed #d9c2aa; border-radius: 13px; color: #766b64; background: #fdfaf7; font-size: .88rem; }
    .empty-state i { display: grid; width: 42px; height: 42px; flex: 0 0 42px; place-items: center; border-radius: 12px; color: #7a4f35; background: #f3e7db; font-size: 1rem; }
    @media (max-width: 760px) {
        .smart-page-header { align-items: flex-start; flex-direction: column; gap: 13px; }
        .result-shortcut { width: 100%; }
        .upload-row { grid-template-columns: 1fr; }
        .upload-actions { display: grid; grid-template-columns: repeat(auto-fit,minmax(190px,1fr)); }
    }
    @media (max-width: 600px) {
        .smart-card-body { padding: 13px; }
        .smart-card-title { padding: 13px 15px; }
        .smart-title-icon { width: 42px; height: 42px; flex-basis: 42px; border-radius: 13px; }
        .smart-subheading { font-size: .82rem; }
        .dataset-banner { align-items: flex-start; }
        .smart-tabs { gap: 5px; padding: 10px; }
        .smart-tab { flex: 1 1 100%; justify-content: flex-start; }
        .smart-tab-panel { padding: 10px; }
        .table-hint { display: block; }
    }
    @media (prefers-reduced-motion: reduce) {
        .criteria-item, .smart-button, .smart-tab, .result-shortcut { transition: none; }
    }
    @media print {
        .smart-page-header, .smart-tabs, .result-shortcut { display: none !important; }
        .smart-tab-panel[hidden] { display: block !important; }
        .table-responsive { overflow: visible !important; }
        .smart-table { min-width: 0; font-size: 7pt; }
        .smart-table th, .smart-table td { position: static !important; padding: 3px; font-size: 7pt; white-space: normal; }
    }
</style>

<div class="smart-page">
<header class="smart-page-header">
    <div class="smart-title-group">
        <span class="smart-title-icon" aria-hidden="true"><i class="fa-solid fa-calculator"></i></span>
        <div>
            <p class="smart-eyebrow">Analisis keputusan</p>
            <h2 class="smart-heading">Import & Perhitungan Metode SMART</h2>
            <p class="smart-subheading">Kelola data responden dan tinjau proses perhitungan rekomendasi produk.</p>
        </div>
    </div>
    @if($import)
        <a class="result-shortcut" href="{{ route('admin.perhitungan.hasil') }}">
            <i class="fa-solid fa-trophy" aria-hidden="true"></i> Lihat Hasil Akhir
            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </a>
    @endif
</header>

@if(session('success'))
    <div class="notice success">
        {{ session('success') }}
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
                <article class="criteria-item">
                    <div class="criteria-label">
                        <span class="criteria-code">{{ $code }}</span>
                        <strong>{{ $criterion['name'] }}</strong>
                    </div>
                    <div class="criteria-meta">
                        <span>Bobot</span>
                        <span class="criteria-weight">{{ number_format($criterion['weight'] * 100, 0) }}%</span>
                        <span class="criteria-type">{{ $criterion['type'] }}</span>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="smart-card">
    <h3 class="smart-card-title"><i class="fa-solid fa-file-import"></i> Upload Data Responden</h3>
    <div class="smart-card-body">
        <p class="upload-intro">Gunakan sheet pertama dengan header di baris pertama dan 13 kolom sesuai template. Jika workbook memiliki sheet <strong>Perhitungan nilai akhir</strong>, rincian utilitas dan nilai akhir akan diambil dari sheet tersebut. Mengunggah data baru akan menggantikan dataset SMART saat ini.</p>
        <div class="upload-row">
            <form class="upload-field" action="{{ route('admin.perhitungan.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <label class="upload-label" for="smart-file"><i class="fa-solid fa-file-excel" aria-hidden="true"></i> Pilih file Excel</label>
                <input id="smart-file" type="file" name="file" accept=".xlsx,.xls" required aria-describedby="smart-file-help">
                <p id="smart-file-help" class="field-help">Format yang didukung: .xlsx dan .xls. Pastikan susunan kolom mengikuti template.</p>
                <div>
                    <button class="smart-button" type="submit"><i class="fa-solid fa-upload"></i> Upload & Hitung</button>
                </div>
            </form>
            <div class="upload-actions">
                <a class="smart-button light" href="{{ route('admin.perhitungan.template') }}"><i class="fa-solid fa-download"></i> Download Template Excel</a>
                <form action="{{ route('admin.perhitungan.reset') }}" method="POST" onsubmit="return confirm('Hapus seluruh dataset perhitungan SMART saat ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="smart-button danger" type="submit"><i class="fa-solid fa-rotate-left"></i> Reset Data</button>
                </form>
            </div>
        </div>
    </div>
</section>

@if($import)
    <div class="dataset-banner">
        <span class="dataset-icon" aria-hidden="true"><i class="fa-solid fa-database"></i></span>
        <div class="dataset-details">
            <span class="dataset-label">Dataset aktif</span>
            <strong class="dataset-name">{{ $import->filename }}</strong>
            <span class="dataset-meta">{{ number_format($import->respondent_count) }} responden <span aria-hidden="true">·</span> Diimpor {{ $import->created_at->format('d/m/Y H:i') }}</span>
        </div>
    </div>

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
            <p class="table-hint"><i class="fa-solid fa-arrows-left-right" aria-hidden="true"></i> Geser tabel ke samping untuk melihat semua kolom.</p>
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
            <p class="table-hint"><i class="fa-solid fa-arrows-left-right" aria-hidden="true"></i> Geser tabel ke samping untuk melihat semua kolom.</p>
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
    <div class="empty-state">
        <i class="fa-solid fa-file-circle-plus" aria-hidden="true"></i>
        <div><strong>Belum ada dataset SMART</strong><br>Unggah file Excel untuk memulai perhitungan dan melihat data responden di sini.</div>
    </div>
@endif
</div>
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
