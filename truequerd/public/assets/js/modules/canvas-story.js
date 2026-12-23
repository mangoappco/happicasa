/**
 * TruequeRD - Generador de Tarjeta Canvas 1080x1920 (WhatsApp Stories / Estados)
 * Módulo puro sin JavaScript inline.
 */

export function initCanvasStory() {
    const canvas = document.getElementById('storyCanvas');
    const modal = document.getElementById('storyModal');
    const btnOpen = document.getElementById('btnOpenStoryModal');
    const btnClose = document.getElementById('btnCloseStoryModal');
    const btnDownload = document.getElementById('btnDescargarStory');
    const btnShare = document.getElementById('btnCompartirStory');
    const dataScript = document.getElementById('storyDataJson');

    if (!canvas || !dataScript) return;

    let storyData;
    try {
        storyData = JSON.parse(dataScript.textContent);
    } catch (e) {
        console.error('Error parseando storyDataJson:', e);
        return;
    }

    function openModal() {
        if (modal) modal.classList.add('active');
        renderStoryCanvas();
    }

    function closeModal() {
        if (modal) modal.classList.remove('active');
    }

    if (btnOpen) btnOpen.addEventListener('click', openModal);
    if (btnClose) btnClose.addEventListener('click', closeModal);
    if (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });
    }

    function wrapText(ctx, text, x, y, maxWidth, lineHeight) {
        const words = text.split(' ');
        let line = '';
        let currentY = y;
        let linesCount = 0;

        for (let n = 0; n < words.length; n++) {
            const testLine = line + words[n] + ' ';
            const metrics = ctx.measureText(testLine);
            const testWidth = metrics.width;
            if (testWidth > maxWidth && n > 0) {
                ctx.fillText(line.trim(), x, currentY);
                line = words[n] + ' ';
                currentY += lineHeight;
                linesCount++;
                if (linesCount >= 2 && n < words.length - 1) {
                    line = line + '...';
                    break;
                }
            } else {
                line = testLine;
            }
        }
        ctx.fillText(line.trim(), x, currentY);
    }

    function renderStoryCanvas() {
        const ctx = canvas.getContext('2d');
        ctx.clearRect(0, 0, 1080, 1920);

        // 1. Fondo Gradiente Ecológico
        const bgGrad = ctx.createLinearGradient(0, 0, 0, 1920);
        bgGrad.addColorStop(0, '#064e3b');
        bgGrad.addColorStop(0.35, '#042f2e');
        bgGrad.addColorStop(0.75, '#0f172a');
        bgGrad.addColorStop(1, '#020617');
        ctx.fillStyle = bgGrad;
        ctx.fillRect(0, 0, 1080, 1920);

        // Decoración de anillos
        ctx.strokeStyle = 'rgba(16, 185, 129, 0.08)';
        ctx.lineWidth = 14;
        ctx.beginPath();
        ctx.arc(540, 680, 480, 0, Math.PI * 2);
        ctx.stroke();

        ctx.strokeStyle = 'rgba(56, 189, 248, 0.06)';
        ctx.lineWidth = 20;
        ctx.beginPath();
        ctx.arc(540, 680, 560, 0, Math.PI * 2);
        ctx.stroke();

        // 2. Encabezado / Branding
        ctx.fillStyle = '#ffffff';
        ctx.font = 'bold 54px -apple-system, sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText('TruequeRD', 540, 120);

        ctx.fillStyle = '#10b981';
        ctx.font = 'bold 28px -apple-system, sans-serif';
        ctx.fillText('REPÚBLICA DOMINICANA • ECONOMÍA CIRCULAR', 540, 175);

        // Badge "DISPONIBLE PARA TRUEQUE"
        ctx.fillStyle = '#f59e0b';
        ctx.beginPath();
        ctx.roundRect(320, 210, 440, 52, 26);
        ctx.fill();

        ctx.fillStyle = '#78350f';
        ctx.font = '900 24px -apple-system, sans-serif';
        ctx.fillText('DISPONIBLE PARA TRUEQUE', 540, 246);

        // 3. Foto Principal
        const itemImg = new Image();
        itemImg.crossOrigin = 'anonymous';
        itemImg.onload = function () {
            const photoX = 140;
            const photoY = 290;
            const photoW = 800;
            const photoH = 650;

            ctx.save();
            ctx.beginPath();
            ctx.roundRect(photoX, photoY, photoW, photoH, 36);
            ctx.clip();
            ctx.drawImage(itemImg, photoX, photoY, photoW, photoH);
            ctx.restore();

            ctx.strokeStyle = 'rgba(255, 255, 255, 0.2)';
            ctx.lineWidth = 6;
            ctx.beginPath();
            ctx.roundRect(photoX, photoY, photoW, photoH, 36);
            ctx.stroke();

            drawCanvasTexts(ctx);
        };
        itemImg.onerror = function () {
            ctx.fillStyle = '#1e293b';
            ctx.beginPath();
            ctx.roundRect(140, 290, 800, 650, 36);
            ctx.fill();
            ctx.fillStyle = '#94a3b8';
            ctx.font = 'bold 36px -apple-system, sans-serif';
            ctx.fillText('Foto no disponible en vista previa', 540, 620);
            drawCanvasTexts(ctx);
        };
        itemImg.src = storyData.imageUrl;
    }

    function drawCanvasTexts(ctx) {
        // Badge Ubicación Geográfica RD
        ctx.fillStyle = 'rgba(15, 23, 42, 0.85)';
        ctx.beginPath();
        ctx.roundRect(160, 970, 760, 64, 32);
        ctx.fill();
        ctx.strokeStyle = '#059669';
        ctx.lineWidth = 3;
        ctx.stroke();

        ctx.fillStyle = '#34d399';
        ctx.font = 'bold 28px -apple-system, sans-serif';
        ctx.fillText(storyData.location, 540, 1012);

        // Título del Bien / Talento
        ctx.fillStyle = '#ffffff';
        ctx.font = 'bold 50px -apple-system, sans-serif';
        wrapText(ctx, storyData.title, 540, 1100, 860, 62);

        // CAJA DESTACADA: ¿QUÉ BUSCO A CAMBIO?
        const boxY = 1240;
        const boxH = 260;
        ctx.fillStyle = 'rgba(254, 243, 199, 0.96)';
        ctx.beginPath();
        ctx.roundRect(120, boxY, 840, boxH, 28);
        ctx.fill();
        ctx.strokeStyle = '#f59e0b';
        ctx.lineWidth = 5;
        ctx.stroke();

        ctx.fillStyle = '#b45309';
        ctx.font = '900 30px -apple-system, sans-serif';
        ctx.fillText('BUSCO A CAMBIO:', 540, boxY + 60);

        ctx.fillStyle = '#451a03';
        ctx.font = 'bold 40px -apple-system, sans-serif';
        wrapText(ctx, storyData.queBusco, 540, boxY + 130, 780, 50);

        // Bloque del Ofertante
        ctx.fillStyle = '#ffffff';
        ctx.font = 'bold 32px -apple-system, sans-serif';
        const verifyText = storyData.esVerificado ? ' [Verificado]' : '';
        ctx.fillText('Ofrecido por: ' + storyData.autor + verifyText, 540, 1555);

        if (storyData.precio) {
            ctx.fillStyle = '#10b981';
            ctx.font = 'bold 36px -apple-system, sans-serif';
            ctx.fillText('Valor Referencial: ' + storyData.precio, 540, 1610);
        }

        // Código QR Dinámico
        const qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=' + encodeURIComponent(storyData.itemUrl);
        const qrImg = new Image();
        qrImg.crossOrigin = 'anonymous';
        qrImg.onload = function () {
            ctx.drawImage(qrImg, 450, 1650, 180, 180);
            drawFooter(ctx);
        };
        qrImg.onerror = function () {
            drawFooter(ctx);
        };
        qrImg.src = qrUrl;
    }

    function drawFooter(ctx) {
        ctx.fillStyle = '#94a3b8';
        ctx.font = '500 26px -apple-system, sans-serif';
        ctx.fillText('Escanea el QR o entra en truequerd.com para proponer trueque', 540, 1870);
    }

    function downloadStory() {
        const link = document.createElement('a');
        link.download = 'TruequeRD_' + storyData.title.substring(0, 20).replace(/[^a-zA-Z0-9]/g, '_') + '_Estado.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
    }

    async function shareOrDownload() {
        if (navigator.share && navigator.canShare) {
            canvas.toBlob(async function (blob) {
                const file = new File([blob], 'trueque_estado.png', { type: 'image/png' });
                if (navigator.canShare({ files: [file] })) {
                    try {
                        await navigator.share({
                            files: [file],
                            title: 'Trueque en RD: ' + storyData.title,
                            text: 'Cambio esto por ' + storyData.queBusco + '. Míralo en TruequeRD: ' + storyData.itemUrl
                        });
                        return;
                    } catch (err) {
                        console.log('Share cancelado:', err);
                    }
                }
                downloadStory();
            }, 'image/png');
        } else {
            downloadStory();
            alert('Imagen descargada. Ya puedes subirla a tus Estados de WhatsApp.');
        }
    }

    if (btnDownload) btnDownload.addEventListener('click', downloadStory);
    if (btnShare) btnShare.addEventListener('click', shareOrDownload);
}
