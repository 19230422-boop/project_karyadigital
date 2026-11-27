<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Produk;
use App\Services\SmartUtility;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;

class SmartRecommendationController extends Controller
{
    public function index(): View
    {
        $kriterias = Kriteria::orderBy('kode')->get();
        $alternatifs = Alternatif::with('penilaians')->orderBy('kode')->get();
        $criteria = $kriterias->map(fn (Kriteria $kriteria) => [
            'label' => $kriteria->nama_kriteria,
            'weight' => (float) $kriteria->bobot,
            'type' => strtolower($kriteria->tipe),
        ]);
        $totalWeight = $kriterias->sum('bobot');
        $scoreMin = (float) config('smart.score_min', 1);
        $scoreMax = (float) config('smart.score_max', 5);
        $products = Produk::with(['kategori', 'varians'])->get()
            ->keyBy(fn (Produk $product) => Str::lower(trim($product->nama_produk)));
        $rankings = collect();

        foreach ($alternatifs as $alternatif) {
            $product = $products->get(Str::lower(trim($alternatif->nama_alternatif)));
            if (!$product || $kriterias->isEmpty()) {
                continue;
            }

            $ratings = $alternatif->penilaians->keyBy('kriteria_id');
            if ($kriterias->contains(fn (Kriteria $kriteria) => !$ratings->has($kriteria->id))) {
                continue;
            }

            $details = [];
            $score = 0;

            foreach ($kriterias as $kriteria) {
                $value = (float) $ratings[$kriteria->id]->nilai;
                $utility = SmartUtility::calculate(
                    $value,
                    $kriteria->tipe === 'Cost',
                    $scoreMin,
                    $scoreMax
                );
                $weight = (float) $kriteria->bobot;
                $normalizedWeight = $totalWeight > 0 ? $weight / $totalWeight : 0;
                $contribution = $utility * $normalizedWeight;
                $score += $contribution;

                $details[$kriteria->kode] = [
                    'label' => $kriteria->nama_kriteria,
                    'value' => $value,
                    'utility' => $utility,
                    'contribution' => $contribution,
                    'weight' => $weight,
                ];
            }

            $product->smart_score = $score;
            $product->smart_details = $details;
            $rankings->push($product);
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
            'criteria' => $criteria,
        ]);
    }
}
