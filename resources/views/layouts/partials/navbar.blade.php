<nav class="navbar navbar-expand-lg site-nav sticky-top" id="mainNavbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
            @if ($company?->company_logo)
                <img src="{{ asset('storage/' . $company->company_logo) }}" alt="Logo {{ $siteName }}">
            @endif
            {{-- <span class="brand-name">{{ $siteName }}</span> --}}
        </a>

        <button class="navbar-toggler-custom" type="button"
                aria-controls="publicNavbar" aria-expanded="false" aria-label="Buka menu">
            <span></span><span></span><span></span>
        </button>

        <div class="nav-backdrop" aria-hidden="true"></div>

        {{-- class "collapse" dihapus: buka/tutup diatur JS sendiri --}}
        <div class="navbar-collapse" id="publicNavbar">
            {{-- Header panel (hanya mobile) --}}
            <div class="nav-panel__head">
                <a class="d-flex align-items-center gap-2 text-decoration-none" href="{{ url('/') }}">
                    @if ($company?->company_logo)
                        <img src="{{ asset('storage/' . $company->company_logo) }}" alt="" class="nav-panel__logo">
                    @endif
                    {{-- <span class="brand-name">{{ $siteName }}</span> --}}
                </a>
                <button class="nav-close" type="button" data-nav-close aria-label="Tutup menu">
                    <span></span><span></span><span></span>
                </button>
            </div>

            <ul class="navbar-nav ms-auto mb-lg-0 align-items-lg-center gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('tentang') ? 'active' : '' }}" href="{{ url('/tentang') }}">Tentang</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->is('produk*') ? 'active' : '' }}"
                    href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Produk
                        <i class="bi bi-chevron-down nav-chev"></i>
                    </a>
                    <div class="nav-sub">
                        <div class="nav-sub__clip">
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item dropdown-item--all {{ request()->is('produk') ? 'active' : '' }}"
                                    href="{{ url('/produk') }}">
                                        Semua Produk <i class="bi bi-arrow-right"></i>
                                    </a>
                                </li>
                                @if ($navBrands->isNotEmpty())
                                    <li><hr class="dropdown-divider"></li>
                                    @foreach ($navBrands as $brand)
                                        <li>
                                            <a class="dropdown-item {{ request()->is('produk/' . $brand->slug . '*') ? 'active' : '' }}"
                                            href="{{ url('/produk/' . $brand->slug) }}">
                                                @if ($brand->brand_logo)
                                                    <span class="dropdown-item__logo" aria-hidden="true">
                                                        <img src="{{ asset('storage/' . $brand->brand_logo) }}" alt="" loading="lazy">
                                                    </span>
                                                @endif
                                                <span>{{ $brand->brand_name }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                @endif
                            </ul>
                        </div>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('berita*') ? 'active' : '' }}" href="{{ url('/berita') }}">Berita</a>
                </li>
                <li class="nav-item nav-cta ms-lg-2">
                    <a class="btn btn-sbn btn-sm" href="{{ url('/kontak') }}">Hubungi Kami</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
