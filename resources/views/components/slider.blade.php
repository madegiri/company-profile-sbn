@props(['trackClass' => ''])
<div class="slider-wrap">
    <button class="slider-nav slider-nav-prev" type="button" aria-label="Sebelumnya"><i class="bi bi-chevron-left" aria-hidden="true"></i></button>
    <div {{ $attributes->merge(['class' => 'slider-track ' . $trackClass]) }}>{{ $slot }}</div>
    <button class="slider-nav slider-nav-next" type="button" aria-label="Berikutnya"><i class="bi bi-chevron-right" aria-hidden="true"></i></button>
</div>
