@if ($products->isEmpty())
    <div class="text-center lead-muted py-5">
        <p class="mb-3">
            {{ $q ? 'Tidak ada produk yang cocok dengan pencarian "' . $q . '".' : 'Belum ada produk.' }}
        </p>
        @if ($q)
            <a href="{{ $resetUrl }}" class="btn btn-sbn-outline btn-sm">Hapus pencarian</a>
        @endif
    </div>
@else
    <div class="row g-4">
        @foreach ($products as $product)
            <div class="col-sm-6 col-lg-4">
                @include('public.partials.product-card', ['product' => $product])
            </div>
        @endforeach
    </div>

    @include('public.partials.list-foot', ['items' => $products, 'noun' => 'produk'])
@endif
