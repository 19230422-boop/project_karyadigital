@extends('frontend.layouts.app')

@section('title', 'Rekomendasi Kue SMART - Ayasha Cake & Cookies')

@section('content')
<div class="container-fluid page-header py-5 mb-5"
     style="background:linear-gradient(rgba(139,90,43,.55),rgba(139,90,43,.55)),url('{{ asset('frontend/assets/img/banner4.png') }}') center/cover no-repeat;">
    <div class="container text-center py-4">
        <h1 class="display-5 mb-2" style="font-family:'Playfair Display',serif;color:#2C1A0E;">Rekomendasi Kue</h1>
        <p class="mb-0" style="color:#fff;">Temukan pilihan kue terbaik</p>
    </div>
</div>

<div class="container-xxl py-3 mb-5">
    <div class="container">
        @if($rankings->isEmpty() && $bestSellerProducts->isEmpty())
            <div class="text-center py-5">
                <i class="fa fa-cake-candles fa-3x mb-3" style="color:#C9B8A8;"></i>
                <p class="text-muted">Belum ada produk untuk direkomendasikan.</p>
            </div>
        @else
            <div class="row g-4">
                @foreach($rankings as $index => $produk)
                    <div class="col-lg-4 col-md-6">
                        <article class="card h-100 border-0 shadow-sm overflow-hidden">
                            @if($produk->gambar)
                                <img src="{{ asset('storage/'.$produk->gambar) }}" alt="{{ $produk->nama_produk }}"
                                     style="height:220px;width:100%;object-fit:cover;">
                            @else
                                <div class="d-flex justify-content-center align-items-center bg-light" style="height:220px;">
                                    <i class="fa fa-birthday-cake fa-3x" style="color:#C9B8A8;"></i>
                                </div>
                            @endif
                            <div class="card-body p-4">
                                <span class="badge mb-2" style="background:#8B5E3C;color:#fff;">
                                    Rekomendasi Utama #{{ $index + 1 }}
                                </span>
                                <h4 style="font-family:'Playfair Display',serif;">{{ $produk->nama_produk }}</h4>
                                @if($produk->kategori)
                                    <div class="small text-muted mb-2">{{ $produk->kategori->nama_kategori }}</div>
                                @endif
                                <p class="text-muted small">{{ Str::limit($produk->deskripsi, 90) }}</p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <strong class="text-primary">Rp {{ number_format($produk->harga, 0, ',', '.') }}</strong>
                                    <strong style="color:#8B5E3C;">Skor Rekomendasi {{ number_format($produk->smart_score, 4) }}</strong>
                                </div>
                                <a href="{{ route('produk.show', $produk->id) }}" class="btn btn-primary rounded-pill mt-3">
                                    Lihat Produk <i class="fa fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            @if($bestSellerProducts->isNotEmpty())
                <h2 class="mt-5 mb-4" style="font-family:'Playfair Display',serif;">Kue Terlaris</h2>
                <div class="row g-4">
                    @foreach($bestSellerProducts as $index => $produk)
                        <div class="col-lg-4 col-md-6">
                            <article class="card h-100 border-0 shadow-sm overflow-hidden">
                                @if($produk->gambar)
                                    <img src="{{ asset('storage/'.$produk->gambar) }}" alt="{{ $produk->nama_produk }}"
                                         style="height:220px;width:100%;object-fit:cover;">
                                @else
                                    <div class="d-flex justify-content-center align-items-center bg-light" style="height:220px;">
                                        <i class="fa fa-birthday-cake fa-3x" style="color:#C9B8A8;"></i>
                                    </div>
                                @endif
                                <div class="card-body p-4">
                                    <span class="badge mb-2" style="background:#8B5E3C;color:#fff;">
                                        Terlaris #{{ $index + 4 }}
                                    </span>
                                    <h4 style="font-family:'Playfair Display',serif;">{{ $produk->nama_produk }}</h4>
                                    @if($produk->kategori)
                                        <div class="small text-muted mb-2">{{ $produk->kategori->nama_kategori }}</div>
                                    @endif
                                    <p class="text-muted small">{{ Str::limit($produk->deskripsi, 90) }}</p>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <strong class="text-primary">Rp {{ number_format($produk->harga, 0, ',', '.') }}</strong>
                                        <strong style="color:#8B5E3C;">Terjual {{ number_format($produk->detail_pesanans_sum_jumlah ?? 0, 0, ',', '.') }}</strong>
                                    </div>
                                    <a href="{{ route('produk.show', $produk->id) }}" class="btn btn-primary rounded-pill mt-3">
                                        Lihat Produk <i class="fa fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
