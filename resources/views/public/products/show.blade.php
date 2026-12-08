@extends('layouts.public')

@php
    $category = $product->productCategory;
    $brand = $category->brand;
    $hasText = fn ($html) => trim(strip_tags((string) $html)) !== '';

    $facts = collect([
        ['Rim Size', $product->rim_size, 'bi-record-circle'],
        ['Aspect Ratio', $product->aspect_ratio, 'bi-aspect-ratio'],
        ['Section Width', $product->section_width, 'bi-rulers'],
        ['Speed Rating', $product->speed_rating, 'bi-speedometer2'],
    ])->filter(fn ($f) => filled($f[1]));

    $specColumns = [
        'tire_size' => 'Ukuran Ban',
        'pr' => 'PR',
        'load_index' => 'Load Index',
        'speed_rating' => 'Speed Rating',
        'approved_rim' => 'Approved Rim',
        'outer_diameter' => 'Diameter Luar (mm)',
        'tread_depth' => 'Tread Depth (mm)',
        'max_load' => 'Max Load (kg)',
        'max_pressure_kpa' => 'Max Pressure (kPa)',
        'max_pressure_psi' => 'Max Pressure (PSI)',
    ];

    $specs = collect($product->product_specifications ?? [])
        ->filter(fn ($row) => is_array($row) && collect($row)->filter()->isNotEmpty());

    $description = $product->excerpt(155);
    $hasFeatures = $hasText($product->product_features);
    $hasBenefits = $hasText($product->product_benefits);

    // Warna section terakhir sebelum blok rekomendasi (untuk selang-seling putih/abu)
    $lastIsTint = $specs->isNotEmpty()
        ? true
        : (($hasFeatures || $hasBenefits) ? false : $branches->isNotEmpty());

    $sameBrandTint = ! $lastIsTint;
    $otherBrandsTint = $sameBrand->isNotEmpty() ? ! $sameBrandTint : ! $lastIsTint;
@endphp

@section('title', $product->product_name)
@if (filled($description))
    @section('meta_description', $description)
@endif

