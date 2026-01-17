import './bootstrap';
document.addEventListener('DOMContentLoaded', () => {
    const cta = document.getElementById('ctaButton');
    const text = cta.querySelector('.cta-text');

    window.addEventListener('scroll', () => {
        if (window.scrollY > 120) {
            // MODE IKON
            text.classList.add('hidden');
            cta.classList.remove('px-4', 'rounded-xl');
            cta.classList.add('px-3', 'rounded-full');
        } else {
            // MODE BUTTON
            text.classList.remove('hidden');
            cta.classList.remove('px-3', 'rounded-full');
            cta.classList.add('px-4', 'rounded-xl');
        }
    });
});

