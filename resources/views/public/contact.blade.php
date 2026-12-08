@extends('layouts.public')

@section('title', 'Kontak')
@section('meta_description', 'Hubungi PT Jasindo Trans Papua untuk informasi produk, distribusi ban, layanan otomotif, dan kerja sama bisnis.')

@section('content')
    @php
        $address = $contact['address'] ?? null;
        $phone = $contact['phone'] ?? null;
        $email = $contact['email'] ?? null;
        $whatsapp = preg_replace('/\D/', '', (string) ($contact['whatsapp'] ?? ''));

        $mapsUrl = $contact['maps_embed_url'] ?? null;
        $mapsHost = $mapsUrl ? parse_url($mapsUrl, PHP_URL_HOST) : null;
        $validMaps = $mapsUrl
            && str_starts_with($mapsUrl, 'https://')
            && $mapsHost
            && preg_match('/(^|\.)google\.com$/i', $mapsHost);

        $openMapUrl = $address
            ? 'https://www.google.com/maps/search/?api=1&query=' . urlencode(preg_replace('/\s+/', ' ', $address))
            : null;

        $hasCards = $address || $phone || $email || $whatsapp;
        $hasAny = $hasCards || $validMaps;
    @endphp

    <x-page-hero
        title="Hubungi Kami"
        subtitle="Punya pertanyaan mengenai produk, kebutuhan distribusi ban, atau peluang kerja sama? Silakan hubungi tim PT Jasindo Trans Papua melalui informasi kontak berikut."
        :items="[['Beranda', url('/')], ['Kontak', null]]" />

    @unless ($hasAny)
        <div class="container py-5 text-center lead-muted">
            <p class="mb-0">Informasi kontak belum tersedia.</p>
        </div>
    @endunless

    @if ($hasCards)
        <section class="section">
            <div class="container">
                <div class="section-head">
                    <div>
                        <span class="eyebrow-line">Informasi Kontak</span>
                        <h2 class="section-title">Hubungi {{ $siteName }}</h2>
                    </div>
                </div>

                <div class="row g-4 justify-content-center">
                    @if ($address)
                        <div class="col-sm-6 col-lg-3">
                            <div class="contact-card">
                                <div class="contact-ic"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i></div>
                                <div class="contact-label">Alamat</div>
                                <div class="contact-value">{!! nl2br(e($address)) !!}</div>
                            </div>
                        </div>
                    @endif

                    @if ($phone)
                        <div class="col-sm-6 col-lg-3">
                            <div class="contact-card">
                                <div class="contact-ic"><i class="bi bi-telephone-fill" aria-hidden="true"></i></div>
                                <div class="contact-label">Telepon</div>
                                <div class="contact-value">
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phone }}</a>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if ($email)
                        <div class="col-sm-6 col-lg-3">
                            <div class="contact-card">
                                <div class="contact-ic"><i class="bi bi-envelope-fill" aria-hidden="true"></i></div>
                                <div class="contact-label">Email</div>
                                <div class="contact-value">
                                    <a href="mailto:{{ $email }}">{{ $email }}</a>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if ($whatsapp)
                        <div class="col-sm-6 col-lg-3">
                            <div class="contact-card">
                                <div class="contact-ic"><i class="bi bi-whatsapp" aria-hidden="true"></i></div>
                                <div class="contact-label">WhatsApp</div>
                                <div class="contact-value">
                                    <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener noreferrer">{{ $whatsapp }}</a>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    @if ($validMaps)
        <section class="section {{ $hasCards ? 'section--tint' : '' }}">
            <div class="container">
                <div class="section-head">
                    <div>
                        <span class="eyebrow-line">Peta Lokasi</span>
                        <h2 class="section-title">Lokasi Kami</h2>
                    </div>
                    @if ($openMapUrl)
                        <a href="{{ $openMapUrl }}" class="btn btn-sbn-outline btn-sm"
                           target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-map me-2" aria-hidden="true"></i>Buka di Google Maps
                        </a>
                    @endif
                </div>

                <div class="maps-wrapper">
                    <iframe src="{{ $mapsUrl }}" title="Lokasi {{ $siteName }}" loading="lazy"
                            allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </section>
    @endif
@endsection
