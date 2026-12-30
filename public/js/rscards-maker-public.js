/**
 * RsCards Maker — All-in-One Frontend JavaScript
 * Vanilla JS — Zero jQuery dependency.
 * Real-time live card preview, category filtering, scheduling toggle, AJAX sending, and client-side canvas download.
 *
 * @since 1.2.0
 */

document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    const container = document.querySelector('.rscards-app-container');
    if (!container) return;

    // Elements
    const filterBtns = container.querySelectorAll('.rscards-pill-btn');
    const thumbCards = container.querySelectorAll('.rscards-thumb-card');
    const previewFrame = document.getElementById('rscards-preview-frame');
    const previewMessage = document.getElementById('rscards-preview-message');
    const previewSender = document.getElementById('rscards-preview-sender');
    const selectedCardInput = document.getElementById('rscards-selected-card-id');

    const messageInput = document.getElementById('rscards-message-input');
    const senderNameInput = document.getElementById('rscards-sender-name');
    const fontSelect = document.getElementById('rscards-font-select');
    const textEffectSelect = document.getElementById('rscards-text-effect');
    const fontSizeSelect = document.getElementById('rscards-font-size');
    const colorPicker = document.getElementById('rscards-color-picker');
    const photoTrigger = document.getElementById('rscards-photo-card-trigger');
    const photoFileInput = document.getElementById('rscards-photo-file-input');
    const photoDataInput = document.getElementById('rscards-photo-data');

    // Timing Toggle
    const timingBtns = container.querySelectorAll('.rscards-timing-btn');
    const sendModeInput = document.getElementById('rscards-send-mode');
    const scheduleFieldRow = document.getElementById('rscards-schedule-field-row');
    const scheduleDateInput = document.getElementById('rscards-schedule-date');
    const submitLabel = document.getElementById('rscards-submit-label');

    // Actions & Alert
    const deliveryForm = document.getElementById('rscards-delivery-form');
    const submitBtn = document.getElementById('rscards-submit-btn');
    const downloadBtn = document.getElementById('rscards-download-btn');
    const alertBox = document.getElementById('rscards-ajax-alert');
    const exportCanvas = document.getElementById('rscards-export-canvas');

    // Share Success Elements
    const shareBox = document.getElementById('rscards-share-success-box');
    const shareHeadline = document.getElementById('rscards-share-headline');
    const shareLinkInput = document.getElementById('rscards-share-link-input');
    const copyLinkBtn = document.getElementById('rscards-copy-link-btn');
    const whatsappShareBtn = document.getElementById('rscards-whatsapp-share-btn');
    const previewLinkBtn = document.getElementById('rscards-preview-link-btn');

    let currentCardImgUrl = previewFrame ? previewFrame.style.backgroundImage.slice(5, -2) : '';

    // 1. Category Filters
    if (filterBtns.length > 0 && thumbCards.length > 0) {
        filterBtns.forEach(function(btn) {
            btn.addEventListener('click', function() {
                filterBtns.forEach(function(b) { b.classList.remove('active'); });
                btn.classList.add('active');

                const filter = btn.getAttribute('data-filter');
                thumbCards.forEach(function(card) {
                    if (filter === 'all' || card.getAttribute('data-category') === filter) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    }

    // 2. Card Selection
    thumbCards.forEach(function(card) {
        if (card.id === 'rscards-photo-card-trigger') {
            card.addEventListener('click', function() {
                if (photoFileInput) photoFileInput.click();
            });
            return;
        }

        card.addEventListener('keydown', function(e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); card.click(); } });
        card.addEventListener('click', function() {
            if (photoDataInput) photoDataInput.value = '';
            thumbCards.forEach(function(c) { c.classList.remove('active'); c.setAttribute('aria-pressed', 'false'); });
            card.classList.add('active');
            card.setAttribute('aria-pressed', 'true');

            const cardId = card.getAttribute('data-card-id');
            const imgUrl = card.getAttribute('data-img');
            const defaultMsg = card.getAttribute('data-default-msg');
            const definition = rsCardsData.cards[cardId] || {};
            if (fontSelect && fontSelect.dataset.userEdited !== 'true') fontSelect.value = definition.default_font || 'Dancing Script';

            if (selectedCardInput) selectedCardInput.value = cardId;
            currentCardImgUrl = imgUrl;

            if (previewFrame) {
                previewFrame.style.backgroundImage = "url('" + imgUrl + "')";
            }

            // Update text bounding box & styles for selected card
            const tTop = card.getAttribute('data-text-top');
            const tLeft = card.getAttribute('data-text-left');
            const tWidth = card.getAttribute('data-text-width');
            const tHeight = card.getAttribute('data-text-height');
            const defColor = card.getAttribute('data-default-color');
            const defSize = card.getAttribute('data-default-size');

            if (previewMessage) {
                if (tTop) previewMessage.style.top = tTop;
                if (tLeft) previewMessage.style.left = tLeft;
                if (tWidth) previewMessage.style.width = tWidth;
                if (tHeight) previewMessage.style.height = tHeight;
                if (defColor && (!colorPicker || colorPicker.dataset.userEdited !== 'true')) {
                    previewMessage.style.color = defColor;
                    if (colorPicker) colorPicker.value = defColor;
                }
                if (defSize && (!fontSizeSelect || fontSizeSelect.dataset.userEdited !== 'true')) {
                    previewMessage.style.fontSize = defSize + 'px';
                    if (fontSizeSelect) fontSizeSelect.value = defSize;
                }
            }

            // If message was unchanged from previous card's default, update it
            if (messageInput && (!messageInput.value || messageInput.dataset.userEdited !== 'true')) {
                messageInput.value = defaultMsg;
                if (previewMessage) previewMessage.textContent = defaultMsg;
            }
        });
    });

    if (photoFileInput) {
        photoFileInput.addEventListener('change', function(e) {
            const file = e.target.files && e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function(evt) {
                const base64 = evt.target.result;
                if (photoDataInput) photoDataInput.value = base64;
                currentCardImgUrl = base64;
                if (previewFrame) previewFrame.style.backgroundImage = "url('" + base64 + "')";
                thumbCards.forEach(function(c) { c.classList.remove('active'); c.setAttribute('aria-pressed', 'false'); });
                if (photoTrigger) {
                    photoTrigger.classList.add('active');
                    photoTrigger.setAttribute('aria-pressed', 'true');
                }
                renderPreview();
            };
            reader.readAsDataURL(file);
        });
    }

    // 3. Real-time Live Preview
    if (messageInput && previewMessage) {
        messageInput.addEventListener('input', function() {
            messageInput.dataset.userEdited = 'true';
            previewMessage.textContent = messageInput.value;
        });
    }

    if (senderNameInput && previewSender) {
        senderNameInput.addEventListener('input', function() {
            if (senderNameInput.value.trim().length > 0) {
                previewSender.textContent = '— ' + senderNameInput.value.trim();
            } else {
                previewSender.textContent = '';
            }
        });
    }

    if (fontSelect && previewMessage) {
        fontSelect.addEventListener('change', function() {
            fontSelect.dataset.userEdited = 'true';
            previewMessage.style.fontFamily = "'" + fontSelect.value + "', cursive, sans-serif";
        });
    }

    if (fontSizeSelect && previewMessage) {
        fontSizeSelect.addEventListener('change', function() {
            fontSizeSelect.dataset.userEdited = 'true';
            previewMessage.style.fontSize = fontSizeSelect.value + 'px';
        });
    }

    if (colorPicker && previewMessage) {
        colorPicker.addEventListener('input', function() {
            colorPicker.dataset.userEdited = 'true';
            previewMessage.style.color = colorPicker.value;
            if (previewSender) previewSender.style.color = colorPicker.value;
        });
    }

    // 4. Delivery Timing Toggle (Instant vs Scheduled)
    if (timingBtns.length > 0) {
        timingBtns.forEach(function(btn) {
            btn.addEventListener('click', function() {
                timingBtns.forEach(function(b) { b.classList.remove('active'); });
                btn.classList.add('active');

                const mode = btn.getAttribute('data-mode');
                if (sendModeInput) sendModeInput.value = mode;

                if (mode === 'scheduled') {
                    if (scheduleFieldRow) scheduleFieldRow.style.display = 'block';
                    if (scheduleDateInput) scheduleDateInput.required = true;
                    if (submitLabel) submitLabel.textContent = 'Schedule Card for Delivery 📅';
                } else {
                    if (scheduleFieldRow) scheduleFieldRow.style.display = 'none';
                    if (scheduleDateInput) scheduleDateInput.required = false;
                    if (submitLabel) submitLabel.textContent = 'Send Card via Email 💌';
                }
            });
        });
    }

    // 5. AJAX Form Submission
    if (deliveryForm && submitBtn) {
        deliveryForm.addEventListener('submit', function(e) {
            e.preventDefault();

            if (shareBox) shareBox.style.display = 'none';
            // Clear previous alerts
            if (alertBox) {
                alertBox.style.display = 'none';
                alertBox.className = 'rscards-alert';
            }

            const isScheduled = sendModeInput && sendModeInput.value === 'scheduled';
            const originalBtnHtml = submitBtn.innerHTML;

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="rscards-spinner"></span> ' + (isScheduled ? rsCardsData.i18n.scheduling : rsCardsData.i18n.sending);

            const formData = new FormData(deliveryForm);
            formData.append('action', 'rscards_send_card');
            formData.append('nonce', rsCardsData.nonce);

            fetch(rsCardsData.ajax_url, {
                method: 'POST',
                body: formData
            })
            .then(function(response) {
                return response.json();
            })
            .then(function(data) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnHtml;

                if (data.success) {
                    if (alertBox) {
                        alertBox.className = 'rscards-alert rscards-alert-success';
                        alertBox.textContent = data.data.message;
                        alertBox.style.display = 'block';
                        alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }

                    // Reveal Shareable links box
                    if (shareBox && data.data.view_url) {
                        shareBox.style.display = 'block';
                        if (shareHeadline) {
                            shareHeadline.textContent = data.data.is_scheduled ? 'Card Scheduled' : (data.data.status === 'partial' ? 'Some Recipients Failed' : 'Card Accepted for Sending');
                        }
                        if (shareLinkInput) shareLinkInput.value = data.data.view_url;
                        if (whatsappShareBtn) whatsappShareBtn.href = data.data.whatsapp_url;
                        if (previewLinkBtn) previewLinkBtn.href = data.data.view_url;
                    }
                } else {
                    if (alertBox) {
                        alertBox.className = 'rscards-alert rscards-alert-error';
                        alertBox.textContent = data.data.message || rsCardsData.i18n.error;
                        alertBox.style.display = 'block';
                        alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }
                }
            })
            .catch(function(err) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnHtml;
                if (alertBox) {
                    alertBox.className = 'rscards-alert rscards-alert-error';
                    alertBox.textContent = rsCardsData.i18n.error;
                    alertBox.style.display = 'block';
                }
            });
        });
    }

    // 6. Copy Link to Clipboard
    if (copyLinkBtn && shareLinkInput) {
        copyLinkBtn.addEventListener('click', function() {
            shareLinkInput.select();
            shareLinkInput.setSelectionRange(0, 99999);
            navigator.clipboard.writeText(shareLinkInput.value).then(function() {
                const prev = copyLinkBtn.textContent;
                copyLinkBtn.textContent = rsCardsData.i18n.copied;
                setTimeout(function() { copyLinkBtn.textContent = prev; }, 2000);
            });
        });
    }

    // One layout renderer supplies the preview and exported image.
    function currentCard() {
        const definition = rsCardsData.cards[selectedCardInput.value] || {};
        return {
            src: currentCardImgUrl,
            message: messageInput.value,
            sender: senderNameInput.value.trim(),
            font: fontSelect.value,
            size: fontSizeSelect.value,
            color: colorPicker.value,
            effect: textEffectSelect ? textEffectSelect.value : 'normal',
            box: definition.text_box,
            borderSize: definition.border_size,
            borderColor: definition.border_color
        };
    }
    if (textEffectSelect) {
        textEffectSelect.addEventListener('change', renderPreview);
    }
    const previewCanvas = previewFrame ? rsCardRenderer.mount(previewFrame) : null;
    if (previewMessage) previewMessage.style.visibility = 'hidden';
    if (previewSender) previewSender.style.visibility = 'hidden';
    function renderPreview() {
        if (!previewCanvas) return;
        rsCardRenderer.draw(previewCanvas, currentCard()).catch(function(error) {
            if (alertBox) { alertBox.textContent = error.message; alertBox.className = 'rscards-alert rscards-alert-error'; alertBox.style.display = 'block'; }
        });
    }
    container.addEventListener('input', renderPreview);
    container.addEventListener('change', renderPreview);
    thumbCards.forEach(function(card) { card.addEventListener('click', renderPreview); });
    renderPreview();
    if (downloadBtn && exportCanvas) {
        downloadBtn.addEventListener('click', async function() {
            downloadBtn.disabled = true;
            try {
                await rsCardRenderer.draw(exportCanvas, currentCard());
                const link = document.createElement('a');
                link.download = 'greeting-card.png'; link.href = exportCanvas.toDataURL('image/png'); link.click();
            } catch (error) { alert(error.message); }
            finally { downloadBtn.disabled = false; }
        });
    }

    // =========================================================================
    // 7. Interactive Recipient Experience Preview Modal (Competitor Style)
    // =========================================================================
    const previewModal = document.getElementById('rscard-preview-modal');
    const openAnimBtn = document.getElementById('rscards-open-anim-preview-btn');
    const openAnimBtn2 = document.getElementById('rscards-open-anim-preview-btn-2');
    const closeAnimBtn = document.getElementById('rscard-modal-close-btn');
    const closeActionBtn = document.getElementById('rscard-modal-close-action');
    const sendActionBtn = document.getElementById('rscard-modal-send-action');

    const animEnvelope = document.getElementById('rscard-envelope-3d');
    const animFlapTop = document.getElementById('rscard-env-flap-top');
    const animCard = document.getElementById('rscard-modal-card');
    const animCardInner = document.getElementById('rscard-modal-card-inner');
    const animCardMsgBox = document.getElementById('rscard-modal-card-msgbox');
    const animCardText = document.getElementById('rscard-modal-card-text');
    const animCardSig = document.getElementById('rscard-modal-card-sig');
    const animPlayBtn = document.getElementById('rscard-env-play-btn');
    const animReplayBtn = document.getElementById('rscard-replay-btn');
    const animRecipientName = document.getElementById('rscard-env-recipient-name');
    const animModalTitle = document.getElementById('rscard-modal-card-title');
    const animCaptionTitle = document.getElementById('rscard-modal-caption-title');
    const confettiCanvas = document.getElementById('rscard-modal-confetti');

    const recipientInput = document.getElementById('rscards-recipient-email');

    let animTimers = [];
    let audioCtx = null;
    let confettiActive = false;

    function clearAllAnimTimers() {
        animTimers.forEach(function(t) { clearTimeout(t); });
        animTimers = [];
    }

    // Play subtle festive chime on open
    function playChimeSound() {
        try {
            if (!audioCtx) {
                audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            }
            if (audioCtx.state === 'suspended') {
                audioCtx.resume();
            }
            var notes = [523.25, 659.25, 783.99, 1046.50]; // C5, E5, G5, C6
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

    // Confetti Burst for Modal
    function triggerModalConfetti() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        if (!confettiCanvas) return;
        var ctx = confettiCanvas.getContext('2d');
        confettiCanvas.width = confettiCanvas.offsetWidth || 800;
        confettiCanvas.height = confettiCanvas.offsetHeight || 480;

        var particles = [];
        var colors = ['#f59e0b', '#ef4444', '#10b981', '#3b82f6', '#ec4899', '#ffffff', '#ffd700', '#8b5cf6'];

        for (var i = 0; i < 70; i++) {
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

    // Reset Animation to Initial Sealed Front View
    function resetAnimationState() {
        clearAllAnimTimers();
        confettiActive = false;
        if (confettiCanvas) {
            var ctx = confettiCanvas.getContext('2d');
            ctx.clearRect(0, 0, confettiCanvas.width, confettiCanvas.height);
        }

        if (animEnvelope) {
            animEnvelope.classList.remove('is-flipped', 'is-dismissed');
        }
        if (animFlapTop) {
            animFlapTop.classList.remove('is-open');
        }
        if (animCard) {
            animCard.classList.remove('is-extracted', 'is-centered');
        }
        if (animPlayBtn) {
            animPlayBtn.style.display = 'flex';
        }
        if (animReplayBtn) {
            animReplayBtn.style.display = 'none';
        }
    }

    // Start 4-Step Animated Opening
    function startOpeningAnimation() {
        if (!animEnvelope || !animCard) return;
        clearAllAnimTimers();

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            animEnvelope.classList.add('is-flipped', 'is-dismissed');
            if (animFlapTop) animFlapTop.classList.add('is-open');
            animCard.classList.add('is-extracted', 'is-centered');
            if (animPlayBtn) animPlayBtn.style.display = 'none';
            if (animReplayBtn) { animReplayBtn.style.display = 'flex'; animReplayBtn.focus(); }
            return;
        }
        // 1. Hide play button & play chime
        if (animPlayBtn) animPlayBtn.style.display = 'none';
        if (animReplayBtn) animReplayBtn.style.display = 'none';
        playChimeSound();

        // 2. Flip envelope 180deg (0ms)
        animEnvelope.classList.add('is-flipped');

        // 3. Unfold flap (750ms)
        animTimers.push(setTimeout(function() {
            if (animFlapTop) animFlapTop.classList.add('is-open');
        }, 750));

        // 4. Slide card out (1300ms)
        animTimers.push(setTimeout(function() {
            if (animCard) animCard.classList.add('is-extracted');
        }, 1300));

        // 5. Envelope drops away & card centers in spotlight (2150ms)
        animTimers.push(setTimeout(function() {
            if (animEnvelope) animEnvelope.classList.add('is-dismissed');
            if (animCard) animCard.classList.add('is-centered');
            if (animReplayBtn) animReplayBtn.style.display = 'flex';
            triggerModalConfetti();
        }, 2150));
    }

    // Populate Modal with Sender's Real-time Selections & Open
    let returnFocus = null;
    let previousOverflow = '';
    let modalCanvas = null;
    function openPreviewModal() {
        if (!previewModal) return;

        // Find active thumbnail card data
        var activeThumb = container.querySelector('.rscards-thumb-card.active') || container.querySelector('.rscards-thumb-card');
        var cardTitle = activeThumb ? activeThumb.querySelector('.rscards-thumb-title').textContent : 'Greeting Card';
        var cardImg = activeThumb ? activeThumb.getAttribute('data-img') : currentCardImgUrl;
        var tTop = activeThumb ? activeThumb.getAttribute('data-text-top') : '28.5%';
        var tLeft = activeThumb ? activeThumb.getAttribute('data-text-left') : '10%';
        var tWidth = activeThumb ? activeThumb.getAttribute('data-text-width') : '80%';
        var tHeight = activeThumb ? activeThumb.getAttribute('data-text-height') : '52%';

        var currentMsg = messageInput ? messageInput.value : '';
        var currentSender = senderNameInput ? senderNameInput.value.trim() : '';
        var currentRecipient = recipientInput ? recipientInput.value.trim() : '';
        var currentFont = fontSelect ? fontSelect.value : 'Dancing Script';
        var currentSize = fontSizeSelect ? fontSizeSelect.value : '24';
        var currentColor = colorPicker ? colorPicker.value : '#1e293b';

        // Extract friendly recipient name from email or name
        var displayRecipient = '';
        if (currentRecipient.length > 0) {
            var firstPart = currentRecipient.split(',')[0].trim();
            if (firstPart.indexOf('@') > 0) {
                var localPart = firstPart.split('@')[0].replace(/[._-]/g, ' ');
                displayRecipient = localPart.charAt(0).toUpperCase() + localPart.slice(1);
            } else {
                displayRecipient = firstPart;
            }
        }

        // Apply titles
        if (animModalTitle) animModalTitle.textContent = cardTitle;
        if (animCaptionTitle) animCaptionTitle.textContent = cardTitle;
        if (animRecipientName) animRecipientName.textContent = displayRecipient;

        // Apply card artwork and text bounding box
        if (animCardInner) animCardInner.style.backgroundImage = "url('" + cardImg + "')";
        if (animCardMsgBox) {
            animCardMsgBox.style.top = tTop;
            animCardMsgBox.style.left = tLeft;
            animCardMsgBox.style.width = tWidth;
            animCardMsgBox.style.height = tHeight;
        }

        // Apply message & signature
        if (animCardText) {
            animCardText.style.fontFamily = "'" + currentFont + "', cursive";
            animCardText.style.fontSize = Math.max(16, parseInt(currentSize, 10) * 0.9) + 'px';
            animCardText.style.color = currentColor;
            animCardText.textContent = currentMsg;
        }

        if (animCardSig) {
            animCardSig.style.fontFamily = "'" + currentFont + "', cursive";
            animCardSig.style.color = currentColor;
            animCardSig.textContent = currentSender.length > 0 ? '— ' + currentSender : '';
            animCardSig.style.display = currentSender.length > 0 ? 'block' : 'none';
        }

        returnFocus = document.activeElement;
        previousOverflow = document.body.style.overflow;
        if (!modalCanvas && animCardInner) modalCanvas = rsCardRenderer.mount(animCardInner);
        if (animCardMsgBox) animCardMsgBox.style.visibility = 'hidden';
        if (modalCanvas) rsCardRenderer.draw(modalCanvas, currentCard()).catch(function(error) { alert(error.message); });
        resetAnimationState();
        previewModal.style.display = 'flex';
        if (closeAnimBtn) closeAnimBtn.focus();
        document.body.style.overflow = 'hidden';
    }

    function closePreviewModal() {
        if (!previewModal) return;
        clearAllAnimTimers();
        resetAnimationState();
        previewModal.style.display = 'none';
        document.body.style.overflow = previousOverflow;
        if (returnFocus) returnFocus.focus();
    }

    // Event Listeners
    if (openAnimBtn) openAnimBtn.addEventListener('click', openPreviewModal);
    if (openAnimBtn2) openAnimBtn2.addEventListener('click', openPreviewModal);
    if (closeAnimBtn) closeAnimBtn.addEventListener('click', closePreviewModal);
    if (closeActionBtn) closeActionBtn.addEventListener('click', closePreviewModal);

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

    // Send Card from Modal
    if (sendActionBtn) {
        sendActionBtn.addEventListener('click', function() {
            closePreviewModal();
            if (submitBtn) {
                submitBtn.scrollIntoView({ behavior: 'smooth', block: 'center' });
                // If form is valid, trigger submit, otherwise focus first empty field
                if (senderNameInput && !senderNameInput.value.trim()) {
                    senderNameInput.focus();
                } else if (recipientInput && !recipientInput.value.trim()) {
                    recipientInput.focus();
                } else {
                    submitBtn.click();
                }
            }
        });
    }

    // Close on backdrop click or Escape key
    if (previewModal) {
        previewModal.addEventListener('click', function(e) {
            if (e.target === previewModal) {
                closePreviewModal();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Tab' && previewModal.style.display === 'flex') {
                const focusable = Array.from(previewModal.querySelectorAll('button, a[href], input, [tabindex="0"]')).filter(function(el) { return !el.disabled && el.getClientRects().length; });
                const first = focusable[0], last = focusable[focusable.length - 1];
                if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
                else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
            }
            if (e.key === 'Escape' && previewModal.style.display === 'flex') {
                closePreviewModal();
            }
        });
    }

    // 8. Printable QR Flyer Modal (Pro)
    const shareQrBtn = document.getElementById('rscards-share-qr-btn');
    const publicQrModal = document.getElementById('rscards-public-qr-modal');
    const publicQrClose = document.getElementById('rscards-public-qr-close');
    const publicQrCanvas = document.getElementById('rscards-public-qr-canvas');
    const publicQrPrintBtn = document.getElementById('rscards-public-qr-print-btn');

    if (shareQrBtn && publicQrModal && publicQrCanvas) {
        shareQrBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const link = (shareLinkInput && shareLinkInput.value) ? shareLinkInput.value : window.location.href;
            publicQrModal.style.display = 'flex';
            if (typeof window.rsDrawQRCode === 'function') {
                window.rsDrawQRCode(publicQrCanvas, link, 200, '#0f172a', '#ffffff');
            }
        });
    }
    if (publicQrClose && publicQrModal) {
        publicQrClose.addEventListener('click', function() {
            publicQrModal.style.display = 'none';
        });
        publicQrModal.addEventListener('click', function(e) {
            if (e.target === publicQrModal) {
                publicQrModal.style.display = 'none';
            }
        });
    }
    if (publicQrPrintBtn) {
        publicQrPrintBtn.addEventListener('click', function() {
            window.print();
        });
    }
});