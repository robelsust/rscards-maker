/** Shared 800 x 530 layout for the editor, envelope previews and PNG downloads. */
(function () {
    'use strict';
    const images = new Map();
    function loadImage(src) {
        if (!images.has(src)) {
            images.set(src, new Promise(function (resolve, reject) {
                const image = new Image();
                image.crossOrigin = 'anonymous';
                image.onload = function () { resolve(image); };
                image.onerror = function () { images.delete(src); reject(new Error('Unable to load card artwork.')); };
                image.src = src;
            }));
        }
        return images.get(src);
    }
    function wrap(ctx, text, width) {
        const lines = [];
        String(text).split('\n').forEach(function (paragraph) {
            let line = '';
            paragraph.split(/\s+/).forEach(function (word) {
                if (line && ctx.measureText(line + ' ' + word).width > width) { lines.push(line); line = ''; }
                for (const character of word) {
                    if (ctx.measureText(line + character).width > width && line) { lines.push(line); line = ''; }
                    line += character;
                }
                line += ' ';
            });
            lines.push(line.trimEnd());
        });
        return lines;
    }
    async function draw(canvas, card) {
        const revision = (canvas.rsRevision || 0) + 1;
        canvas.rsRevision = revision;
        const family = String(card.font || 'Dancing Script').replace(/["\\]/g, '');
        if (document.fonts) { await document.fonts.load('600 24px "' + family + '"'); }
        const img = await loadImage(card.src);
        if (canvas.rsRevision !== revision) return false;
        canvas.width = 800; canvas.height = 530;
        const ctx = canvas.getContext('2d');
        if (!ctx) throw new Error('Canvas is unavailable.');
        const scale = Math.max(800 / img.width, 530 / img.height);
        ctx.clearRect(0, 0, 800, 530);
        ctx.drawImage(img, (800 - img.width * scale) / 2, (530 - img.height * scale) / 2, img.width * scale, img.height * scale);
        const box = card.box || {left: '10%', top: '28.5%', width: '80%', height: '52%'};
        const percent = function (value, fallback) { const n = parseFloat(value); return Number.isFinite(n) ? Math.min(100, Math.max(0, n)) : fallback; };
        const x = percent(box.left, 10) * 8 + 12, y = percent(box.top, 28.5) * 5.3 + 8;
        const width = Math.max(1, Math.min(percent(box.width, 80) * 8 - 24, 800 - x));
        const height = Math.max(1, Math.min(percent(box.height, 52) * 5.3 - 16, 530 - y));
        let size = Math.max(10, Math.min(36, Number(card.size) || 22)), lines, signature, lineHeight;
        do {
            ctx.font = '600 ' + size + 'px "' + family + '", cursive';
            lines = wrap(ctx, card.message || '', width);
            signature = card.sender ? wrap(ctx, '— ' + card.sender, width) : [];
            lineHeight = size * 1.45;
            if ((lines.length + signature.length + (signature.length ? 0.5 : 0)) * lineHeight <= height || size <= 10) break;
            size--;
        } while (size >= 10);
        if ((lines.length + signature.length + (signature.length ? 0.5 : 0)) * lineHeight > height) {
            throw new Error('The message is too long for this card. Shorten it to fit the text area.');
        }
        // Text styling & effects (Pro)
        const textEffect = card.effect || 'none';
        if (textEffect === 'gold_foil') {
            const goldGrad = ctx.createLinearGradient(x, y, x + width, y + height);
            goldGrad.addColorStop(0, '#ffd700');
            goldGrad.addColorStop(0.3, '#fff4b8');
            goldGrad.addColorStop(0.6, '#d4af37');
            goldGrad.addColorStop(1, '#aa771c');
            ctx.fillStyle = goldGrad;
            ctx.shadowColor = 'rgba(0, 0, 0, 0.45)';
            ctx.shadowBlur = 4;
            ctx.shadowOffsetX = 1;
            ctx.shadowOffsetY = 1;
        } else if (textEffect === 'glow') {
            ctx.fillStyle = card.color || '#ffffff';
            ctx.shadowColor = card.color || '#38bdf8';
            ctx.shadowBlur = 14;
            ctx.shadowOffsetX = 0;
            ctx.shadowOffsetY = 0;
        } else if (textEffect === 'shadow') {
            ctx.fillStyle = card.color || '#ffffff';
            ctx.shadowColor = 'rgba(0, 0, 0, 0.75)';
            ctx.shadowBlur = 8;
            ctx.shadowOffsetX = 3;
            ctx.shadowOffsetY = 3;
        } else {
            ctx.fillStyle = card.color || '#1e293b';
            ctx.shadowColor = 'transparent';
            ctx.shadowBlur = 0;
        }

        ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
        let cursor = y + (height - (lines.length + signature.length + (signature.length ? 0.5 : 0)) * lineHeight) / 2 + lineHeight / 2;
        lines.forEach(function (line) { ctx.fillText(line, x + width / 2, cursor); cursor += lineHeight; });
        if (signature.length) { cursor += lineHeight / 2; signature.forEach(function (line) { ctx.fillText(line, x + width / 2, cursor); cursor += lineHeight; }); }
        
        // Reset shadow
        ctx.shadowColor = 'transparent'; ctx.shadowBlur = 0; ctx.shadowOffsetX = 0; ctx.shadowOffsetY = 0;
        const border = Math.max(0, Math.min(20, Number(card.borderSize) || 0));
        if (border) { ctx.strokeStyle = card.borderColor || '#000000'; ctx.lineWidth = border; ctx.strokeRect(border / 2, border / 2, 800 - border, 530 - border); }
        canvas.setAttribute('role', 'img');
        canvas.setAttribute('aria-label', [card.message, card.sender].filter(Boolean).join(' — '));
        return true;
    }
    function mount(element) {
        const canvas = document.createElement('canvas');
        canvas.style.cssText = 'position:absolute;inset:0;width:100%;height:100%;border-radius:inherit;';
        element.appendChild(canvas);
        return canvas;
    }
    window.rsCardRenderer = { draw: draw, mount: mount };
})();
