/**
 * RsCards Maker — Admin JavaScript
 * Vanilla JS & WP Media Library integration.
 *
 * @since 1.2.0
 */

document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // 1. Category Filtering on Cards Grid
    const filterBtns = document.querySelectorAll('.rscards-filter-btn');
    const cardItems = document.querySelectorAll('.rscards-card-item');

    if (filterBtns.length > 0 && cardItems.length > 0) {
        filterBtns.forEach(function(btn) {
            btn.addEventListener('click', function() {
                filterBtns.forEach(function(b) { b.classList.remove('active'); });
                btn.classList.add('active');

                const filter = btn.getAttribute('data-filter');
                cardItems.forEach(function(card) {
                    if (filter === 'all' || card.getAttribute('data-category') === filter) {
                        card.style.display = 'flex';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    }

    // 2. Add New Custom Card Collapsible Toggle
    const toggleUploadFormBtn = document.getElementById('rscards-toggle-upload-card-btn');
    const uploadFormPanel = document.getElementById('rscards-upload-card-panel');
    if (toggleUploadFormBtn && uploadFormPanel) {
        toggleUploadFormBtn.addEventListener('click', function() {
            const isHidden = uploadFormPanel.style.display === 'none' || uploadFormPanel.style.display === '';
            uploadFormPanel.style.display = isHidden ? 'block' : 'none';
            toggleUploadFormBtn.textContent = isHidden ? '✕ Close Upload Form' : '+ Upload Custom Card Artwork';
            if (isHidden) {
                uploadFormPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        });
    }

    // 3. WP Media Uploader for Custom Card
    const uploadBtn = document.getElementById('rscards-upload-media-btn');
    const imgInput = document.getElementById('custom_card_image_url');
    const previewImg = document.getElementById('custom_card_image_preview');

    if (uploadBtn && imgInput && typeof wp !== 'undefined' && wp.media) {
        let customUploader;
        uploadBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (customUploader) {
                customUploader.open();
                return;
            }
            customUploader = wp.media({
                title: 'Select Greeting Card Artwork',
                button: { text: 'Use this Image' },
                multiple: false
            });
            customUploader.on('select', function() {
                const attachment = customUploader.state().get('selection').first().toJSON();
                imgInput.value = attachment.url;
                if (previewImg) {
                    previewImg.src = attachment.url;
                    previewImg.style.display = 'block';
                }
            });
            customUploader.open();
        });
    }

    // Pro White-Label Brand Logo Uploader
    const proLogoBtn = document.getElementById('rscards_pro_logo_btn');
    const proLogoInput = document.getElementById('rscards_pro_custom_logo');
    if (proLogoBtn && proLogoInput && typeof wp !== 'undefined' && wp.media) {
        let logoUploader;
        proLogoBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (logoUploader) {
                logoUploader.open();
                return;
            }
            logoUploader = wp.media({
                title: 'Select Brand Logo',
                button: { text: 'Use as Brand Logo' },
                multiple: false
            });
            logoUploader.on('select', function() {
                const attachment = logoUploader.state().get('selection').first().toJSON();
                proLogoInput.value = attachment.url;
            });
            logoUploader.open();
        });
    }

    // 4. Interactive Live Card Preview on Edit Page
    const liveText = document.getElementById('rscards-live-text');
    const liveCard = document.getElementById('rscards-live-card');
    const textInput = document.getElementById('custom_text');
    const colorInput = document.getElementById('text_color');
    const fontSelect = document.getElementById('font_family');
    const sizeInput = document.getElementById('font_size');

    if (liveText) {
        function updateTextSize() {
            if (!sizeInput) return;
            const baseSize = parseInt(sizeInput.value, 10) || 24;
            const cardWidth = (liveCard && liveCard.offsetWidth) ? liveCard.offsetWidth : 400;
            const scale = cardWidth / 800;
            const previewPx = Math.max(12, Math.round(baseSize * scale));
            liveText.style.fontSize = previewPx + 'px';
        }

        updateTextSize();
        window.addEventListener('resize', updateTextSize);

        if (textInput) {
            textInput.addEventListener('input', function() {
                liveText.innerHTML = textInput.value.replace(/\n/g, '<br>');
            });
        }

        if (colorInput) {
            colorInput.addEventListener('input', function() {
                liveText.style.color = colorInput.value;
            });
        }

        if (fontSelect) {
            fontSelect.addEventListener('change', function() {
                liveText.style.fontFamily = "'" + fontSelect.value + "', cursive, sans-serif";
            });
        }

        if (sizeInput) {
            sizeInput.addEventListener('input', updateTextSize);
        }
    }

    // 5. Admin Recipient Experience Animated Preview Modal
    const adminAnimBtn = document.getElementById('rscards-admin-anim-preview-btn');
    const previewModal = document.getElementById('rscard-preview-modal');
    const closeAnimBtn = document.getElementById('rscard-modal-close-btn');
    const closeActionBtn = document.getElementById('rscard-modal-close-action');

    const animEnvelope = document.getElementById('rscard-envelope-3d');
    const animFlapTop = document.getElementById('rscard-env-flap-top');
    const animCard = document.getElementById('rscard-modal-card');
    const animPlayBtn = document.getElementById('rscard-env-play-btn');
    const animReplayBtn = document.getElementById('rscard-replay-btn');
    const animCardText = document.getElementById('rscard-modal-card-text');
    const animCardSig = document.getElementById('rscard-modal-card-sig');
    const confettiCanvas = document.getElementById('rscard-modal-confetti');

    let animTimers = [];
    let audioCtx = null;
    let confettiActive = false;

    function clearAllAnimTimers() {
        animTimers.forEach(function(t) { clearTimeout(t); });
        animTimers = [];
    }

    function playChimeSound() {
        try {
            if (!audioCtx) {
                audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            }
            if (audioCtx.state === 'suspended') {
                audioCtx.resume();
            }
            var notes = [523.25, 659.25, 783.99, 1046.50];
            notes.forEach(function(freq, i) {
                var osc = audioCtx.createOscillator();
                var gain = audioCtx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(freq, audioCtx.currentTime + (i * 0.12));
                gain.gain.setValueAtTime(0.18, audioCtx.currentTime + (i * 0.12));
                gain.gain.exponentialRampToValueAtTime(0.0001, audioCtx.currentTime + (i * 0.12) + 1.6);
                osc.connect(gain);
                gain.connect(audioCtx.destination);
                osc.start(audioCtx.currentTime + (i * 0.12));
                osc.stop(audioCtx.currentTime + (i * 0.12) + 1.6);
            });
        } catch(e) {}
    }

    function triggerModalConfetti() {
        if (!confettiCanvas) return;
        var ctx = confettiCanvas.getContext('2d');
        confettiCanvas.width = confettiCanvas.offsetWidth || 800;
        confettiCanvas.height = confettiCanvas.offsetHeight || 460;

        var particles = [];
        var colors = ['#f59e0b', '#ef4444', '#10b981', '#3b82f6', '#ec4899', '#ffffff', '#ffd700'];

        for (var i = 0; i < 65; i++) {
            particles.push({
                x: confettiCanvas.width / 2,
                y: confettiCanvas.height / 2 + 30,
                r: Math.random() * 5 + 3,
                color: colors[Math.floor(Math.random() * colors.length)],
                vx: (Math.random() - 0.5) * 14,
                vy: (Math.random() - 0.8) * 12,
                gravity: 0.28,
                alpha: 1,
                decay: Math.random() * 0.015 + 0.01
            });
        }

        confettiActive = true;
        function render() {
            if (!confettiActive) return;
            ctx.clearRect(0, 0, confettiCanvas.width, confettiCanvas.height);
            var active = false;
            particles.forEach(function(p) {
                p.x += p.vx;
                p.y += p.vy;
                p.vy += p.gravity;
                p.alpha -= p.decay;
                if (p.alpha > 0) {
                    active = true;
                    ctx.save();
                    ctx.globalAlpha = p.alpha;
                    ctx.fillStyle = p.color;
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.restore();
                }
            });
            if (active) {
                requestAnimationFrame(render);
            } else {
                ctx.clearRect(0, 0, confettiCanvas.width, confettiCanvas.height);
                confettiActive = false;
            }
        }
        render();
    }

    function resetAnimationState() {
        clearAllAnimTimers();
        confettiActive = false;
        if (confettiCanvas) {
            var ctx = confettiCanvas.getContext('2d');
            ctx.clearRect(0, 0, confettiCanvas.width, confettiCanvas.height);
        }
        if (animEnvelope) animEnvelope.classList.remove('is-flipped', 'is-dismissed');
        if (animFlapTop) animFlapTop.classList.remove('is-open');
        if (animCard) animCard.classList.remove('is-extracted', 'is-centered');
        if (animPlayBtn) animPlayBtn.style.display = 'flex';
        if (animReplayBtn) animReplayBtn.style.display = 'none';
    }

    function startOpeningAnimation() {
        if (!animEnvelope || !animCard) return;
        clearAllAnimTimers();

        if (animPlayBtn) animPlayBtn.style.display = 'none';
        if (animReplayBtn) animReplayBtn.style.display = 'none';
        playChimeSound();

        animEnvelope.classList.add('is-flipped');

        animTimers.push(setTimeout(function() {
            if (animFlapTop) animFlapTop.classList.add('is-open');
        }, 750));

        animTimers.push(setTimeout(function() {
            if (animCard) animCard.classList.add('is-extracted');
        }, 1300));

        animTimers.push(setTimeout(function() {
            if (animEnvelope) animEnvelope.classList.add('is-dismissed');
            if (animCard) animCard.classList.add('is-centered');
            if (animReplayBtn) animReplayBtn.style.display = 'flex';
            triggerModalConfetti();
        }, 2150));
    }

    function openAdminPreviewModal() {
        if (!previewModal) return;

        // Synchronize text & font with current input values
        if (animCardText) {
            if (textInput) animCardText.textContent = textInput.value;
            if (colorInput) animCardText.style.color = colorInput.value;
            if (fontSelect) animCardText.style.fontFamily = "'" + fontSelect.value + "', cursive";
            if (sizeInput) animCardText.style.fontSize = Math.max(16, parseInt(sizeInput.value, 10) * 0.9) + 'px';
        }
        if (animCardSig) {
            if (colorInput) animCardSig.style.color = colorInput.value;
            if (fontSelect) animCardSig.style.fontFamily = "'" + fontSelect.value + "', cursive";
        }

        resetAnimationState();
        previewModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeAdminPreviewModal() {
        if (!previewModal) return;
        clearAllAnimTimers();
        resetAnimationState();
        previewModal.style.display = 'none';
        document.body.style.overflow = '';
    }

    if (adminAnimBtn) adminAnimBtn.addEventListener('click', openAdminPreviewModal);
    if (closeAnimBtn) closeAnimBtn.addEventListener('click', closeAdminPreviewModal);
    if (closeActionBtn) closeActionBtn.addEventListener('click', closeAdminPreviewModal);

    if (animPlayBtn) {
        animPlayBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            startOpeningAnimation();
        });
    }

    if (animReplayBtn) {
        animReplayBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            resetAnimationState();
            setTimeout(function() {
                startOpeningAnimation();
            }, 300);
        });
    }

    if (previewModal) {
        previewModal.addEventListener('click', function(e) {
            if (e.target === previewModal) closeAdminPreviewModal();
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && previewModal.style.display === 'flex') {
                closeAdminPreviewModal();
            }
        });
    }
});