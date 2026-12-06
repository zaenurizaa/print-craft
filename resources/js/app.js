import { animate, stagger, inView } from 'motion';

document.addEventListener('DOMContentLoaded', () => {
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!prefersReduced) {
        const statCards = document.querySelectorAll('[data-motion="card"]');
        if (statCards.length) {
            animate(
                statCards,
                { opacity: [0, 1], y: [8, 0] },
                { duration: 0.22, delay: stagger(0.04), easing: 'ease-out' }
            );
        }

        const flowCards = document.querySelectorAll('[data-motion="flow-card"]');
        if (flowCards.length) {
            animate(
                flowCards,
                { opacity: [0, 1], y: [6, 0] },
                { duration: 0.2, delay: stagger(0.03), easing: 'ease-out' }
            );
        }

        const tableRows = document.querySelectorAll('[data-motion="row"]');
        tableRows.forEach((row) => {
            inView(row, () => {
                animate(row, { opacity: [0, 1] }, { duration: 0.15, easing: 'ease-out' });
            }, { margin: '0px 0px -16px 0px' });
        });

        const bars = document.querySelectorAll('[data-motion="bar"]');
        if (bars.length) {
            animate(
                bars,
                { scaleX: [0, 1] },
                { duration: 0.38, delay: stagger(0.05), easing: [0.25, 0, 0, 1], transformOrigin: 'left' }
            );
        }
    } else {
        document.querySelectorAll('[data-motion]').forEach((el) => {
            el.style.opacity = '1';
            el.style.transform = 'none';
        });
    }

    // Debounced auto-search for inputs with [data-debounce-search]
    document.querySelectorAll('input[data-debounce-search]').forEach((input) => {
        let timer;
        input.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(() => {
                const form = input.closest('form');
                if (form) {
                    form.submit();
                }
            }, 320);
        });
    });
});

window.motionReveal = (el) => {
    if (!el || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }
    animate(el, { opacity: [0, 1], scale: [0.97, 1], y: [-4, 0] }, { duration: 0.16, easing: 'ease-out' });
};
