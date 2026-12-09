<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Hasil Perhitungan SMART</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #34251b; font-size: 12px; }
        h1 { margin: 0; color: #5a3825; text-align: center; font-size: 20px; }
        .subtitle { margin: 6px 0 20px; color: #75665b; text-align: center; }
        .meta { margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #d9c8b8; }
        th { color: #fff; background: #7a4f35; text-align: left; }
        td.center { text-align: center; }
        tr.first td { background: #fff5d6; font-weight: bold; }
        .footer { margin-top: 24px; color: #75665b; text-align: right; font-size: 10px; }
    </style>
</head>
<body>
    <h1>Hasil Akhir Perangkingan Metode SMART</h1>
    <div class="subtitle">Ayasha Cake & Cookies</div>
    <div class="meta">Dataset: {{ $import->filename }} · {{ $import->respondent_count }} responden</div>
    <table>
        <thead>
            <tr>
                <th>Peringkat</th>
                <th>Kode Alternatif</th>
                <th>Nama Kue</th>
                <th>Nilai Akhir</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rankings as $index => $ranking)
                <tr class="{{ $index === 0 ? 'first' : '' }}">
                    <td class="center">Peringkat {{ $index + 1 }}</td>
                    <td>{{ $ranking['code'] }}</td>
                    <td>{{ $ranking['name'] }}</td>
                    <td class="center">{{ number_format($ranking['score'], 4) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer">Dicetak {{ now()->format('d/m/Y H:i') }}</div>
</body>
</html>
