const menuToggle = document.querySelector('.menu-toggle');
const navLinks = document.querySelector('.nav-links');

menuToggle?.addEventListener('click', () => {
    const isOpen = navLinks?.classList.toggle('open') ?? false;
    menuToggle.setAttribute('aria-expanded', String(isOpen));
    menuToggle.setAttribute('aria-label', isOpen ? 'Cerrar menú' : 'Abrir menú');
});

navLinks?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
        navLinks.classList.remove('open');
        menuToggle?.setAttribute('aria-expanded', 'false');
        menuToggle?.setAttribute('aria-label', 'Abrir menú');
    });
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && navLinks?.classList.contains('open')) {
        navLinks.classList.remove('open');
        menuToggle?.setAttribute('aria-expanded', 'false');
        menuToggle?.setAttribute('aria-label', 'Abrir menú');
        menuToggle?.focus();
    }
});

document.querySelectorAll('[data-logo-upload]').forEach((logoFileInput) => {
    if (!(logoFileInput instanceof HTMLInputElement)) {
        return;
    }

    const logoPreviewSelector = logoFileInput.dataset.previewTarget;
    const removeLogoSelector = logoFileInput.dataset.removeTarget;
    const logoPreview = logoPreviewSelector ? document.querySelector(logoPreviewSelector) : null;
    const removeLogoInput = removeLogoSelector ? document.querySelector(removeLogoSelector) : null;
    let logoPreviewObjectUrl;

    if (!(logoPreview instanceof HTMLImageElement)) {
        return;
    }

    logoFileInput.addEventListener('change', () => {
        const logoFile = logoFileInput.files?.[0];
        if (!logoFile) {
            return;
        }

        if (logoPreviewObjectUrl) {
            URL.revokeObjectURL(logoPreviewObjectUrl);
        }

        logoPreviewObjectUrl = URL.createObjectURL(logoFile);
        logoPreview.src = logoPreviewObjectUrl;
        logoPreview.hidden = false;

        if (removeLogoInput instanceof HTMLInputElement) {
            removeLogoInput.checked = false;
        }
    });
});

const packageSelect = document.querySelector('#package_id');
const travelerInput = document.querySelector('#travelers');
const reservationEstimate = document.querySelector('#reservation-estimate');

const updateReservationEstimate = () => {
    if (
        !(packageSelect instanceof HTMLSelectElement)
        || !(travelerInput instanceof HTMLInputElement)
        || !(reservationEstimate instanceof HTMLElement)
    ) {
        return;
    }

    const selectedOption = packageSelect.selectedOptions[0];
    const price = Number(selectedOption?.dataset.price);
    const maxTravelers = Number(selectedOption?.dataset.maxTravelers);
    const travelers = Number(travelerInput.value);

    travelerInput.max = maxTravelers > 0 ? String(maxTravelers) : '1000';

    if (!selectedOption?.value || !Number.isFinite(price) || travelers < 1) {
        reservationEstimate.textContent = 'Elige un paquete para calcular el total estimado en USD.';
        return;
    }

    if (maxTravelers > 0 && travelers > maxTravelers) {
        reservationEstimate.textContent = `Este paquete admite máximo ${maxTravelers} viajeros.`;
        return;
    }

    const total = new Intl.NumberFormat('es-MX', {
        style: 'currency',
        currency: 'USD',
    }).format(price * travelers);

    reservationEstimate.textContent = `Total estimado para ${travelers} ${travelers === 1 ? 'viajero' : 'viajeros'}: ${total}`;
};

packageSelect?.addEventListener('change', updateReservationEstimate);
travelerInput?.addEventListener('input', updateReservationEstimate);
updateReservationEstimate();

const heroMediaSlides = [...document.querySelectorAll('[data-hero-slide]')];
const heroCopySlides = [...document.querySelectorAll('[data-hero-copy]')];
const heroDots = [...document.querySelectorAll('[data-hero-dot]')];
const heroTripCard = document.querySelector('[data-hero-card]');
const heroContent = document.querySelector('.hero-content');

if (heroMediaSlides.length > 1 || heroCopySlides.length > 1) {
    let currentHeroSlide = 0;
    let heroTimer;
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const showHeroSlide = (nextIndex) => {
        const count = Math.max(heroMediaSlides.length, heroCopySlides.length);
        if (count < 2) {
            return;
        }

        const normalizedIndex = (nextIndex + count) % count;
        heroMediaSlides.forEach((slide, index) => {
            slide.classList.toggle('is-active', index === normalizedIndex);
            slide.classList.toggle('is-leaving', index === currentHeroSlide && index !== normalizedIndex);
        });
        heroCopySlides.forEach((slide, index) => {
            slide.classList.toggle('is-active', index === normalizedIndex);
        });
        if (heroTripCard && heroCopySlides[normalizedIndex]) {
            const showCard = heroCopySlides[normalizedIndex].dataset.showCard === '1';
            heroTripCard.classList.toggle('is-hidden-by-setting', !showCard);
        }
        if (heroContent) {
            const activeCopy = heroCopySlides[normalizedIndex];
            const showText = activeCopy?.dataset.showText === '1';
            const showCard = activeCopy?.dataset.showCard === '1';
            heroContent.classList.toggle('is-image-only', !showText && !showCard);
        }
        heroDots.forEach((dot, index) => {
            dot.classList.toggle('is-active', index === normalizedIndex);
            dot.setAttribute('aria-current', index === normalizedIndex ? 'true' : 'false');
        });
        currentHeroSlide = normalizedIndex;
    };

    const restartHeroTimer = () => {
        window.clearInterval(heroTimer);
        heroTimer = window.setInterval(() => {
            showHeroSlide(currentHeroSlide + 1);
        }, 6500);
    };

    heroDots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            showHeroSlide(index);
            restartHeroTimer();
        });
    });

    if (!prefersReducedMotion) {
        restartHeroTimer();
    }
}

    const adminSidebarToggle = document.querySelector('[data-admin-sidebar-toggle]');
    const adminSidebarClose = document.querySelector('[data-admin-sidebar-close]');

    const setAdminSidebarOpen = (isOpen) => {
        document.body.classList.toggle('admin-sidebar-open', isOpen);
        adminSidebarToggle?.setAttribute('aria-expanded', String(isOpen));
        adminSidebarToggle?.setAttribute('aria-label', isOpen ? 'Cerrar menú' : 'Abrir menú');
    };

    adminSidebarToggle?.addEventListener('click', () => {
        setAdminSidebarOpen(!document.body.classList.contains('admin-sidebar-open'));
    });
    adminSidebarClose?.addEventListener('click', () => setAdminSidebarOpen(false));

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && document.body.classList.contains('admin-sidebar-open')) {
            setAdminSidebarOpen(false);
            adminSidebarToggle?.focus();
        }
    });
