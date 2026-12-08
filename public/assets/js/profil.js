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
