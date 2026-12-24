// AJAX for all POST forms. Without JavaScript the forms still submit normally.
(function () {
    function notify(message, isError) {
        var box = document.createElement('div');
        box.textContent = message;
        box.setAttribute('role', 'status');
        box.style.cssText = 'position:fixed;top:20px;right:20px;z-index:9999;padding:12px 18px;' +
            'border-radius:8px;color:#fff;background:' + (isError ? '#dc2626' : '#059669');
        document.body.appendChild(box);
        setTimeout(function () { box.remove(); }, 3000);
    }

    // Reload one part of the current page from the server
    async function refresh(selector) {
        var res = await fetch(window.location.href);
        var page = new DOMParser().parseFromString(await res.text(), 'text/html');
        document.querySelector(selector).innerHTML = page.querySelector(selector).innerHTML;
    }

    async function update(form, url) {
        if (url.endsWith('publisher/series/store') || url.endsWith('publisher/series/update')) {
            await refresh('#seriesTable tbody');
            closeModal();
        } else if (url.endsWith('publisher/series/delete')) {
            form.closest('tr').remove();
        } else if (url.endsWith('publisher/chapters/delete')) {
            form.closest('.card').remove();
            var list = document.getElementById('chapterList');
            if (!list.querySelector('.card')) await refresh('#chapterList');
        } else if (url.endsWith('publisher/comments/reply')) {
            await refresh('.comments-section');
        } else if (url.endsWith('publisher/upload/store')) {
            form.reset();
            toggleUploadType('comic');
            toggleScheduleDate('draft');
        }
    }

    document.addEventListener('submit', async function (event) {
        var form = event.target;
        // defaultPrevented means the user cancelled a confirm() box
        if (event.defaultPrevented || form.method.toLowerCase() !== 'post') return;
        event.preventDefault();
        if (form.dataset.busy) return;
        form.dataset.busy = '1';

        var url = form.getAttribute('action');
        try {
            var res = await fetch(url, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: new URLSearchParams(new FormData(form))
            });
            var data = await res.json();

            if (data.error) {
                notify(data.error, true);
            } else if (new URL(data.redirect, window.location.href).pathname !== window.location.pathname) {
                window.location.href = data.redirect;
            } else {
                await update(form, url);
                notify(data.success || 'Saved.');
            }
        } catch (err) {
            notify('Something went wrong. Refresh the page to check.', true);
        } finally {
            delete form.dataset.busy;
        }
    });
})();
