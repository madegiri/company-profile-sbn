
@props(['title', 'subtitle' => null, 'items' => [], 'logo' => null])

<section class="page-hero">
    <div class="container">
        @if (count($items))
            <nav aria-label="breadcrumb">
                <ol class="hero-crumbs">
                    @foreach ($items as [$label, $url])
                        @if ($loop->last || ! $url)
                            <li class="is-active" aria-current="page">{{ $label }}</li>
                        @else
                            <li><a href="{{ $url }}">{{ $label }}</a></li>
                        @endif
                    @endforeach
                </ol>
            </nav>
        @endif

        <div class="page-hero__row">
            @if ($logo)
                <div class="page-hero__logo">
                    <img src="{{ $logo }}" alt="">
                </div>
            @endif
            <div>
                <h1>{{ $title }}</h1>
                @if ($subtitle)
                    <p>{{ $subtitle }}</p>
                @endif
            </div>
        </div>

        {{ $slot }}
    </div>
</section>
