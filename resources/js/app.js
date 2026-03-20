import './bootstrap';

import Alpine from 'alpinejs';

document.addEventListener('alpine:init', () => {
    Alpine.store('fontSize', {
        scale: parseFloat(localStorage.getItem('trorkol-font-scale') || '1'),
        min: 0.8,
        max: 1.4,
        step: 0.1,

        init() {
            this.apply();
        },

        increase() {
            if (this.scale < this.max) {
                this.scale = Math.min(this.scale + this.step, this.max);
                this.apply();
            }
        },

        decrease() {
            if (this.scale > this.min) {
                this.scale = Math.max(this.scale - this.step, this.min);
                this.apply();
            }
        },

        apply() {
            this.scale = parseFloat(this.scale.toFixed(1));
            localStorage.setItem('trorkol-font-scale', this.scale.toString());
            document.documentElement.style.setProperty('--font-scale', this.scale.toString());
        },

        get atMin() { return this.scale <= this.min; },
        get atMax() { return this.scale >= this.max; },
        get label() { return Math.round(this.scale * 100) + '%'; },
    });
});

Alpine.start();

