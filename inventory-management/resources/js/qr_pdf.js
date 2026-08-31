import { jsPDF } from 'jspdf';
import QRCode from 'qrcode';

const downloadButton = document.getElementById('qr-download');

if (downloadButton) {
    downloadButton.addEventListener('click', async () => {
        const setBusy = (busy) => window.busy && window.busy.set(downloadButton, busy, 'Preparing…');
        setBusy(true);

        try {
            const stickers = Array.from(document.querySelectorAll('.qr-sticker'));
            const items = stickers.map((sticker) => ({
                code: sticker.dataset.code ?? '',
                url: sticker.dataset.url ?? '',
            }));

            const pdf = new jsPDF({
                orientation: 'portrait',
                unit: 'mm',
                format: 'a4',
            });

            const pageWidth = pdf.internal.pageSize.getWidth();
            const pageHeight = pdf.internal.pageSize.getHeight();

            const margin = 8;
            const cols = 3;
            const rows = 3;

            const slotW = (pageWidth - margin * 2) / cols;
            const slotH = (pageHeight - margin * 2) / rows;

            const qrSize = Math.min(slotW, slotH) * 0.6;
            const labelGap = 3;
            const fontSize = 10;

            for (let i = 0; i < items.length; i++) {
                if (i > 0 && i % (cols * rows) === 0) {
                    pdf.addPage();
                }

                const slotIndex = i % (cols * rows);
                const col = slotIndex % cols;
                const row = Math.floor(slotIndex / cols);

                const cx = margin + col * slotW + slotW / 2;
                const cy = margin + row * slotH + slotH / 2;

                const { code, url } = items[i];

                const qrDataUrl = await QRCode.toDataURL(url || code, {
                    errorCorrectionLevel: 'H',
                    width: 512,
                    margin: 1,
                });

                pdf.addImage(
                    qrDataUrl,
                    'PNG',
                    cx - qrSize / 2,
                    cy - qrSize / 2 - labelGap,
                    qrSize,
                    qrSize,
                );

                if (code) {
                    pdf.setFontSize(fontSize);
                    pdf.setFont('helvetica', 'bold');
                    pdf.setTextColor(15, 23, 42);
                    pdf.text(code, cx, cy + qrSize / 2 + labelGap, {
                        align: 'center',
                        maxWidth: slotW - 8,
                        lineHeightFactor: 1.2,
                    });
                }
            }

            pdf.save(`qrcodes-${new Date().toISOString().slice(0, 10)}.pdf`);
        } catch (err) {
            console.error('Failed to generate PDF:', err);
            alert('Unable to generate the PDF. Please try again.');
        } finally {
            setBusy(false);
        }
    });
}
