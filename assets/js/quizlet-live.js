// Quizyall Live Page JavaScript

document.addEventListener('DOMContentLoaded', function () {
    // Get set name from URL parameter
    const urlParams = new URLSearchParams(window.location.search);
    const setName = urlParams.get('set');
    if (setName) {
        const liveSetNameEl = document.getElementById('liveSetName');
        if (liveSetNameEl) {
            liveSetNameEl.textContent = decodeURIComponent(setName);
        }
    }

    // Generate random game code
    function generateGameCode() {
        const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        let code = '';
        for (let i = 0; i < 7; i++) {
            if (i === 3) {
                code += '-';
            } else {
                code += chars.charAt(Math.floor(Math.random() * chars.length));
            }
        }
        return code;
    }

    // Set game code on load
    const liveCodeEl = document.getElementById('liveCode');
    if (liveCodeEl) {
        liveCodeEl.textContent = generateGameCode();
    }

    // Copy link functionality
    const liveCopyLinkBtn = document.getElementById('liveCopyLinkBtn');
    if (liveCopyLinkBtn) {
        liveCopyLinkBtn.addEventListener('click', function () {
            const gameCode = document.getElementById('liveCode').textContent;
            const link = `https://quizlet.live/${gameCode}`;
            navigator.clipboard.writeText(link).then(function () {
                const btn = document.getElementById('liveCopyLinkBtn');
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-check"></i> <span>Copied!</span>';
                setTimeout(function () {
                    btn.innerHTML = originalText;
                }, 2000);
            }).catch(function (err) {
                console.error('Failed to copy link:', err);
                // Fallback: select text
                const codeEl = document.getElementById('liveCode');
                if (codeEl) {
                    const range = document.createRange();
                    range.selectNode(codeEl);
                    window.getSelection().removeAllRanges();
                    window.getSelection().addRange(range);
                    alert('Code copied: ' + gameCode);
                }
            });
        });
    }

    // Mute button toggle
    const liveMuteBtn = document.getElementById('liveMuteBtn');
    if (liveMuteBtn) {
        liveMuteBtn.addEventListener('click', function () {
            const icon = this.querySelector('i');
            if (icon) {
                if (icon.classList.contains('bi-volume-up')) {
                    icon.classList.remove('bi-volume-up');
                    icon.classList.add('bi-volume-mute');
                } else {
                    icon.classList.remove('bi-volume-mute');
                    icon.classList.add('bi-volume-up');
                }
            }
        });
    }
});

