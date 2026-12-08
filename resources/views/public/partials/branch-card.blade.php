<article class="content-card branch-card">
    <div class="content-card-thumb">
        <span class="card-chip">Cabang</span>
        @if ($branch->branch_photo)
            <img src="{{ asset('storage/' . $branch->branch_photo) }}" alt="{{ $branch->branch_name }}"
                 loading="lazy" data-lightbox="{{ asset('storage/' . $branch->branch_photo) }}">
        @else
            <div class="content-card-thumb-placeholder"><i class="bi bi-building" aria-hidden="true"></i></div>
        @endif
    </div>
    <div class="content-card-body">
        <h3 class="content-card-title">{{ $branch->branch_name }}</h3>

        <div class="info-row">
            <span class="info-ic"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
            <div>
                <span class="field-label">Alamat</span>
                <p class="field-value">{!! nl2br(e($branch->branch_address)) !!}</p>
            </div>
        </div>

        @if ($branch->branch_phone)
            <div class="info-row">
                <span class="info-ic"><i class="bi bi-telephone" aria-hidden="true"></i></span>
                <div>
                    <span class="field-label">Telepon</span>
                    <p class="field-value mono">
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $branch->branch_phone) }}">{{ $branch->branch_phone }}</a>
                    </p>
                </div>
            </div>
        @endif

        @if ($branch->branch_email)
            <div class="info-row">
                <span class="info-ic"><i class="bi bi-envelope" aria-hidden="true"></i></span>
                <div>
                    <span class="field-label">Email</span>
                    <p class="field-value">
                        <a href="mailto:{{ $branch->branch_email }}">{{ $branch->branch_email }}</a>
                    </p>
                </div>
            </div>
        @endif

        @if ($branch->branch_map_link)
            <div class="mt-auto pt-2">
                <a href="{{ $branch->branch_map_link }}" class="btn btn-sbn-outline btn-sm"
                   target="_blank" rel="noopener noreferrer">
                    <i class="bi bi-geo-alt me-1" aria-hidden="true"></i>Lihat Peta
                </a>
            </div>
        @endif
    </div>
</article>
