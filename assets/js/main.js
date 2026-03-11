document.addEventListener('DOMContentLoaded', () => {
    const homeUrl = document.body ? document.body.getAttribute('data-home-url') : null;
    if (homeUrl) {
        const currentHref = window.location.href;
        let isReload = false;
        let hasNavInfo = false;

        if (window.performance && typeof window.performance.getEntriesByType === 'function') {
            const navEntries = window.performance.getEntriesByType('navigation');
            if (navEntries && navEntries.length) {
                hasNavInfo = true;
                isReload = navEntries[0].type === 'reload';
            }
        } else if (window.performance && window.performance.navigation) {
            hasNavInfo = true;
            isReload = window.performance.navigation.type === 1;
        }

        if (hasNavInfo && isReload) {
            const home = new URL(homeUrl, window.location.origin);
            const current = new URL(currentHref);
            const homePath = home.pathname.replace(/\/index\.php$/, '/');
            const currentPath = current.pathname.replace(/\/index\.php$/, '/');
            if (currentPath !== homePath) {
                window.location.replace(home.href);
                return;
            }
        }
    }

    const toggle = document.querySelector('[data-menu-toggle]');
    const nav = document.querySelector('[data-main-nav]');
    if (toggle && nav) {
        toggle.addEventListener('click', () => nav.classList.toggle('open'));
    }

    const slides = Array.from(document.querySelectorAll('.hero-slide'));
    if (slides.length > 1) {
        let index = 0;
        const activate = (next) => {
            slides.forEach((slide, i) => slide.classList.toggle('active', i === next));
        };
        setInterval(() => {
            index = (index + 1) % slides.length;
            activate(index);
        }, 5000);
    }

    const thumbs = document.querySelectorAll('[data-gallery-thumb]');
    const mainImage = document.querySelector('[data-gallery-main]');
    thumbs.forEach((thumb) => {
        thumb.addEventListener('click', () => {
            if (!mainImage) return;
            const src = thumb.getAttribute('data-gallery-thumb');
            if (src) {
                mainImage.setAttribute('src', src);
            }
        });
    });

    const methodInputs = document.querySelectorAll('input[name="payment_method"]');
    const vodafoneBox = document.querySelector('[data-vodafone-fields]');
    const togglePaymentFields = () => {
        const active = document.querySelector('input[name="payment_method"]:checked');
        if (!active || !vodafoneBox) return;
        vodafoneBox.style.display = active.value === 'vodafone_cash' ? 'block' : 'none';
    };
    methodInputs.forEach((input) => input.addEventListener('change', togglePaymentFields));
    togglePaymentFields();

    const passwordToggles = document.querySelectorAll('[data-password-toggle]');
    const isArabic = (document.documentElement.lang || 'en').toLowerCase().startsWith('ar');
    const labels = isArabic
        ? { show: 'إظهار', hide: 'إخفاء', aria: 'إظهار أو إخفاء كلمة المرور' }
        : { show: 'Show', hide: 'Hide', aria: 'Show or hide password' };

    passwordToggles.forEach((button) => {
        const wrapper = button.closest('.password-toggle-wrap');
        const input = wrapper ? wrapper.querySelector('[data-password-input]') : null;
        if (!input) {
            return;
        }

        const sync = () => {
            const isHidden = input.type === 'password';
            button.textContent = isHidden ? labels.show : labels.hide;
            button.setAttribute('aria-label', labels.aria);
            button.setAttribute('aria-pressed', isHidden ? 'false' : 'true');
        };

        button.hidden = false;
        sync();

        button.addEventListener('click', () => {
            input.type = input.type === 'password' ? 'text' : 'password';
            sync();
            input.focus();
        });
    });
});
