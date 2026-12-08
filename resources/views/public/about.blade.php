@extends('layouts.public')

@section('title', 'Tentang')
@section('meta_description', 'Profil, sejarah, visi, misi, dan nilai ' . $siteName . '.')

@section('content')
    @php
        $hasText = fn ($html) => trim(strip_tags((string) $html)) !== '';
        $gallery = array_values(array_filter($company?->company_gallery ?? []));
        $employees = collect($company?->company_employees ?? [])->filter(fn ($e) => ! empty($e['name']));
        $achievements = collect($company?->company_achievements ?? [])->filter(fn ($a) => ! empty($a['title_achievement']));

        $hasHistory = $hasText($company?->company_history);
        $hasVision = $hasText($company?->company_vision);
        $hasMission = $hasText($company?->company_mission);
        $hasValue = $hasText($company?->company_value);

        $hasAny = $hasHistory || $hasVision || $hasMission || $hasValue || $achievements->isNotEmpty()
            || $gallery || $employees->isNotEmpty() || $branches->isNotEmpty() || $clients->isNotEmpty();

        $heroSubtitle = 'Profil perusahaan perdagangan suku cadang, aksesori kendaraan, serta layanan ritel otomotif di Indonesia sejak 03 Mei 2018.';
        $foundedDate = '03 Mei 2018';
        $foundedNote = 'Akta Notaris Ratnawati Moeljono, S.H. No.05 di Kota ADM Jakarta Barat.';
    @endphp

    <x-page-hero
        :title="'Tentang ' . $siteName"
        :subtitle="$heroSubtitle"
        :logo="$company?->company_logo ? asset('storage/' . $company->company_logo) : null"
        :items="[['Beranda', url('/')], ['Tentang Kami', null]]" />

    @unless ($hasAny)
        <div class="container py-5 text-center lead-muted">
            <p class="mb-0">Informasi perusahaan belum tersedia.</p>
        </div>
    @endunless

    @if ($hasHistory)
        <section class="section">
            <div class="container">
                <div class="section-head">
                    <div>
                        <span class="eyebrow-line">Latar Belakang</span>
                        <h2 class="section-title">Sejarah Perusahaan</h2>
                    </div>
                </div>

                <div class="row g-4 g-lg-5 align-items-start">
                    <div class="col-lg-5">
                        <div class="history-photo">
                            <img src="{{ asset('images/hero.png') }}"
                                alt="Foto karyawan {{ $siteName }}"
                                class="frame-img"
                                loading="lazy"
                                data-lightbox="{{ asset('images/hero.png') }}"
                                style="cursor: zoom-in;">
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="prose prose--lg">{!! str($company->company_history)->sanitizeHtml() !!}</div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if ($achievements->isNotEmpty())
        <section class="section section--tint">
            <div class="container">
                <div class="section-head">
                    <div>
                        <span class="eyebrow-line">Prestasi & Penghargaan</span>
                        <h2 class="section-title">Pencapaian Perusahaan</h2>
                    </div>
                </div>

                <x-slider>
                    @foreach ($achievements as $item)
                        <div class="slider-item slider-item--lg">
                            <article class="achv-card">
                                <div class="achv-card__media">
                                    @if (! empty($item['photo_achievement']))
                                        <div class="achv-card__bg"
                                            style="background-image: url('{{ asset('storage/' . $item['photo_achievement']) }}')"
                                            aria-hidden="true"></div>
                                        <img src="{{ asset('storage/' . $item['photo_achievement']) }}"
                                            alt="{{ $item['title_achievement'] }}"
                                            loading="lazy"
                                            data-lightbox="{{ asset('storage/' . $item['photo_achievement']) }}">
                                    @else
                                        <div class="achv-card__empty" aria-hidden="true">
                                            <i class="bi bi-trophy"></i>
                                        </div>
                                    @endif
                                    @if (! empty($item['organizer_achievement']))
                                        <span class="card-chip">{{ $item['organizer_achievement'] }}</span>
                                    @endif
                                </div>

                                <div class="achv-card__body">
                                    @if (! empty($item['event_achievement']))
                                        <div class="achv-card__event">
                                            <i class="bi bi-calendar-event" aria-hidden="true"></i>
                                            <span>{{ $item['event_achievement'] }}</span>
                                        </div>
                                    @endif

                                    <h3 class="achv-card__title">
                                        <span>{{ $item['title_achievement'] }}</span>
                                    </h3>

                                    @if (! empty($item['description_achievement']))
                                        <p class="achv-card__desc">{{ $item['description_achievement'] }}</p>
                                    @endif
                                </div>
                            </article>
                        </div>
                    @endforeach
                </x-slider>
            </div>
        </section>
    @endif

    @if ($hasVision || $hasMission || $hasValue)
        <section class="section">
            <div class="container">
                <div class="section-head">
                    <div>
                        <span class="eyebrow-line">Komitmen Organisasi</span>
                        <h2 class="section-title">Visi, Misi &amp; Nilai Perusahaan</h2>
                    </div>
                </div>

                <div class="triptych">
                    @foreach ([
                        ['Visi Perusahaan', $hasVision, $company?->company_vision, 'bi-eye', 'blue'],
                        ['Misi Perusahaan', $hasMission, $company?->company_mission, 'bi-flag', 'yellow'],
                        ['Nilai Perusahaan', $hasValue, $company?->company_value, 'bi-gear', 'blue'],
                    ] as [$label, $show, $content, $icon, $tone])
                        @if ($show)
                            <div class="triptych__cell">
                                <h3 class="triptych__title">
                                    <span class="triptych__icon triptych__icon--{{ $tone }}" aria-hidden="true">
                                        <i class="bi {{ $icon }}"></i>
                                    </span>
                                    {{ $label }}
                                </h3>
                                <div class="prose">{!! str($content)->sanitizeHtml() !!}</div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($gallery)
        <section class="section section--tint">
            <div class="container">
                <div class="section-head">
                    <div>
                        <span class="eyebrow-line">Dokumentasi</span>
                        <h2 class="section-title">Galeri Perusahaan</h2>
                    </div>
                </div>

                <x-slider>
                    @foreach ($gallery as $path)
                        <div class="slider-card" data-lightbox="{{ asset('storage/' . $path) }}">
                            <img src="{{ asset('storage/' . $path) }}" alt="Galeri {{ $siteName }}" loading="lazy">
                            <div class="slider-card-overlay"><i class="bi bi-zoom-in" aria-hidden="true"></i></div>
                        </div>
                    @endforeach
                </x-slider>
            </div>
        </section>
    @endif

    @if ($employees->isNotEmpty())
        <section class="section">
            <div class="container">
                <div class="section-head">
                    <div>
                        <span class="eyebrow-line">Sumber Daya Manusia</span>
                        <h2 class="section-title">Tim Kami</h2>
                    </div>
                </div>

                <x-slider>
                    @foreach ($employees as $employee)
                        <div class="slider-item slider-item--sm">
                            <div class="person">
                                @if (! empty($employee['photo']))
                                    <img src="{{ asset('storage/' . $employee['photo']) }}" alt="{{ $employee['name'] }}"
                                         class="person__photo" loading="lazy"
                                         data-lightbox="{{ asset('storage/' . $employee['photo']) }}">
                                @else
                                    <span class="person__photo person__photo--empty" aria-hidden="true">
                                        {{ mb_strtoupper(mb_substr($employee['name'], 0, 1)) }}
                                    </span>
                                @endif
                                <h3 class="person__name">{{ $employee['name'] }}</h3>
                                @if (! empty($employee['position']))
                                    <span class="person__role">{{ $employee['position'] }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </x-slider>
            </div>
        </section>
    @endif

    @include('public.partials.branches', [
        'branches' => $branches,
        'slider' => true,
        'eyebrow' => 'Jaringan Operasional',
        'bg' => 'section--tint',
    ])
    @include('public.partials.clients', [
        'clients' => $clients,
        'eyebrow' => 'Kepercayaan & Kolaborasi',
    ])

    <section class="cta-band">
        <div class="container cta-band__inner">
            <div>
                <h2>Ada yang ingin Anda Tanyakan kepada kami?</h2>
                <p>Hubungi tim kami untuk mendapatkan informasi mengenai produk, layanan distribusi, kebutuhan ban, atau peluang kerja sama bisnis.</p>
            </div>
            <a href="{{ url('/kontak') }}" class="btn btn-sbn">
                <i class="bi bi-envelope me-2" aria-hidden="true"></i>Hubungi Kami
            </a>
        </div>
    </section>
@endsection
