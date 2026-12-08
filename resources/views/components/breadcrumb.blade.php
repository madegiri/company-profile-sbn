@props(['items', 'narrow' => false])
<div class="crumbs">
    <div class="container">
        @if ($narrow)<div class="row"><div class="col-lg-8 mx-auto">@endif
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    @foreach ($items as [$label, $url])
                        @if ($loop->last || ! $url)
                            <li class="breadcrumb-item active" aria-current="page"><span>{{ $label }}</span></li>
                        @else
                            <li class="breadcrumb-item"><a href="{{ $url }}">{{ $label }}</a></li>
                        @endif
                    @endforeach
                </ol>
            </nav>
        @if ($narrow)</div></div>@endif
    </div>
</div>
