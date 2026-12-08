@if ($branches->isNotEmpty())
    <section class="section {{ $bg ?? '' }}">
        <div class="container">
            <div class="section-head">
                <div>
                    @if (! empty($eyebrow))
                        <span class="eyebrow-line">{{ $eyebrow }}</span>
                    @endif
                    <h2 class="section-title">Cabang Kami</h2>
                </div>
            </div>

            @if ($slider ?? false)
                <x-slider>
                    @foreach ($branches as $branch)
                        <div class="slider-item slider-item--lg">
                            @include('public.partials.branch-card', ['branch' => $branch])
                        </div>
                    @endforeach
                </x-slider>
            @else
                <div class="row g-4">
                    @foreach ($branches as $branch)
                        <div class="col-md-6 col-lg-4">
                            @include('public.partials.branch-card', ['branch' => $branch])
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif
