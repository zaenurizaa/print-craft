// Motion — micro-animations untuk PrintCraft
import { animate, stagger, inView } from 'motion';

// Entrance animation untuk cards saat halaman load
document.addEventListener('DOMContentLoaded', () => {
    // Stat cards
    const statCards = document.querySelectorAll('[data-motion="card"]');
    if (statCards.length) {
        animate(
            statCards,
            { opacity: [0, 1], y: [8, 0] },
            { duration: 0.22, delay: stagger(0.04), easing: 'ease-out' }
        );
    }

    // Rows in tables (inView — hanya animate saat masuk viewport)
    const tableRows = document.querySelectorAll('[data-motion="row"]');
    tableRows.forEach((row) => {
        inView(row, () => {
            animate(row, { opacity: [0, 1] }, { duration: 0.15, easing: 'ease-out' });
        }, { margin: '0px 0px -20px 0px' });
    });

    // Status bar segments
    const bars = document.querySelectorAll('[data-motion="bar"]');
    if (bars.length) {
        animate(
            bars,
            { scaleX: [0, 1] },
            { duration: 0.4, delay: stagger(0.05), easing: [0.25, 0, 0, 1], transformOrigin: 'left' }
        );
    }
});
