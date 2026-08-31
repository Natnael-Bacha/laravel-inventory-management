(function () {
    'use strict';

    var spinnerSvg =
        '<svg class="busy-spin" width="16" height="16" viewBox="0 0 24 24" fill="none" ' +
        'style="flex-shrink: 0; animation: busy-spin 0.7s linear infinite;">' +
        '<circle cx="12" cy="12" r="10" stroke="currentColor" stroke-opacity="0.25" stroke-width="4" fill="none"></circle>' +
        '<path d="M12 2a10 10 0 0 1 10 10" stroke="currentColor" stroke-width="4" stroke-linecap="round" fill="none"></path>' +
        '</svg>';

    (function injectStyles() {
        if (document.getElementById('busy-style')) return;
        var style = document.createElement('style');
        style.id = 'busy-style';
        style.textContent =
            '@keyframes busy-spin{to{transform:rotate(360deg)}}' +
            '.busy-spin{display:inline-block}' +
            '.busy-btn{cursor:progress;opacity:.75;pointer-events:none}' +
            '.busy-btn .busy-label{margin-left:8px}';
        document.head.appendChild(style);
    })();

    function setBusy(button, busy, busyText) {
        if (!button) return;

        if (busy) {
            if (button.dataset.busyOriginal === undefined) {
                button.dataset.busyOriginal = button.innerHTML;
            }
            button.disabled = true;
            button.setAttribute('aria-busy', 'true');
            button.classList.add('busy-btn');
            var label = busyText || button.dataset.busyText || '';
            button.innerHTML =
                spinnerSvg + '<span class="busy-label">' + label + '</span>';
        } else {
            button.disabled = false;
            button.removeAttribute('aria-busy');
            button.classList.remove('busy-btn');
            if (button.dataset.busyOriginal !== undefined) {
                button.innerHTML = button.dataset.busyOriginal;
                delete button.dataset.busyOriginal;
            }
        }
    }

    document.addEventListener(
        'submit',
        function (event) {
            var form = event.target;
            if (!form || form.tagName !== 'FORM') return;

            var submitter = event.submitter;
            var button =
                submitter && submitter.tagName === 'BUTTON'
                    ? submitter
                    : form.querySelector('button[type="submit"]');

            if (button) {
                setBusy(button, true);
            }
        },
        true,
    );

    window.busy = {
        set: setBusy,
    };
})();
