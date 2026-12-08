@php
    $category = $product->productCategory;
    $facts = collect([
        'RIM' => $product->rim_size,
        'ASPECT RATIO' => $product->aspect_ratio,
        'SECTION WIDTH' => $product->section_width,
        'SPEED RATING' => $product->speed_rating,
    ])->filter();
    $url = route('products.show', ['product' => $product->slug]);
@endphp

<article class="product-card">
    <a href="{{ $url }}" class="product-card__media" tabindex="-1" aria-hidden="true">
        @if ($product->product_thumbnail)
            <img src="{{ asset('storage/' . $product->product_thumbnail) }}" alt="" loading="lazy">
        @else
            <i class="bi bi-circle text-secondary fs-1" aria-hidden="true"></i>
        @endif
    </a>
    <div class="product-card__body">
        <div>
            <span class="eyebrow">{{ $category->brand->brand_name }} &middot; {{ $category->category_name }}</span>
        </div>
        <h3 class="product-card__name"><a href="{{ $url }}">{{ $product->product_name }}</a></h3>

        @if ($facts->isNotEmpty())
            <dl class="facts-grid">
                @foreach ($facts as $label => $value)
                    <div>
                        <dt>{{ $label }}</dt>
                        <dd>{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        @endif

        <a href="{{ $url }}" class="btn btn-sbn-outline w-100 mt-auto">
            Lihat Detail <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
        </a>
    </div>
</article>
