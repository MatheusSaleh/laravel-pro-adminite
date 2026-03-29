import.meta.glob([
    '../img/**',
    '../fonts/**',
]);

import * as bootstrap from 'bootstrap'
window.bootstrap = bootstrap

import 'admin-lte'
import './overlayscrollbars.js';

import Alpine from 'alpinejs'

window.Alpine = Alpine
Alpine.start()
