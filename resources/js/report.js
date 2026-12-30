import { jsPDF } from 'jspdf';
import { autoTable } from 'jspdf-autotable';

const button = document.getElementById('export-pdf');
button.addEventListener('click', () => {
    const pdf = new jsPDF({ orientation: 'landscape' });
    pdf.text(button.dataset.title, 14, 15);
    autoTable(pdf, { html: '#report', startY: 22, styles: { fontSize: 9 }, headStyles: { fillColor: [30, 64, 175] } });
    pdf.save(`${button.dataset.title.replaceAll(/[\s/]+/g, '-').toLowerCase()}.pdf`);
});