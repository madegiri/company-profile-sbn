
@php
    $featured = $featured ?? false;
    $title = Str::limit($news->news_title, $featured ? 120 : 65);
    $excerpt = Str::limit(html_entity_decode(strip_tags((string) $news->excerpt())), $featured ? 220 : 110);
@endphp

<a href="{{ route('news.show', ['news' => $news->slug]) }}"
   class="content-card {{ $featured ? 'content-card--wide' : '' }}"
   title="{{ $news->news_title }}">
    <div class="content-card-thumb">
        <span class="card-chip">Berita</span>
        @if ($news->news_thumbnail)
            <img src="{{ asset('storage/' . $news->news_thumbnail) }}" alt="{{ $news->news_title }}" loading="lazy">
        @else
            <div class="content-card-thumb-placeholder"><i class="bi bi-newspaper" aria-hidden="true"></i></div>
        @endif
    </div>
    <div class="content-card-body">
        <div class="date-badge">
            <i class="bi bi-calendar3" aria-hidden="true"></i> {{ $news->publishedDate() }}
        </div>
        <h3 class="content-card-title">{{ $title }}</h3>
        <p class="content-card-excerpt">{{ $excerpt }}</p>
        <span class="content-card-more">
            Baca selengkapnya <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </span>
    </div>
</a>
