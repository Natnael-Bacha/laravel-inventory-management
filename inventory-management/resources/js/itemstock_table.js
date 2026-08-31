import QRCode from 'qrcode';

const cells = document.querySelectorAll('.stock-qr');

if (cells.length) {
    cells.forEach(async (cell) => {
        const content = cell.dataset.code ?? '';

        if (!content) {
            cell.textContent = '—';
            return;
        }

        try {
            const dataUrl = await QRCode.toDataURL(content, {
                errorCorrectionLevel: 'M',
                width: 128,
                margin: 1,
            });

            const img = document.createElement('img');
            img.src = dataUrl;
            img.alt = content;
            img.title = content;
            img.classList.add('h-12', 'w-12');

            cell.replaceChildren(img);
        } catch (err) {
            console.error('Failed to render QR code:', err);
            cell.textContent = '—';
        }
    });
}