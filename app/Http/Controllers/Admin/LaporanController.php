<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        [$startDate, $endDate] = $this->validatedDates($request);
        $laporans = $this->salesQuery($startDate, $endDate)
            ->with('user')
            ->orderByDesc('created_at')
            ->get();
        $totalPendapatan = $laporans->sum('total_harga');

        $chartStart = $startDate
            ? Carbon::parse($startDate)->startOfMonth()
            : Carbon::now()->startOfMonth()->subMonths(11);
        $chartEnd = $endDate ? Carbon::parse($endDate)->endOfMonth() : Carbon::now()->endOfMonth();
        $chartOrders = $laporans->filter(
            fn (Pesanan $pesanan) => $pesanan->created_at->between($chartStart, $chartEnd, true)
        );
        $months = collect();
        for ($month = $chartStart->copy(); $month <= $chartEnd; $month->addMonth()) {
            $months->push($month->copy());
        }

        $revenueLabels = $months->map(fn (Carbon $month) => $month->translatedFormat('M Y'))->all();
        $revenueData = $months->map(fn (Carbon $month) => (float) $chartOrders
            ->filter(fn (Pesanan $pesanan) => $pesanan->created_at->format('Y-m') === $month->format('Y-m'))
            ->sum('total_harga'))->all();
        $topProducts = DB::table('detail_pesanans')
            ->join('produks', 'produks.id', '=', 'detail_pesanans.produk_id')
            ->whereIn('detail_pesanans.pesanan_id', $this->salesQuery($startDate, $endDate)->select('id'))
            ->select('produks.nama_produk', DB::raw('SUM(detail_pesanans.jumlah) as total_terjual'))
            ->groupBy('produks.id', 'produks.nama_produk')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();
        $topProductLabels = $topProducts->pluck('nama_produk');
        $topProductData = $topProducts->pluck('total_terjual');

        return view('admin.laporan.index', compact(
            'laporans',
            'totalPendapatan',
            'startDate',
            'endDate',
            'revenueLabels',
            'revenueData',
            'topProductLabels',
            'topProductData'
        ));
    }

    public function exportPdf(Request $request)
    {
        [$startDate, $endDate] = $this->validatedDates($request);
        $laporans = $this->salesQuery($startDate, $endDate)
            ->with(['user', 'detailPesanans.produk'])
            ->orderByDesc('created_at')
            ->get();
        $totalPendapatan = $laporans->sum('total_harga');

        return Pdf::loadView('admin.laporan.pdf', compact('laporans', 'totalPendapatan', 'startDate', 'endDate'))
            ->download('laporan-penjualan.pdf');
    }

    public function exportExcel(Request $request): StreamedResponse
    {
        [$startDate, $endDate] = $this->validatedDates($request);
        $laporans = $this->salesQuery($startDate, $endDate)
            ->with('user')
            ->orderByDesc('created_at')
            ->get();

        return response()->streamDownload(function () use ($laporans) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Tanggal', 'Pelanggan', 'Pembayaran', 'Status Pesanan', 'Total (Rp)']);

            foreach ($laporans as $laporan) {
                fputcsv($output, [
                    $laporan->created_at->format('d/m/Y H:i'),
                    $this->safeSpreadsheetValue($laporan->nama ?? $laporan->user?->name ?? '-'),
                    $this->safeSpreadsheetValue($laporan->status_pembayaran),
                    $this->safeSpreadsheetValue($laporan->status),
                    $laporan->total_harga,
                ]);
            }

            fclose($output);
        }, 'laporan-penjualan.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function validatedDates(Request $request): array
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ]);

        return [$validated['start_date'] ?? null, $validated['end_date'] ?? null];
    }

    private function salesQuery(?string $startDate, ?string $endDate): Builder
    {
        return Pesanan::query()
            ->where(function ($query) {
                $query->where('status', 'Selesai')
                    ->orWhere('status_pembayaran', 'Sudah Bayar');
            })
            ->when($startDate, fn (Builder $query) => $query->where('created_at', '>=', Carbon::parse($startDate)->startOfDay()))
            ->when($endDate, fn (Builder $query) => $query->where('created_at', '<=', Carbon::parse($endDate)->endOfDay()));
    }

    private function safeSpreadsheetValue(?string $value): string
    {
        $value = $value ?? '';

        return preg_match('/^[\s]*[=+\-@]/u', $value) ? "'".$value : $value;
    }
}
