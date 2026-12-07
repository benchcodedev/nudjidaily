import Alpine from 'alpinejs';
import Swiper from 'swiper';
import { Navigation, Pagination, Keyboard, A11y } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/pagination';

// Expose Alpine globally for Blade templates
window.Alpine = Alpine;

// Global Alpine store for quick cart badge / favorites / search modal
document.addEventListener('alpine:init', () => {
    Alpine.store('ui', {
        searchOpen: false,
        cartOpen: false,
        favorites: JSON.parse(localStorage.getItem('nudji_favorites') || '[]'),
        cart: JSON.parse(localStorage.getItem('nudji_cart') || '[]'),

        toggleFavorite(slug) {
            if (this.favorites.includes(slug)) {
                this.favorites = this.favorites.filter((item) => item !== slug);
            } else {
                this.favorites.push(slug);
            }
            localStorage.setItem('nudji_favorites', JSON.stringify(this.favorites));
        },

        isFavorite(slug) {
            return this.favorites.includes(slug);
        },

        addToCart(item) {
            const key = `${item.slug}__${item.packLabel}`;
            const existing = this.cart.find((c) => c.key === key);
            if (existing) {
                existing.qty += 1;
            } else {
                this.cart.push({
                    key,
                    slug: item.slug,
                    name: item.name,
                    packLabel: item.packLabel,
                    priceLabel: item.priceLabel,
                    qty: 1,
                });
            }
            localStorage.setItem('nudji_cart', JSON.stringify(this.cart));
            this.cartOpen = true;
        },

        updateQty(key, delta) {
            const existing = this.cart.find((c) => c.key === key);
            if (!existing) return;
            existing.qty += delta;
            if (existing.qty <= 0) {
                this.cart = this.cart.filter((c) => c.key !== key);
            }
            localStorage.setItem('nudji_cart', JSON.stringify(this.cart));
        },

        clearCart() {
            this.cart = [];
            localStorage.setItem('nudji_cart', JSON.stringify(this.cart));
        },

        get cartCount() {
            return this.cart.reduce((sum, item) => sum + item.qty, 0);
        },
    });
});

Alpine.start();

// Scroll reveal via IntersectionObserver (respects prefers-reduced-motion)
function initScrollReveal() {
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const elements = Array.from(document.querySelectorAll('[data-reveal]'));

    if (!elements.length) return;

    if (prefersReduced || !('IntersectionObserver' in window)) {
        elements.forEach((el) => el.classList.add('is-revealed'));
        return;
    }

    const revealVisibleOrPassed = () => {
        const triggerY = window.innerHeight * 0.98;
        elements.forEach((el) => {
            if (el.classList.contains('is-revealed')) return;
            const rect = el.getBoundingClientRect();
            if (rect.top <= triggerY) {
                el.classList.add('is-revealed');
            }
        });
    };

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting || entry.boundingClientRect.top <= window.innerHeight) {
                    entry.target.classList.add('is-revealed');
                    observer.unobserve(entry.target);
                }
            });
        },
        {
            threshold: 0.05,
            rootMargin: '0px 0px 40px 0px',
        }
    );

    elements.forEach((el) => observer.observe(el));
    revealVisibleOrPassed();

    window.addEventListener('scroll', revealVisibleOrPassed, { passive: true });
}

// Initialize all Flavors Swiper carousels
function initFlavorsSwiper() {
    const carousels = document.querySelectorAll('[data-flavors-swiper]');
    if (!carousels.length) return;

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    carousels.forEach((container) => {
        const initialSlide = Number(container.dataset.initialSlide ?? 1);
        const wrapper = container.closest('[data-flavors-carousel-root]');
        const prevEl = wrapper?.querySelector('[data-swiper-prev]');
        const nextEl = wrapper?.querySelector('[data-swiper-next]');
        const paginationEl = container.querySelector('.swiper-pagination');

        new Swiper(container, {
            modules: [Navigation, Pagination, Keyboard, A11y],
            centeredSlides: true,
            initialSlide,
            grabCursor: true,
            speed: prefersReduced ? 0 : 480,
            spaceBetween: 16,
            slidesPerView: 1.18,
            keyboard: {
                enabled: true,
            },
            a11y: {
                prevSlideMessage: 'Previous flavor',
                nextSlideMessage: 'Next flavor',
            },
            navigation: {
                prevEl,
                nextEl,
            },
            pagination: {
                el: paginationEl,
                clickable: true,
            },
            breakpoints: {
                640: {
                    slidesPerView: 1.65,
                    spaceBetween: 20,
                },
                768: {
                    slidesPerView: 2.2,
                    spaceBetween: 24,
                },
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 24,
                },
            },
        });
    });
}

function bootNudjiUi() {
    initScrollReveal();
    initFlavorsSwiper();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootNudjiUi);
} else {
    bootNudjiUi();
}
