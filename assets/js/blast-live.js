// Blast Live Page JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Get set name from URL parameter
    const urlParams = new URLSearchParams(window.location.search);
    const setName = urlParams.get('set');
    if (setName) {
        const blastLiveSetNameEl = document.getElementById('blastLiveSetName');
        if (blastLiveSetNameEl) {
            blastLiveSetNameEl.textContent = decodeURIComponent(setName);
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
    const blastLiveCodeEl = document.getElementById('blastLiveCode');
    if (blastLiveCodeEl) {
        blastLiveCodeEl.textContent = generateGameCode();
    }

    // Copy link functionality
    const blastLiveCopyLinkBtn = document.getElementById('blastLiveCopyLinkBtn');
    if (blastLiveCopyLinkBtn) {
        blastLiveCopyLinkBtn.addEventListener('click', function() {
            const gameCode = document.getElementById('blastLiveCode').textContent;
            const link = `https://quizlet.live/${gameCode}`;
            navigator.clipboard.writeText(link).then(function() {
                const btn = document.getElementById('blastLiveCopyLinkBtn');
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-check"></i> <span>Copied!</span>';
                setTimeout(function() {
                    btn.innerHTML = originalText;
                }, 2000);
            }).catch(function(err) {
                console.error('Failed to copy link:', err);
                // Fallback: select text
                const codeEl = document.getElementById('blastLiveCode');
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
    const blastLiveMuteBtn = document.getElementById('blastLiveMuteBtn');
    if (blastLiveMuteBtn) {
        blastLiveMuteBtn.addEventListener('click', function() {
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

