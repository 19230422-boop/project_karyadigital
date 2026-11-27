<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailPesanan;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Pesanan;
use App\Models\User;
use App\Models\Kriteria;
use App\Models\Alternatif;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Produk::count();
        $totalKategori = Kategori::count();
        $totalPesanan = Pesanan::count();
        $totalUser = User::count();
        $totalDetailPesanan = DetailPesanan::count();
        $monthStart = Carbon::now()->startOfMonth()->subMonths(11);
        $orders = Pesanan::query()
            ->where(function ($query) {
                $query->where('status', 'Selesai')
                    ->orWhere('status_pembayaran', 'Sudah Bayar');
            })
            ->where('created_at', '>=', $monthStart)
            ->get(['created_at', 'total_harga']);

        $months = collect(range(0, 11))->map(fn ($offset) => $monthStart->copy()->addMonths($offset));
        $revenueLabels = $months->map(fn ($month) => $month->translatedFormat('M Y'))->all();
        $revenueData = $months->map(fn ($month) => (float) $orders
            ->filter(fn ($order) => $order->created_at->format('Y-m') === $month->format('Y-m'))
            ->sum('total_harga'))->all();
        $topProducts = DB::table('detail_pesanans')
            ->join('pesanans', 'pesanans.id', '=', 'detail_pesanans.pesanan_id')
            ->join('produks', 'produks.id', '=', 'detail_pesanans.produk_id')
            ->where(function ($query) {
                $query->where('pesanans.status', 'Selesai')
                    ->orWhere('pesanans.status_pembayaran', 'Sudah Bayar');
            })
            ->select('produks.nama_produk', DB::raw('SUM(detail_pesanans.jumlah) as total_terjual'))
            ->groupBy('produks.id', 'produks.nama_produk')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'user'               => Auth::user(),
            'totalProduk'        => $totalProduk,
            'totalKategori'      => $totalKategori,
            'totalPesanan'       => $totalPesanan,
            'totalUser'          => $totalUser,
            'totalDetailPesanan' => $totalDetailPesanan,
            'totalKriteria'      => Kriteria::count(),
            'totalAlternatif'    => Alternatif::count(),
            'revenueLabels'      => $revenueLabels,
            'revenueData'        => $revenueData,
            'topProductLabels'   => $topProducts->pluck('nama_produk'),
            'topProductData'     => $topProducts->pluck('total_terjual'),
        ]);
    }
}
