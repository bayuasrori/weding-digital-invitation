import './bootstrap';

const initScrollReveal = () => {
    const revealItems = document.querySelectorAll('.reveal');

    if (!revealItems.length || !('IntersectionObserver' in window)) {
        revealItems.forEach((item) => item.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        {
            rootMargin: '0px 0px -10% 0px',
            threshold: 0.15,
        },
    );

    revealItems.forEach((item) => observer.observe(item));
};

document.addEventListener('DOMContentLoaded', initScrollReveal);
document.addEventListener('livewire:navigated', initScrollReveal);
