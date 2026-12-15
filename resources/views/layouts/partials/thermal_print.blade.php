{{-- Global thermal receipt print (single page, no extra blank pages) --}}
<style id="thermal-print-global-style">
    @media print {
        body.thermal-printing > *:not(#thermal-print-root) {
            display: none !important;
        }
        body.thermal-printing #thermal-print-root {
            display: block !important;
            position: static !important;
            width: 80mm !important;
            margin: 0 !important;
            padding: 4mm !important;
        }
    }
</style>
<script>
(function () {
  function getPaperWidth() {
    try {
      const s = JSON.parse(localStorage.getItem('teamuran_printer_settings') || '{}');
      return s.paper_width || '80mm';
    } catch (e) {
      return '80mm';
    }
  }

  window.printThermalReceipt = function (source) {
    let content = '';
    const width = getPaperWidth();

    if (typeof source === 'string') {
      if (source.trim().charAt(0) === '<') {
        content = source;
      } else {
        const el = document.querySelector(source);
        if (el) content = el.innerHTML;
      }
    } else if (source && source.innerHTML) {
      content = source.innerHTML;
    }

    if (!content) {
      window.print();
      return;
    }

    const printFrame = document.createElement('iframe');
    printFrame.setAttribute('aria-hidden', 'true');
    printFrame.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0;visibility:hidden;';
    document.body.appendChild(printFrame);

    const doc = printFrame.contentWindow.document;
    doc.open();
    doc.write('<!DOCTYPE html><html><head><meta charset="utf-8"><title>Receipt</title><style>' +
      '@page { size: ' + width + ' auto; margin: 0; }' +
      'html, body { width: ' + width + '; max-width: ' + width + '; margin: 0; padding: 4mm; ' +
      'font-family: "Courier New", Courier, monospace; font-size: 12px; line-height: 1.3; color: #000; background: #fff; }' +
      '* { box-sizing: border-box; }' +
      'table { width: 100%; border-collapse: collapse; }' +
      'th, td { vertical-align: top; }' +
      '.text-center { text-align: center; }' +
      '.d-flex-between { display: flex; justify-content: space-between; gap: 8px; }' +
      '.divider { border-top: 1px dashed #000; margin: 5px 0; width: 100%; height: 0; }' +
      '.receipt-brand { font-size: 18px; font-weight: 800; margin: 0; text-transform: uppercase; }' +
      '.receipt-branch { font-size: 13px; margin: 2px 0; }' +
      '.receipt-info p { font-size: 11px; margin: 0; }' +
      '.order-meta { font-size: 11px; margin-bottom: 5px; }' +
      '.receipt-table { font-size: 12px; }' +
      '.receipt-table th { border-bottom: 1px solid #000; padding: 3px 0; }' +
      '.receipt-table td { padding: 4px 0; border-bottom: 1px dotted #eee; }' +
      '.receipt-totals { font-size: 13px; margin-top: 5px; }' +
      '.grand-total { font-weight: 800; font-size: 15px; border-top: 1px double #000; margin-top: 3px; padding-top: 3px; }' +
      '.thanks { font-weight: bold; margin-top: 10px; font-size: 13px; }' +
      '.software-tag { font-size: 9px; margin-top: 5px; opacity: 0.7; }' +
      '</style></head><body>' + content + '</body></html>');
    doc.close();

    setTimeout(function () {
      printFrame.contentWindow.focus();
      printFrame.contentWindow.print();
      setTimeout(function () {
        if (printFrame.parentNode) printFrame.parentNode.removeChild(printFrame);
      }, 2000);
    }, 300);
  };
})();
</script>
