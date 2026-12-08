@if ($clients->isNotEmpty())
    @php
        $repeat = max(1, (int) ceil(8 / $clients->count()));
        $duration = max(24, $clients->count() * $repeat * 6);
    @endphp

    <section class="section {{ $bg ?? '' }}">
        <div class="container">
            <div class="section-head">
                <div>
                    @if (! empty($eyebrow))
                        <span class="eyebrow-line">{{ $eyebrow }}</span>
                    @endif
                    <h2 class="section-title">Klien &amp; Mitra Bisnis</h2>
                </div>
            </div>
        </div>

        <div class="marquee" role="region" aria-label="Daftar klien dan mitra bisnis">
            <div class="marquee__track" style="--marquee-duration: {{ $duration }}s;">
                @for ($g = 0; $g < 2; $g++)
                    <ul class="marquee__group list-unstyled mb-0">
                        @for ($r = 0; $r < $repeat; $r++)
                            @foreach ($clients as $client)
                                @php $hidden = $g > 0 || $r > 0; @endphp
                                <li class="marquee__item"
                                    @if ($hidden) aria-hidden="true" @endif
                                    tabindex="0"
                                    data-bs-toggle="tooltip"
                                    data-bs-title="{{ $client->client_name }}">
                                    @if ($client->client_logo)
                                        <img src="{{ asset('storage/' . $client->client_logo) }}"
                                            alt="{{ $hidden ? '' : $client->client_name }}"
                                            loading="lazy" draggable="false">
                                    @else
                                        {{ $client->client_name }}
                                    @endif
                                </li>
                            @endforeach
                        @endfor
                    </ul>
                @endfor
            </div>
        </div>
    </section>
@endif
