import './bootstrap';

import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import AOS from 'aos';
import L from 'leaflet';

// Alpine.js — dipakai oleh navbar (dropdown, mobile drawer, scroll state)
// dan accordion FAQ (x-collapse) di halaman detail program.
Alpine.plugin(collapse);
window.Alpine = Alpine;
Alpine.start();

// AOS — scroll reveal animation, di-init dari layout setelah DOM siap
// supaya bisa menghormati prefers-reduced-motion.
window.AOS = AOS;

// Leaflet — dipakai di halaman jalur evakuasi untuk peta interaktif.
window.L = L;
