let audioCtx = null;

function bell(freq, start, dur, vol) {
    const t = audioCtx.currentTime + start;

    const osc = audioCtx.createOscillator();
    const gain = audioCtx.createGain();

    osc.type = "sine";
    osc.frequency.value = freq;

    gain.gain.setValueAtTime(0.0001, t);
    gain.gain.exponentialRampToValueAtTime(vol, t + 0.01);
    gain.gain.exponentialRampToValueAtTime(0.001, t + dur);

    osc.connect(gain);
    gain.connect(audioCtx.destination);

    osc.start(t);
    osc.stop(t + dur);
}

document.addEventListener("click", function (e) {
    if (!e.target.closest("button, a, input[type='submit']")) return;

    if (!audioCtx) {
        audioCtx = new (window.AudioContext || window.webkitAudioContext)();
    }
    if (audioCtx.state === "suspended") {
        audioCtx.resume();
    }

    // three bright bell notes going up (E6, G6, C7) plus a shimmer on top
    bell(1318.5, 0.00, 0.35, 0.18);
    bell(1567.98, 0.06, 0.35, 0.18);
    bell(2093.0, 0.12, 0.50, 0.16);
    bell(4186.0, 0.12, 0.30, 0.05);
});