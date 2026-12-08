@extends('layouts.public')

@section('title', 'Berita')
@section('meta_description', 'Ikuti berita, kegiatan, dan informasi terbaru dari PT Sinar Ban Nusantara.')

@section('content')
    <x-page-hero
        title="Berita dan Informasi"
        subtitle="Ikuti berbagai kegiatan, informasi perusahaan, dan perkembangan terbaru dari {{ $siteName }}."
        :items="[['Beranda', url('/')], ['Berita', null]]" />

    <section class="section">
        <div class="container">
            @if ($news->isEmpty())
                <p class="text-center lead-muted py-5 mb-0">Belum ada berita.</p>
            @else
                <div class="row g-4">
                    @foreach ($news as $item)
                        <div class="col-md-6 col-lg-4">
                            @include('public.partials.news-card', ['news' => $item])
                        </div>
                    @endforeach
                </div>

                @include('public.partials.list-foot', ['items' => $news, 'noun' => 'artikel'])
            @endif
        </div>
    </section>
@endsection
