import { createIcons, icons } from 'lucide';

window.initLucideIcons = () => {
    createIcons({ icons });
};

// Web Audio API synthesized clinic chime for patient calling (E5 -> C5)
window.playClinicChime = () => {
    try {
        const AudioCtx = window.AudioContext || window.webkitAudioContext;
        if (!AudioCtx) return;
        const ctx = new AudioCtx();

        const playTone = (freq, start, duration) => {
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();

            osc.type = 'sine';
            osc.frequency.setValueAtTime(freq, ctx.currentTime + start);

            gain.gain.setValueAtTime(0.001, ctx.currentTime + start);
            gain.gain.exponentialRampToValueAtTime(0.3, ctx.currentTime + start + 0.05);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + start + duration);

            osc.connect(gain);
            gain.connect(ctx.destination);

            osc.start(ctx.currentTime + start);
            osc.stop(ctx.currentTime + start + duration);
        };

        playTone(659.25, 0.0, 0.6); // E5
        playTone(523.25, 0.35, 0.8); // C5
    } catch (err) {
        console.warn('Audio chime unavailable', err);
    }
};

document.addEventListener('DOMContentLoaded', () => {
    window.initLucideIcons();
});
