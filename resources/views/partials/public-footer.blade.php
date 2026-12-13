<footer class="site-footer">
    <div class="footer-container">
        <div class="footer-columns">
            <section class="footer-column footer-about" aria-labelledby="footer-brand-title">
                <h2 class="footer-heading" id="footer-brand-title">{{ mb_strtoupper($siteSettings->site_name) }}</h2>
                <p class="footer-description">
                    {{ $siteSettings->seo_description ?: 'Explora destinos y encuentra tu próximo viaje con '.$siteSettings->site_name.'.' }}
                </p>
                <div class="footer-socials" aria-label="Redes sociales">
                    @foreach ([
                        ['name' => 'Instagram', 'url' => $siteSettings->instagram_url, 'icon' => '◎'],
                        ['name' => 'Facebook', 'url' => $siteSettings->facebook_url, 'icon' => 'f'],
                        ['name' => 'YouTube', 'url' => $siteSettings->youtube_url, 'icon' => '▶'],
                        ['name' => 'TikTok', 'url' => $siteSettings->tiktok_url, 'icon' => '♪'],
                        ['name' => 'WhatsApp', 'url' => $siteSettings->whatsapp_url, 'icon' => '◉'],
                    ] as $social)
                        @if ($social['url'])
                            <a class="footer-social-link" href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social['name'] }}" title="{{ $social['name'] }}">
                                <span aria-hidden="true">{{ $social['icon'] }}</span>
                            </a>
                        @endif
                    @endforeach
                </div>
            </section>

            <nav class="footer-column footer-links" aria-labelledby="footer-links-title">
                <h2 class="footer-heading" id="footer-links-title">Enlaces rápidos</h2>
                <a href="{{ route('home') }}">Inicio</a>
                <a href="{{ route('packages.index') }}">Tours</a>
                <a href="{{ route('experiences.index') }}">Experiencias</a>
                <a href="{{ route('destinations.index') }}">Destinos</a>
                <a href="{{ route('contact') }}">Contacto</a>
                <a href="{{ route('about') }}">Nosotros</a>
                <a href="{{ route('customer.login') }}">Mi cuenta</a>
            </nav>

            <section class="footer-column footer-tours" aria-labelledby="footer-tours-title">
                <h2 class="footer-heading" id="footer-tours-title">Tours populares</h2>
                @forelse ($footerPackages as $package)
                    <a href="{{ route('packages.show', ['package' => $package->slug]) }}">{{ $package->name }}</a>
                @empty
                    <span class="footer-muted">Próximamente</span>
                @endforelse
            </section>

            <section class="footer-column footer-contact" aria-labelledby="footer-contact-title">
                <h2 class="footer-heading" id="footer-contact-title">Contacto</h2>
                @if ($siteSettings->contact_email)
                    <a class="footer-contact-item" href="mailto:{{ $siteSettings->contact_email }}">
                        <span class="footer-contact-icon" aria-hidden="true">✉</span>
                        <span>{{ $siteSettings->contact_email }}</span>
                    </a>
                @endif
                @if ($siteSettings->contact_phone)
                    <a class="footer-contact-item" href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings->contact_phone) }}">
                        <span class="footer-contact-icon" aria-hidden="true">☏</span>
                        <span>{{ $siteSettings->contact_phone }}</span>
                    </a>
                @endif
                @if ($siteSettings->whatsapp_url)
                    <a class="footer-contact-item" href="{{ $siteSettings->whatsapp_url }}" target="_blank" rel="noopener noreferrer">
                        <span class="footer-contact-icon" aria-hidden="true">◉</span>
                        <span>{{ $siteSettings->contact_phone ?: 'WhatsApp' }}</span>
                    </a>
                @endif
                @if ($siteSettings->contact_address)
                    <span class="footer-contact-item">
                        <span class="footer-contact-icon" aria-hidden="true">⌖</span>
                        <span>{{ $siteSettings->contact_address }}</span>
                    </span>
                @endif
            </section>
        </div>

        <section class="footer-payments" aria-labelledby="footer-payments-title">
            <h2 class="footer-heading" id="footer-payments-title">Acepta estos medios de pago</h2>
            <div class="footer-payment-methods">
                <span class="footer-payment-card footer-payment-visa">VISA</span>
                <span class="footer-payment-card footer-payment-yape">Yape</span>
                <span class="footer-payment-card footer-payment-plin">plin</span>
            </div>
        </section>

        <div class="footer-conduct">
            <div class="footer-conduct-badge" role="img" aria-label="Código de Conducta ESNNA. Protección contra la explotación infantil.">
                <svg viewBox="0 0 40 40" aria-hidden="true">
                    <path d="M20 3 34 8v10c0 9-5.8 15.5-14 19C11.8 33.5 6 27 6 18V8l14-5Z"/>
                    <path d="m13 20 5 5 10-11"/>
                </svg>
                <span>
                    <strong>Código de Conducta ESNNA</strong>
                    <small>Protección contra la explotación infantil</small>
                </span>
            </div>
        </div>

        <div class="footer-bottom">
            <p>{{ $siteSettings->footer_text ?: '© '.date('Y').' '.$siteSettings->site_name.'. Todos los derechos reservados.' }}</p>
        </div>
    </div>
    <a class="footer-back-to-top" href="#site-top" aria-label="Volver arriba">
        <span aria-hidden="true">↑</span>
    </a>
</footer>
