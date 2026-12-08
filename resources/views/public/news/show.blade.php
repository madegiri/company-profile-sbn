@extends('layouts.public')

@php
    $gallery = array_values(array_filter($news->news_gallery ?? []));
    $description = $news->excerpt(155);
@endphp

@section('title', $news->news_title)
@if (filled($description))
    @section('meta_description', $description)
@endif

@section('content')

    <article class="section">
        <div class="container">
            <div class="article-meta">
                @if ($news->user)
                    <span class="by"><i class="bi bi-person" aria-hidden="true"></i> {{ $news->user->name }}</span>
                    <span class="sep" aria-hidden="true"></span>
                @endif
                <span class="meta"><i class="bi bi-calendar3" aria-hidden="true"></i> {{ $news->publishedDate() }}</span>
            </div>
            <h1 class="article-title">{{ $news->news_title }}</h1>

            @if ($news->news_thumbnail && $gallery)
                <div class="row g-3 g-lg-4 news-hero">
                    <div class="col-lg-8">
                        <div class="article-hero-wrap">
                            <span class="card-chip">Berita</span>
                            <img src="{{ asset('storage/' . $news->news_thumbnail) }}" alt="{{ $news->news_title }}"
                                 class="article-hero" data-lightbox="{{ asset('storage/' . $news->news_thumbnail) }}">
                        </div>
                    </div>
                    <div class="col-lg-4 news-hero__side">
                        <div class="vgallery" data-vgallery>
                            <button class="vgallery__nav" type="button" data-dir="-1" aria-label="Sebelumnya">
                                <i class="bi bi-chevron-up icon-v" aria-hidden="true"></i>
                                <i class="bi bi-chevron-left icon-h" aria-hidden="true"></i>
                            </button>
                            <div class="vgallery__track">
                                @foreach ($gallery as $path)
                                    <div class="vgallery__item" data-lightbox="{{ asset('storage/' . $path) }}">
                                        <img src="{{ asset('storage/' . $path) }}" alt="Galeri {{ $news->news_title }}" loading="lazy">
                                        <div class="slider-card-overlay"><i class="bi bi-zoom-in" aria-hidden="true"></i></div>
                                    </div>
                                @endforeach
                            </div>
                            <button class="vgallery__nav" type="button" data-dir="1" aria-label="Berikutnya">
                                <i class="bi bi-chevron-down icon-v" aria-hidden="true"></i>
                                <i class="bi bi-chevron-right icon-h" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @elseif ($news->news_thumbnail)
                <div class="news-hero">
                    <div class="article-hero-wrap">
                        <span class="card-chip">Berita</span>
                        <img src="{{ asset('storage/' . $news->news_thumbnail) }}" alt="{{ $news->news_title }}"
                             class="article-hero" data-lightbox="{{ asset('storage/' . $news->news_thumbnail) }}">
                    </div>
                </div>
            @elseif ($gallery)
                <div class="news-hero">
                    <x-gallery-carousel :images="$gallery" id="newsGallery" />
                </div>
            @endif

            <div class="prose prose--article">{!! str($news->news_desc)->sanitizeHtml() !!}</div>
        </div>
    </article>

    @if (($otherNews ?? collect())->isNotEmpty())
        <section class="section section--tint">
            <div class="container">
                <div class="section-head">
                    <div>
                        <span class="eyebrow-line">Informasi &amp; Pembaruan</span>
                        <h2 class="section-title">Berita Lainnya</h2>
                    </div>
                    <a href="{{ route('news.index') }}" class="btn btn-sbn-outline btn-sm">
                        Semua Berita <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                    </a>
                </div>

                <div class="row g-4">
                    @foreach ($otherNews as $item)
                        <div class="col-md-6 col-lg-4">
                            @include('public.partials.news-card', ['news' => $item])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
