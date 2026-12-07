import './bootstrap';
import { createIcons, icons } from 'lucide';
import AOS from 'aos';
import 'aos/dist/aos.css';

// Global Lucide Icons Initializer
export function initLucide() {
    createIcons({
        icons,
        attrs: {
            'stroke-width': 2,
            'stroke-linecap': 'round',
            'stroke-linejoin': 'round',
        }
    });
}

// Initialize on DOM load
document.addEventListener('DOMContentLoaded', () => {
    initLucide();
    
    AOS.init({
        duration: 750,
        easing: 'ease-out-cubic',
        once: true,
        offset: 60,
        delay: 50,
        disableMutationObserver: false,
    });
});

// Expose globally for dynamic Alpine/Livewire/DOM updates
window.lucide = {
    createIcons: initLucide,
    icons
};
window.initLucide = initLucide;
window.AOS = AOS;
