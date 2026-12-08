@php
    $address = $contact['address'] ?? null;
    $phone = $contact['phone'] ?? null;
    $email = $contact['email'] ?? null;
    $whatsapp = $contact['whatsapp'] ?? null;
    $socials = collect($contact['socials'] ?? [])->filter(fn ($social) => ! empty($social['url']));
    $brandsList = $navBrands ?? collect();

    $socialIcons = [
        'facebook' => 'bi-facebook',
        'instagram' => 'bi-instagram',
        'youtube' => 'bi-youtube',
        'x' => 'bi-twitter-x',
        'twitter' => 'bi-twitter-x',
        'tiktok' => 'bi-tiktok',
        'linkedin' => 'bi-linkedin',
        'whatsapp' => 'bi-whatsapp',
    ];
@endphp

<footer class="footer-main">
    <div class="container">
        <div class="footer-grid">

            <div>
                <div class="footer-brand">
                    @if ($company?->company_logo)
                        <img src="{{ asset('storage/' . $company->company_logo) }}" alt="Logo {{ $siteName }}">
                    @endif
                    <span class="footer-brand-name">{{ $siteName }}</span>
                </div>

                <p class="footer-desc">
                    Perdagangan suku cadang, aksesori kendaraan, serta layanan ritel otomotif seperti ban dan service kendaraan di Papua.
                </p>
                @if ($socials->isNotEmpty())
                    <div class="footer-socials">
                        @foreach ($socials as $social)
                            @php
                                $platform = strtolower($social['platform'] ?? '');
                                $label = $socialLabels[$social['platform'] ?? ''] ?? ($social['platform'] ?? 'Tautan');
                            @endphp
                            <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $label }}">
                                <i class="bi {{ $socialIcons[$platform] ?? 'bi-globe2' }}" aria-hidden="true"></i>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div>
                <h6 class="footer-col-title">Tautan Cepat</h6>
                <ul class="footer-links">
                    <li><a href="{{ url('/') }}">Beranda</a></li>
                    <li><a href="{{ url('/tentang') }}">Tentang</a></li>
                    <li><a href="{{ url('/produk') }}">Produk</a></li>
                    <li><a href="{{ url('/berita') }}">Berita</a></li>
                    <li><a href="{{ url('/kontak') }}">Kontak</a></li>
                </ul>
            </div>

            <div>
                <h6 class="footer-col-title">Produk</h6>
                <ul class="footer-links">
                    <li><a href="{{ url('/produk') }}">Semua Produk</a></li>
                    @foreach ($brandsList as $brand)
                        <li><a href="{{ url('/produk/' . $brand->slug) }}">{{ $brand->brand_name }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h6 class="footer-col-title">Kontak Kami</h6>
                <ul class="footer-contact">
                    @if ($address)
                        <li><span class="contact-icon"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i></span>
                            <span>{{ $address }}</span></li>
                    @endif
                    @if ($phone)
                        <li><span class="contact-icon"><i class="bi bi-telephone-fill" aria-hidden="true"></i></span>
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phone }}</a></li>
                    @endif
                    @if ($email)
                        <li><span class="contact-icon"><i class="bi bi-envelope-fill" aria-hidden="true"></i></span>
                            <a href="mailto:{{ $email }}">{{ $email }}</a></li>
                    @endif
                    @if ($whatsapp)
                        <li><span class="contact-icon"><i class="bi bi-whatsapp" aria-hidden="true"></i></span>
                            <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener noreferrer">{{ $whatsapp }}</a></li>
                    @endif
                </ul>
            </div>

        </div>
    </div>

    <div class="footer-bottom">
        <div class="container footer-bottom-inner">
            <p>&copy; {{ date('Y') }} {{ $siteName }}. Hak cipta dilindungi.</p>
        </div>
    </div>
</footer>
