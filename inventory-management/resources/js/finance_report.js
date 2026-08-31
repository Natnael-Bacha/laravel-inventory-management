import html2canvas from 'html2canvas-pro';
import { jsPDF } from 'jspdf';

const downloadButton = document.getElementById('report-download-pdf');
const reportSection = document.getElementById('report-section');

if (downloadButton && reportSection) {
    downloadButton.addEventListener('click', async () => {
        const setBusy = (busy) => window.busy && window.busy.set(downloadButton, busy, 'Preparing…');
        setBusy(true);

        try {
            await document.fonts.ready;

            const canvas = await html2canvas(reportSection, {
                scale: 2,
                useCORS: true,
                backgroundColor: '#ffffff',
onclone: (doc) => {
                    doc.querySelectorAll('#report-section canvas').forEach((chart) => {
                        const original = document.getElementById(chart.id);

                        if (!original) {
                            return;
                        }

                        const img = doc.createElement('img');
                        img.src = original.toDataURL('image/png');
                        img.alt = '';
                        img.style.display = 'block';
                        img.style.width = '100%';
                        img.style.height = '100%';
                        chart.parentElement.replaceChild(img, chart);
                    });
                },
            });

            const pdf = new jsPDF({
                orientation: 'portrait',
                unit: 'mm',
                format: 'a4',
            });

            const pageWidth = pdf.internal.pageSize.getWidth();
            const pageHeight = pdf.internal.pageSize.getHeight();
            const margin = 8;
            const contentWidth = pageWidth - margin * 2;
            const contentHeight = pageHeight - margin * 2;

            const img = canvas.toDataURL('image/jpeg', 0.92);
            const imgHeight = (canvas.height * contentWidth) / canvas.width;

            let heightLeft = imgHeight;
            let position = margin;

            pdf.addImage(img, 'JPEG', margin, position, contentWidth, imgHeight);
            heightLeft -= contentHeight;

            while (heightLeft > 0) {
                pdf.addPage();
                position = heightLeft - imgHeight + margin;
                pdf.addImage(img, 'JPEG', margin, position, contentWidth, imgHeight);
                heightLeft -= contentHeight;
            }

            const year = document.getElementById('analytics-data')?.dataset.year || new Date().getFullYear();
            pdf.save(`financial-report-${year}.pdf`);
        } catch (err) {
            console.error('Failed to generate PDF:', err);
            alert('Unable to generate the PDF. Please try again.');
        } finally {
            setBusy(false);
        }
    });
}