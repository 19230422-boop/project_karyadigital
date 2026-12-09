<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\SmartImport;
use App\Services\SmartImportCalculator;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;

class SmartRecommendationController extends Controller
{
    public function index(): View
    {
        $products = Produk::with(['kategori', 'varians'])->get()
            ->keyBy(fn (Produk $product) => $this->normalizeProductName($product->nama_produk));
        $rankings = collect();
        $import = SmartImport::with('responses')->latest('id')->first();

        if ($import && $import->responses->isNotEmpty()) {
            $averageScores = SmartImportCalculator::averageScores(
                $import->responses->pluck('scores')->all()
            );

            foreach (SmartImportCalculator::alternatives() as $code => $alternativeName) {
                $product = $products->get($this->normalizeProductName($alternativeName));
                if (! $product) {
                    continue;
                }

                $product->smart_score = $averageScores[$code];
                $rankings->push($product);
            }
        }

        $rankings = $rankings->sortByDesc('smart_score')->values();
        $spkRankings = $rankings->take(3)->values();
        $spkProductIds = $spkRankings->pluck('id');
        $bestSellerProducts = Produk::with(['kategori'])
            ->withSum('detailPesanans', 'jumlah')
            ->whereNotIn('id', $spkProductIds)
            ->orderByDesc('detail_pesanans_sum_jumlah')
            ->take(3)
            ->get();

        return view('frontend.rekomendasi.index', [
            'rankings' => $spkRankings,
            'bestSellerProducts' => $bestSellerProducts,
        ]);
    }

    private function normalizeProductName(string $name): string
    {
        $name = Str::lower(trim($name));
        $name = preg_replace('/^kue\s+/u', '', $name);

        return preg_replace('/\s+/u', ' ', $name);
    }
}