@section('content')
    <section class="section">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-start">
                <div class="col-md-5">
                    <div class="pd-media">
                        @if ($product->product_thumbnail)
                            <img src="{{ asset('storage/' . $product->product_thumbnail) }}"
                                 alt="{{ $product->product_name }}"
                                 data-lightbox="{{ asset('storage/' . $product->product_thumbnail) }}">

                        @endif
                    </div>
                </div>

                <div class="col-md-7">
                    <span class="eyebrow">{{ $brand->brand_name }} &middot; {{ $category->category_name }}</span>
                    <h1 class="pd-title">{{ $product->product_name }}</h1>

                    @if ($hasText($product->product_desc))
                        <div class="prose pd-desc">{!! str($product->product_desc)->sanitizeHtml() !!}</div>
                    @endif

                    @if ($facts->isNotEmpty())
                        <div class="pd-facts">
                            @foreach ($facts as [$label, $value, $icon])
                                <div class="pd-fact">
                                    <span class="pd-fact__ic" aria-hidden="true"><i class="bi {{ $icon }}"></i></span>
                                    <div>
                                        <span class="pd-fact__label">{{ $label }}</span>
                                        <strong class="pd-fact__value">{{ $value }}</strong>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @if ($branches->isNotEmpty())
        <section class="section section--tint">
            <div class="container">
                <div class="pd-card pd-contact">
                    <h2 class="pd-contact__title">Hubungi Cabang Kami</h2>
                    <p class="pd-contact__sub">Pilih cabang untuk mendapatkan informasi produk dan layanan lebih lanjut.</p>

                    <label for="pd-branch" class="pd-contact__label">Lokasi Cabang</label>
                    <select id="pd-branch" class="form-select pd-contact__select">
                        <option value="">Pilih cabang</option>
                        @foreach ($branches as $b)
                            <option value="{{ $b->id }}">{{ $b->branch_name }}</option>
                        @endforeach
                    </select>

                    <p class="pd-contact__note">
                        <i class="bi bi-info-circle" aria-hidden="true"></i>
                        <span>Untuk wilayah Jawa, Kalimantan, Sulawesi, dan sekitarnya, silakan memilih Cabang Papua.</span>
                    </p>

                    <div class="pd-branch-wrap" id="pd-branch-wrap" hidden>
                        @foreach ($branches as $b)
                            @php
                                $wa = $b->whatsapp_number;
                                $waText = rawurlencode('Halo ' . $b->branch_name . ', saya tertarik dengan produk ' . $product->product_name . '. Mohon informasi lebih lanjut terkait produk tersebut.');
                            @endphp

                            <article class="pd-branch" data-branch="{{ $b->id }}" hidden>
                                <div class="pd-branch__photo">
                                    @if ($b->branch_photo)
                                        <img src="{{ asset('storage/' . $b->branch_photo) }}"
                                             alt="{{ $b->branch_name }}" loading="lazy">
                                    @else
                                        <span class="pd-branch__photo-empty" aria-hidden="true"><i class="bi bi-building"></i></span>
                                    @endif
                                </div>

                                <div class="pd-branch__body">
                                    <div class="pd-branch__head">
                                        <div>
                                            <h3 class="pd-branch__name">{{ $b->branch_name }}</h3>
                                            @if ($b->branch_address)
                                                <p class="pd-branch__addr">{{ $b->branch_address }}</p>
                                            @endif
                                        </div>
                                        @if ($b->branch_map_link)
                                            <a href="{{ $b->branch_map_link }}" target="_blank" rel="noopener" class="pd-branch__map">
                                                <i class="bi bi-geo-alt" aria-hidden="true"></i> Lihat Lokasi di Google Maps
                                            </a>
                                        @endif
                                    </div>

                                    <div class="pd-branch__foot">
                                        <div class="pd-branch__meta">
                                            @if ($b->branch_pic_name)
                                                <span class="pd-branch__pic">
                                                    <span class="pd-branch__pic-ic" aria-hidden="true"><i class="bi bi-person"></i></span>
                                                    <span>
                                                        <strong>{{ $b->branch_pic_name }}</strong>
                                                        @if ($b->branch_pic_position) &middot; {{ $b->branch_pic_position }} @endif
                                                    </span>
                                                </span>
                                            @endif
                                            @if ($b->branch_phone)
                                                <span class="pd-branch__phone">
                                                    <i class="bi bi-telephone" aria-hidden="true"></i> {{ $b->branch_phone }}
                                                </span>
                                            @endif
                                        </div>

                                        @if ($wa)
                                            <a href="https://wa.me/{{ $wa }}?text={{ $waText }}" target="_blank" rel="noopener" class="btn btn-whatsapp">
                                                <i class="bi bi-chat-dots me-2" aria-hidden="true"></i>Hubungi via WhatsApp
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <script>
            (function () {
                var select = document.getElementById('pd-branch');
                var wrap = document.getElementById('pd-branch-wrap');
                if (!select || !wrap) return;

                var cards = wrap.querySelectorAll('.pd-branch');

                function update() {
                    var id = select.value;
                    wrap.hidden = !id;
                    cards.forEach(function (c) {
                        c.hidden = c.dataset.branch !== id;
                    });
                }

                select.addEventListener('change', update);
                update();
            })();
        </script>
    @endif

    @if ($hasFeatures || $hasBenefits)
        <section class="section">
            <div class="container">
                <div class="section-head">
                    <div>
                        <span class="eyebrow-line">Keunggulan Produk</span>
                        <h2 class="section-title">Fitur &amp; Manfaat Utama</h2>
                    </div>
                </div>

                <div class="row g-4">
                    @if ($hasFeatures)
                        <div class="{{ $hasBenefits ? 'col-lg-6' : 'col-12' }}">
                            <div class="pd-card pd-feature">
                                <div class="pd-feature__head">
                                    <span class="pd-feature__ic pd-feature__ic--blue" aria-hidden="true"><i class="bi bi-gear"></i></span>
                                    <div>
                                        <h3 class="pd-feature__title">Fitur Produk</h3>
                                        <p class="pd-feature__sub">Teknologi tapak dan kompon modern</p>
                                    </div>
                                </div>
                                <div class="prose pd-list">{!! str($product->product_features)->sanitizeHtml() !!}</div>
                            </div>
                        </div>
                    @endif

                    @if ($hasBenefits)
                        <div class="{{ $hasFeatures ? 'col-lg-6' : 'col-12' }}">
                            <div class="pd-card pd-feature">
                                <div class="pd-feature__head">
                                    <span class="pd-feature__ic pd-feature__ic--yellow" aria-hidden="true"><i class="bi bi-shield-check"></i></span>
                                    <div>
                                        <h3 class="pd-feature__title">Manfaat Produk</h3>
                                        <p class="pd-feature__sub">Keamanan, kenyamanan, dan efisiensi harian</p>
                                    </div>
                                </div>
                                <div class="prose pd-list pd-list--alt">{!! str($product->product_benefits)->sanitizeHtml() !!}</div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    @if ($specs->isNotEmpty())
        <section class="section section--tint">
            <div class="container">
                <div class="section-head">
                    <div>
                        <span class="eyebrow-line">Data Teknis</span>
                        <h2 class="section-title">Spesifikasi Ban</h2>
                    </div>
                </div>

                <div class="pd-table-wrap">
                    <table class="pd-table">
                        <thead>
                            <tr>
                                @foreach ($specColumns as $label)
                                    <th scope="col">{{ $label }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($specs as $row)
                                <tr>
                                    @foreach ($specColumns as $key => $label)
                                        <td>{{ filled($row[$key] ?? null) ? $row[$key] : '-' }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    @endif

    @if ($sameBrand->isNotEmpty())
        <section class="section {{ $sameBrandTint ? 'section--tint' : '' }}">
            <div class="container">
                <div class="section-head">
                    <div>
                        <span class="eyebrow-line">Rekomendasi</span>
                        <h2 class="section-title">Produk Lainnya dari {{ $brand->brand_name }}</h2>
                    </div>
                </div>

                <div class="row g-4">
                    @foreach ($sameBrand as $item)
                        <div class="col-md-6 col-lg-4">
                            @include('public.partials.product-card', ['product' => $item])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($otherBrands->isNotEmpty())
        <section class="section {{ $otherBrandsTint ? 'section--tint' : '' }}">
            <div class="container">
                <div class="section-head">
                    <div>
                        <span class="eyebrow-line">Alternatif</span>
                        <h2 class="section-title">Produk Sejenis dari Brand Lain</h2>
                    </div>
                </div>

                <div class="row g-4">
                    @foreach ($otherBrands as $item)
                        <div class="col-md-6 col-lg-4">
                            @include('public.partials.product-card', ['product' => $item])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
