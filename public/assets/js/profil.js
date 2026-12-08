const copyButton = document.getElementById('salin-nim');
const studentId = document.getElementById('nim-mahasiswa');
const copyStatus = document.getElementById('status-salin-nim');

copyButton.addEventListener('click', async () => {
    let copied = false;
    copyStatus.textContent = '';

    try {
        if (navigator.clipboard) {
            await navigator.clipboard.writeText(studentId.textContent.trim());
            copied = true;
        } else {
            // Laragon serves its .test host over HTTP, where the Clipboard API is unavailable.
            const selection = window.getSelection();
            const range = document.createRange();
            range.selectNodeContents(studentId);
            selection.removeAllRanges();
            selection.addRange(range);
            copied = document.execCommand('copy');
            if (copied) {
                selection.removeAllRanges();
            }
        }
    } catch {
        copied = false;
    }

    copyStatus.textContent = copied
        ? 'NIM disalin.'
        : 'Silakan pilih nomor NIM dan salin secara manual.';
});

copyButton.hidden = false;

const lanyard = document.querySelector('.id-lanyard');
const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
let startX = 0;
let angle = 0;

function settleLanyard() {
    const releaseAngle = angle;
    angle = 0;
    lanyard.style.transform = '';
    if (releaseAngle && !reducedMotion.matches) {
        lanyard.animate([
            { transform: 'rotate(' + releaseAngle + 'deg)' },
            { transform: 'rotate(' + (-releaseAngle * 0.28) + 'deg)', offset: 0.54 },
            { transform: 'rotate(0deg)' }
        ], { duration: 420, easing: 'ease-in-out' });
    }
}

lanyard.addEventListener('pointerdown', event => {
    if (!event.isPrimary || event.button !== 0 || reducedMotion.matches) return;
    for (const animation of lanyard.getAnimations()) animation.cancel();
    startX = event.clientX;
    lanyard.setPointerCapture(event.pointerId);
});

lanyard.addEventListener('pointermove', event => {
    if (!lanyard.hasPointerCapture(event.pointerId) || reducedMotion.matches) return;
    angle = Math.max(-12, Math.min(12, (startX - event.clientX) / 5));
    lanyard.style.transform = 'rotate(' + angle + 'deg)';
});

lanyard.addEventListener('lostpointercapture', settleLanyard);
lanyard.addEventListener('click', event => {
    if (event.detail === 0 && !reducedMotion.matches) {
        angle = 7;
        settleLanyard();
    }
});
