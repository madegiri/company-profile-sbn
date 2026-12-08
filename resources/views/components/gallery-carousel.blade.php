
@props(['images' => [], 'id' => 'galleryCarousel'])

@php $images = collect($images)->filter()->values(); @endphp

@if ($images->isNotEmpty())
    <div class="galeri-section">
        <div id="{{ $id }}" class="carousel slide" data-bs-ride="false">
            <div class="carousel-inner">
                @foreach ($images as $i => $path)
                    <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                        <img src="{{ asset('storage/' . $path) }}" class="galeri-carousel-img"
                             alt="Foto {{ $i + 1 }}" loading="lazy"
                             data-lightbox="{{ asset('storage/' . $path) }}">
                    </div>
                @endforeach
            </div>

            @if ($images->count() > 1)
                <button class="carousel-control-prev" type="button" data-bs-target="#{{ $id }}" data-bs-slide="prev" aria-label="Sebelumnya">
                    <span class="galeri-arrow"><i class="bi bi-chevron-left" aria-hidden="true"></i></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#{{ $id }}" data-bs-slide="next" aria-label="Berikutnya">
                    <span class="galeri-arrow"><i class="bi bi-chevron-right" aria-hidden="true"></i></span>
                </button>
                <span class="galeri-counter" data-counter-for="{{ $id }}">1 / {{ $images->count() }}</span>
            @endif
        </div>
    </div>
@endif
