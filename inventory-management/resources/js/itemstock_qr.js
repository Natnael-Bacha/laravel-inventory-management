import { Html5Qrcode } from 'html5-qrcode';

console.log('[qr] script loaded, Html5Qrcode =', typeof Html5Qrcode);

(function () {
    const scanButton = document.getElementById('qr-scan-button');
    const modal = document.getElementById('qr-scan-modal');
    const closeButton = document.getElementById('qr-scan-close');
    const readerElement = document.getElementById('qr-reader');
    const errorElement = document.getElementById('qr-scan-error');
    const qrInput = document.getElementById('qr_code');
    const qrStatus = document.getElementById('qr-status');

    console.log('[qr] elements found:', {
        scanButton: !!scanButton,
        modal: !!modal,
        closeButton: !!closeButton,
        readerElement: !!readerElement,
        errorElement: !!errorElement,
        qrInput: !!qrInput,
        qrStatus: !!qrStatus,
    });

    if (!scanButton || !modal || !closeButton || !readerElement || !qrInput) {
        console.warn(
            '[qr] one or more required elements are missing — aborting setup. Check the IDs above for any that are false.',
        );
        return;
    }

    console.log(
        '[qr] all elements found, attaching click listener to scan button',
    );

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

    function onDecoded(decodedText) {
        qrInput.value = decodedText;
        if (qrStatus) {
            qrStatus.classList.remove('hidden');
        }
        closeModal();
    }

    function hideError() {
        if (errorElement) {
            errorElement.classList.add('hidden');
        }
    }

    function showError(message) {
        if (errorElement) {
            errorElement.textContent = message;
            errorElement.classList.remove('hidden');
        }
    }

    function createScanner() {
        if (scanner) {
            return scanner;
        }

        scanner = new Html5Qrcode('qr-reader');

        return scanner;
    }

    async function startScanner() {
        if (scanning || starting) {
            return;
        }

        starting = true;
        hideError();

        // Let the modal finish laying out first, otherwise the scanner can
        // measure a zero-sized container and fail to start on mobile.
        await new Promise((resolve) => requestAnimationFrame(resolve));

        const instance = createScanner();

        // Ask for the camera in a single getUserMedia call by passing a
        // constraint straight to start(), instead of first calling
        // Html5Qrcode.getCameras() (which itself opens and releases a
        // stream). Requesting the camera twice back-to-back is unreliable
        // on mobile browsers -- the second request can fail with
        // "Could not start video source" while the first stream is still
        // being released.
        try {
            await instance.start(
                { facingMode: 'environment' },
                {
                    fps: 10,
                    qrbox: { width: 220, height: 220 },
                },
                (decodedText) => {
                    onDecoded(decodedText);
                },
                () => {},
            );

            scanning = true;
            starting = false;
        } catch (err) {
            // Some devices/browsers (mostly older Android or non-mobile
            // laptops without a rear camera) reject "environment" outright.
            // Retry once with no facing-mode preference before giving up.
            console.error(
                'QR scanner: environment camera failed, retrying with default camera',
                err,
            );

            try {
                await instance.start(
                    { facingMode: 'user' },
                    {
                        fps: 10,
                        qrbox: { width: 220, height: 220 },
                    },
                    (decodedText) => {
                        onDecoded(decodedText);
                    },
                    () => {},
                );

                scanning = true;
                starting = false;
            } catch (err2) {
                console.error('QR scanner: failed to start camera', err2);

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
                console.error('QR scanner: error stopping camera', err);
            }
        }

        if (scanner) {
            try {
                scanner.clear();
            } catch (err) {
                console.error('QR scanner: error clearing reader', err);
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

    scanButton.addEventListener('click', () => {
        console.log('[qr] scan button clicked');
        openModal();
    });
    closeButton.addEventListener('click', closeModal);

    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
})();
