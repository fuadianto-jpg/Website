

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Preserve Title Case for the Home page section tabs in every browser.
document.addEventListener('DOMContentLoaded', () => {
    const labels = {
        'About us': 'About Us',
        'Contact us': 'Contact Us',
    };

    document.querySelectorAll('.home-section-tabs a').forEach((link) => {
        const current = link.textContent.trim();
        if (labels[current]) link.textContent = labels[current];
    });
});
