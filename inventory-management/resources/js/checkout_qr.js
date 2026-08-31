import { Html5Qrcode } from 'html5-qrcode';

(function () {
    const scanButton = document.getElementById('qr-scan-button');
    const modal = document.getElementById('qr-scan-modal');
    const closeButton = document.getElementById('qr-scan-close');
    const errorElement = document.getElementById('qr-scan-error');
    const qrInput = document.getElementById('checkout-qr-input');
    const message = document.getElementById('checkout-message');

    const result = document.getElementById('checkout-result');
    const itemName = document.getElementById('checkout-item-name');
    const itemCategory = document.getElementById('checkout-item-category');
    const statusBadge = document.getElementById('checkout-status-badge');
    const amountEl = document.getElementById('checkout-amount');
    const unitCostEl = document.getElementById('checkout-unit-cost');
    const supplierEl = document.getElementById('checkout-supplier');
    const receivedEl = document.getElementById('checkout-received-date');
    const approveForm = document.getElementById('checkout-approve-form');
    const approveSubmit = document.getElementById('checkout-submit');
    const itemStockId = document.getElementById('checkout-item-stock-id');
    const qrCodeId = document.getElementById('checkout-qr-code-id');

    const lookupUrl = qrInput ? qrInput.getAttribute('data-lookup-url') : null;
    const token = document.querySelector('meta[name="csrf-token"]')
        ? document
              .querySelector('meta[name="csrf-token"]')
              .getAttribute('content')
        : null;

    let scanner = null;
    let scanning = false;
    let starting = false;

    function showModal() {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function hideModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }

    function showMessage(type, text) {
        message.textContent = text;
        message.classList.remove('hidden');
        message.className =
            'mt-3 text-sm ' +
            (type === 'error'
                ? 'text-red-600'
                : type === 'warn'
                  ? 'text-amber-600'
                  : 'text-green-600');
    }

    function hideMessage() {
        message.classList.add('hidden');
    }

    function hideError() {
        if (errorElement) {
            errorElement.classList.add('hidden');
        }
    }

    function showError(text) {
        if (errorElement) {
            errorElement.textContent = text;
            errorElement.classList.remove('hidden');
        }
    }

    function createScanner() {
        if (!scanner) {
            scanner = new Html5Qrcode('qr-reader');
        }

        return scanner;
    }

    async function startScanner() {
        if (scanning || starting) {
            return;
        }

        starting = true;
        hideError();
        await new Promise((resolve) => requestAnimationFrame(resolve));
        const instance = createScanner();

        try {
            await instance.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 220, height: 220 } },
                (decodedText) => {
                    onDecoded(decodedText);
                },
                () => {},
            );
            scanning = true;
            starting = false;
        } catch (err) {
            console.error(
                '[checkout] environment camera failed, retrying default',
                err,
            );

            try {
                await instance.start(
                    { facingMode: 'user' },
                    { fps: 10, qrbox: { width: 220, height: 220 } },
                    (decodedText) => {
                        onDecoded(decodedText);
                    },
                    () => {},
                );
                scanning = true;
                starting = false;
            } catch (err2) {
                console.error('[checkout] failed to start camera', err2);
                scanning = false;
                scanner = null;
                starting = false;
                showError(
                    'Unable to start the camera. Allow camera access or use a secure (HTTPS) connection, then try again.',
                );
            }
        }
    }

    async function stopScanner() {
        if (scanner && scanning) {
            try {
                await scanner.stop();
            } catch (err) {
                console.error('[checkout] error stopping camera', err);
            }
        }

        if (scanner) {
            try {
                scanner.clear();
            } catch (err) {
                console.error('[checkout] error clearing reader', err);
            }
        }

        scanner = null;
        scanning = false;
    }

    async function openModal() {
        showModal();
        await startScanner();
    }

    async function closeModal() {
        hideModal();
        await stopScanner();
    }

    function onDecoded(decodedText) {
        closeModal();
        qrInput.value = decodedText;
        runLookup(decodedText);
    }

    async function runLookup(value) {
        if (!lookupUrl) {
            return;
        }

        const q = value.trim();

        if (!q) {
            return;
        }

        try {
            const res = await fetch(
                `${lookupUrl}?qr=${encodeURIComponent(q)}`,
                {
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        ...(token ? { 'X-CSRF-TOKEN': token } : {}),
                    },
                },
            );

            if (!res.ok) {
                let text = 'Unable to look up this QR code.';

                try {
                    const body = await res.json();
                    text = body.error || text;
                } catch (err) {
                    console.error(
                        '[checkout] unable to parse lookup error body',
                        err,
                    );
                }

                showMessage('error', text);
                result.classList.add('hidden');

                return;
            }

            const data = await res.json();
            renderResult(data);
        } catch (err) {
            console.error('[checkout] lookup failed', err);
            showMessage('error', 'Network error while looking up the QR code.');
        }
    }

    function renderResult(data) {
        itemName.textContent = data.item.name;
        itemCategory.textContent = data.item.category
            ? `Category: ${data.item.category}`
            : '';

        if (data.status === 'in_stock') {
            statusBadge.textContent = 'In stock';
            statusBadge.className =
                'rounded-full px-2.5 py-1 text-xs font-semibold bg-green-100 text-green-700';
        } else if (data.status === 'sold_out') {
            statusBadge.textContent = 'Sold out';
            statusBadge.className =
                'rounded-full px-2.5 py-1 text-xs font-semibold bg-red-100 text-red-700';
        } else {
            statusBadge.textContent = data.status;
            statusBadge.className =
                'rounded-full px-2.5 py-1 text-xs font-semibold bg-amber-100 text-amber-700';
        }

        amountEl.textContent = `${data.amount} ${data.item.unit ?? ''}`.trim();
        unitCostEl.textContent = `ETB ${data.unit_cost}`;
        supplierEl.textContent = data.supplier || '—';
        receivedEl.textContent = data.received_date || '—';

        itemStockId.value = data.item_stock_id;
        qrCodeId.value = data.qr_code_id ?? '';

        const available = data.status === 'in_stock';
        approveForm.classList.toggle('hidden', !available);
        if (approveSubmit) {
            approveSubmit.disabled = !available;
        }

        if (!available) {
            if (data.status === 'sold_out') {
                showMessage(
                    'warn',
                    'This stock unit has already been checked out.',
                );
            }
        } else {
            hideMessage();
        }

        result.classList.remove('hidden');
    }

    if (scanButton) {
        scanButton.addEventListener('click', openModal);
    }

    if (closeButton) {
        closeButton.addEventListener('click', closeModal);
    }

    if (modal) {
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeModal();
            }
        });
    }

    document.addEventListener('keydown', (event) => {
        if (
            event.key === 'Escape' &&
            modal &&
            !modal.classList.contains('hidden')
        ) {
            closeModal();
        }
    });

    if (qrInput) {
        qrInput.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                runLookup(qrInput.value);
            }
        });
    }
})();
