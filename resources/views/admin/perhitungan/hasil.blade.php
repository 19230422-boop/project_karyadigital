@extends('admin.layouts.app')

@section('title', 'Hasil Akhir SMART')
@section('page_title', 'Hasil Akhir')

@section('content')
<style>
    .result-head { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:12px; margin-bottom:18px; }
    .result-head h2 { margin:0; color:#5a3825; font-size:1.15rem; }
    .result-card { background:#fff; border:1px solid #efe3d8; border-radius:12px; box-shadow:0 5px 16px rgba(90,56,37,.07); overflow:hidden; }
    .result-card-title { margin:0; padding:12px 16px; color:#fff; background:#5a3825; font-size:.92rem; }
    .result-table { width:100%; border-collapse:collapse; }
    .result-table th { padding:11px 14px; color:#fff; background:#7a4f35; text-align:left; font-size:.84rem; }
    .result-table td { padding:12px 14px; border-bottom:1px solid #f0e6dc; font-size:.88rem; }
    .result-table tbody tr:nth-child(even) { background:#fdf8f3; }
    .result-table .center { text-align:center; }
    .rank-one td { background:#fff5d6 !important; font-weight:700; }
    .rank-badge { display:inline-block; padding:4px 10px; border-radius:999px; color:#5a3825; background:#f3e0a4; font-weight:700; }
    .empty-state { padding:18px; color:#766b64; font-size:.9rem; }
    .smart-button { display:inline-flex; align-items:center; gap:7px; border:0; border-radius:8px; padding:9px 14px; color:#fff; background:#5a3825; text-decoration:none; font-size:.85rem; font-weight:600; }
    .smart-button:hover { background:#7a4f35; color:#fff; }
</style>

<div class="result-head">
    <h2><i class="fa-solid fa-ranking-star"></i> Rekomendasi Produk Terfavorit</h2>
    @if($rankings->isNotEmpty())
        <a class="smart-button" href="{{ route('admin.perhitungan.pdf') }}"><i class="fa-solid fa-file-pdf"></i> Cetak PDF</a>
    @endif
</div>

@if(session('error'))
    <div class="empty-state">{{ session('error') }}</div>
@endif

<section class="result-card">
    <h3 class="result-card-title"><i class="fa-solid fa-trophy"></i> Perangkingan Akhir Metode SMART</h3>
    @if($rankings->isEmpty())
        <div class="empty-state">Belum ada hasil. Silakan unggah data responden pada halaman Perhitungan SMART.</div>
    @else
        <div style="padding: 10px 14px; color:#6b625b; font-size:.83rem;">
            Dataset: {{ $import->filename }} · {{ $import->respondent_count }} responden
        </div>
        <table class="result-table">
            <thead>
                <tr>
                    <th class="center">Peringkat</th>
                    <th>Kode Alternatif</th>
                    <th>Nama Kue</th>
                    <th class="center">Nilai Akhir</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rankings as $index => $ranking)
                    <tr class="{{ $index === 0 ? 'rank-one' : '' }}">
                        <td class="center">
                            @if($index === 0)
                                <span class="rank-badge">Peringkat 1</span>
                            @else
                                Peringkat {{ $index + 1 }}
                            @endif
                        </td>
                        <td>{{ $ranking['code'] }}</td>
                        <td>{{ $ranking['name'] }}</td>
                        <td class="center">{{ number_format($ranking['score'], 4) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</section>
@endsection
