@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
    @php
        $whyUs = trim(strip_tags((string) ($company?->company_value))) !== ''
            ? $company->company_value
            : null;

        $foundedYear = 2018;

        $valuesIntro = 'Kami didukung tenaga profesional, jaringan distribusi, serta layanan yang dirancang untuk memenuhi beragam kebutuhan pelanggan.';
        $valueIcons = ['bi-hand-thumbs-up', 'bi-headset', 'bi-patch-check', 'bi-graph-up-arrow', 'bi-shield-check', 'bi-lightning-charge'];

        $valueItems = collect();
        if ($whyUs) {
            $dom = new \DOMDocument();
            libxml_use_internal_errors(true);
            $dom->loadHTML('<html><head><meta charset="UTF-8"></head><body>' . $whyUs . '</body></html>');
            libxml_clear_errors();

            foreach ((new \DOMXPath($dom))->query('//li[not(ancestor::li)]') as $li) {
                $title = trim(preg_replace('/\s+/', ' ', $li->textContent));
                if ($title !== '') {
                    $valueItems->push($title);
                }
            }
        }
        @endphp

    <section class="hero-home">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6">
                    <h1>Distributor Ban &amp; Solusi Kebutuhan Otomotif untuk Berbagai Sektor Industri</h1>
                    <p>PT Sinar Ban Nusantara merupakan distributor ban resmi Gajah Tunggal yang melayani kebutuhan ban untuk kendaraan penumpang, niaga, industri, pertambangan, dan sektor lainnya. Didukung jaringan distribusi di berbagai wilayah Indonesia, kami juga menyediakan layanan konsultasi dan Tire Management Service untuk membantu pelanggan mengoptimalkan penggunaan ban.</p>
                </div>

                <div class="col-lg-6">
                    <div class="hero-visual">
                        <img src="{{ asset('images/hero.png') }}"
                            alt="Foto {{ $siteName }}"
                            class="hero-visual__img"
                            data-lightbox="{{ asset('images/hero.png') }}"
                            style="cursor: zoom-in;">

                        <div class="hero-visual__card">
                            <span class="hero-visual__ic" aria-hidden="true"><i class="bi bi-truck"></i></span>
                            <div>
                                <strong>Authorized Tire Distributor</strong>
                                <p>Distributor resmi ban Gajah Tunggal untuk berbagai kebutuhan kendaraan dan industri.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="stats-bar">
        <div class="container">
            <div class="stats-card">
                <div class="stats-grid">
                    <div class="stat-item">
                        <span class="stat-icon" aria-hidden="true"><i class="bi bi-buildings"></i></span>
                        <div>
                            <div class="stat-number">{{ number_format($cabangCount, 0, ',', '.') }}</div>
                            <div class="stat-label">Cabang</div>
                        </div>
                    </div>
                    <div class="stat-item">
                        <span class="stat-icon" aria-hidden="true"><i class="bi bi-people"></i></span>
                        <div>
                            <div class="stat-number">{{ number_format($partnerCount, 0, ',', '.') }}</div>
                            <div class="stat-label">Mitra Bisnis</div>
                        </div>
                    </div>
                    <div class="stat-item">
                        <span class="stat-icon" aria-hidden="true"><i class="bi bi-calendar-event"></i></span>
                        <div>
                            <div class="stat-number">{{ $foundedYear }}</div>
                            <div class="stat-label">Tahun Berdiri</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6">
                    <img src="{{ asset('images/gudang-jasindo.jpeg') }}" alt="Gudang ban {{ $siteName }}" class="frame-img"
                        loading="lazy" data-lightbox="{{ asset('images/gudang-jasindo.jpeg') }}" style="cursor: zoom-in;">
                </div>
                <div class="col-lg-6">
                    <span class="eyebrow-line">Profil Perusahaan</span>
                    <h2 class="section-title mb-3">Mengenal {{ $siteName }}</h2>
                    <p class="lead-muted mb-4">Didirikan pada tahun 2018, PT Sinar Ban Nusantara bergerak di bidang perdagangan dan distribusi ban, suku cadang, serta aksesori kendaraan. Dengan jaringan cabang dan gudang distribusi di berbagai wilayah, kami berkomitmen menyediakan produk berkualitas serta layanan konsultasi dan Tire Management Service untuk mendukung kebutuhan pelanggan di sektor otomotif, pertambangan, dan industri lainnya.</p>
                    <a href="{{ url('/tentang') }}" class="btn btn-sbn-outline">Selengkapnya Tentang Kami <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>
    </section>

    @if ($whyUs)
        <section class="section section--tint">
            <div class="container">
                <div class="row g-4 g-lg-5">
                    <div class="col-lg-5">
                        <span class="eyebrow-line">Nilai Perusahaan</span>
                        <h2 class="section-title mb-3">Mengapa Memilih Kami</h2>
                        @if ($valuesIntro)
                            <p class="lead-muted mb-0">{{ $valuesIntro }}</p>
                        @endif
                    </div>

                    <div class="col-lg-7">
                        @if ($valueItems->isNotEmpty())
                            <div class="row g-3">
                                @foreach ($valueItems as $title)
                                    <div class="col-sm-6">
                                        <div class="value-card">
                                            <span class="value-card__ic" aria-hidden="true">
                                                <i class="bi {{ $valueIcons[$loop->index % count($valueIcons)] }}"></i>
                                            </span>
                                            <h3 class="value-card__title">{{ $title }}</h3>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="rich-list">{!! str($whyUs)->sanitizeHtml() !!}</div>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if ($products->isNotEmpty())
        <section class="section">
            <div class="container">
                <div class="section-head">
                    <div>
                        <span class="eyebrow-line">Katalog</span>
                        <h2 class="section-title">Produk Kami</h2>
                    </div>
                    <a href="{{ route('products.index') }}" class="btn btn-sbn-outline btn-sm">Semua Produk <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></a>
                </div>

                <div class="row g-4">
                    @foreach ($products as $product)
                        @php
                            $pFacts = collect([
                                'Rim Size' => $product->rim_size,
                                'Aspect Ratio' => $product->aspect_ratio,
                                'Section Width' => $product->section_width,
                                'Speed Rating' => $product->speed_rating,
                            ])->filter();
                        @endphp

                        <div class="col-md-6 col-lg-4">
                            <article class="product-card">
                                <a href="{{ route('products.show', $product) }}" class="product-card__media" aria-label="{{ $product->product_name }}">
                                    @if ($product->product_thumbnail)
                                        <img src="{{ asset('storage/' . $product->product_thumbnail) }}"
                                             alt="{{ $product->product_name }}" loading="lazy">
                                    @else
                                        <i class="bi bi-image" aria-hidden="true" style="font-size:2.5rem;color:#9ca3af"></i>
                                    @endif
                                </a>

                                <div class="product-card__body">
                                    <span class="eyebrow align-self-start">
                                        {{ $product->productCategory->brand->brand_name }} &middot; {{ $product->productCategory->category_name }}
                                    </span>

                                    <h3 class="product-card__name">
                                        <a href="{{ route('products.show', $product) }}">{{ $product->product_name }}</a>
                                    </h3>

                                    @if ($pFacts->isNotEmpty())
                                        <dl class="facts-grid">
                                            @foreach ($pFacts as $label => $value)
                                                <div>
                                                    <dt>{{ $label }}</dt>
                                                    <dd>{{ $value }}</dd>
                                                </div>
                                            @endforeach
                                        </dl>
                                    @endif

                                    <a href="{{ route('products.show', $product) }}" class="btn btn-sbn-outline btn-sm mt-auto align-self-start">
                                        Lihat Detail <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($latestNews->isNotEmpty())
        <section class="section">
            <div class="container">
                <div class="section-head">
                    <div>
                        <span class="eyebrow-line">Informasi &amp; Pembaruan</span>
                        <h2 class="section-title">Berita Terbaru</h2>
                    </div>
                    <a href="{{ url('/berita') }}" class="btn btn-sbn-outline btn-sm">Semua Berita <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></a>
                </div>

                <div class="row g-4">
                    @foreach ($latestNews as $news)
                        <div class="col-md-6 col-lg-4">
                            @include('public.partials.news-card', ['news' => $news])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('public.partials.branches', [
        'branches' => $branches,
        'bg' => 'section--tint',
        'eyebrow' => 'Jaringan Lokasi',
    ])

    @include('public.partials.clients', [
        'clients' => $clients,
        'eyebrow' => 'Kepercayaan & Kolaborasi',
    ])
@endsection
