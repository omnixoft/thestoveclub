{{-- Printer Settings Modal + JS (global) --}}
<div class="modal fade" id="printerSettingsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 14px; border: none;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold"><i class="fa fa-print me-2"></i>Printer Settings</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-light border small mb-3">
                    Thermal printer ke liye paper size select karein. Pehli dafa print par browser me apna thermal printer default set karein.
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small">Paper Width</label>
                    <select id="printer-paper-width" class="form-control">
                        <option value="80mm">80mm (Standard Thermal)</option>
                        <option value="58mm">58mm (Small Thermal)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small">Printer Name / Label (Optional)</label>
                    <input type="text" id="printer-name-input" class="form-control" placeholder="e.g. Kitchen Printer, Counter POS">
                </div>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="printer-auto-print">
                    <label class="form-check-label" for="printer-auto-print">Auto-print receipt after order (POS)</label>
                </div>

                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-secondary flex-fill" onclick="testPrinterPrint()">
                        <i class="fa fa-print me-1"></i> Test Print
                    </button>
                    <button type="button" class="btn btn-primary flex-fill" style="background:#008060;border:none;" onclick="savePrinterSettings()">
                        <i class="fa fa-save me-1"></i> Save Settings
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="printer-test-receipt" style="display:none;font-family:'Courier New',monospace;width:80mm;padding:10px;">
    <div style="text-align:center;font-weight:bold;">TEST PRINT</div>
    <div style="text-align:center;font-size:12px;">The Stove Club</div>
    <hr style="border:none;border-top:1px dashed #000;">
    <div>Printer settings are working.</div>
    <div id="printer-test-width-label">Paper: 80mm</div>
    <div style="text-align:center;margin-top:10px;">*** OK ***</div>
</div>

<style id="printer-dynamic-style"></style>

<script>
(function () {
    const STORAGE_KEY = 'teamuran_printer_settings';

    function getSettings() {
        try {
            return JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');
        } catch (e) {
            return {};
        }
    }

    function setSettings(data) {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
        applyPrinterSettings();
        updatePrinterDot();
    }

    window.applyPrinterSettings = function () {
        const s = getSettings();
        const width = s.paper_width || '80mm';
        let el = document.getElementById('printer-dynamic-style');
        if (!el) {
            el = document.createElement('style');
            el.id = 'printer-dynamic-style';
            document.head.appendChild(el);
        }
        el.textContent = `
            @media print {
                @page { margin: 0; size: ${width} auto; }
                #thermal-receipt, #printer-test-receipt { width: ${width} !important; max-width: ${width} !important; }
            }
        `;
    };

    window.updatePrinterDot = function () {
        const s = getSettings();
        const isDone = !!s.setup_done;
        document.querySelectorAll('#printer-dot').forEach(function (dot) {
            dot.className = 'ms-2 badge badge-circle ' + (isDone ? 'bg-success' : 'bg-secondary');
            dot.style.width = '10px';
            dot.style.height = '10px';
            dot.style.padding = '0';
        });
    };

    window.openPrinterSettings = function () {
        const s = getSettings();
        document.getElementById('printer-paper-width').value = s.paper_width || '80mm';
        document.getElementById('printer-name-input').value = s.printer_name || '';
        document.getElementById('printer-auto-print').checked = !!s.auto_print;

        const modalEl = document.getElementById('printerSettingsModal');
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        } else {
            alert('Printer settings modal load nahi ho saka. Page refresh karein.');
        }
    };

    window.testPrinterPrint = function () {
        const width = document.getElementById('printer-paper-width').value || '80mm';
        const label = document.getElementById('printer-test-width-label');
        if (label) label.textContent = 'Paper: ' + width;
        applyPrinterSettings();

        if (typeof printThermalReceipt === 'function') {
            printThermalReceipt('#printer-test-receipt');
        } else {
            const testEl = document.getElementById('printer-test-receipt');
            testEl.style.width = width;
            testEl.style.display = 'block';
            setTimeout(function () {
                window.print();
                testEl.style.display = 'none';
            }, 200);
        }
    };

    window.savePrinterSettings = function () {
        const payload = {
            paper_width: document.getElementById('printer-paper-width').value,
            printer_name: document.getElementById('printer-name-input').value.trim(),
            auto_print: document.getElementById('printer-auto-print').checked,
            setup_done: true,
        };

        fetch("{{ url('/printer-settings') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': "{{ csrf_token() }}",
                'Accept': 'application/json',
            },
            body: JSON.stringify(payload),
        })
        .then(function (r) { return r.json(); })
        .then(function (res) {
            if (res.success) {
                setSettings(payload);
                const modalEl = document.getElementById('printerSettingsModal');
                bootstrap.Modal.getInstance(modalEl)?.hide();
                if (typeof toastr !== 'undefined') {
                    toastr.success(res.message || 'Printer settings saved!');
                } else {
                    alert('Printer settings saved!');
                }
            } else {
                throw new Error(res.message || 'Save failed');
            }
        })
        .catch(function (err) {
            // Still save locally if server fails (e.g. restaurant owner without branch)
            setSettings(payload);
            const modalEl = document.getElementById('printerSettingsModal');
            bootstrap.Modal.getInstance(modalEl)?.hide();
            if (typeof toastr !== 'undefined') {
                toastr.success('Printer settings saved locally.');
            }
        });
    };

    // Load server settings on page load (branch users)
    document.addEventListener('DOMContentLoaded', function () {
        fetch("{{ url('/printer-settings') }}", { headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (!res.success) return;
                const local = getSettings();
                const merged = {
                    paper_width: res.paper_width || local.paper_width || '80mm',
                    printer_name: res.printer_name || local.printer_name || '',
                    auto_print: local.auto_print || false,
                    setup_done: res.setup_done || local.setup_done || false,
                };
                setSettings(merged);
            })
            .catch(function () {
                applyPrinterSettings();
                updatePrinterDot();
            });
    });
})();
</script>
