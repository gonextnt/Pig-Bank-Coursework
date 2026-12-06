const rubles = new Intl.NumberFormat('ru-RU', { style: 'currency', currency: 'RUB' });

document.querySelectorAll('[data-calculator]').forEach((form) => {
    const result = document.getElementById(form.elements.product.value + '-result');
    const status = result.querySelector('[data-result-status]');
    const fields = [form.elements.amount, form.elements.term];
    let request;
    let timer;

    function display(estimate, errors = {}) {
        for (const field of fields) {
            const message = errors[field.name]?.[0] ?? '';
            const error = document.getElementById(field.id + '-error');
            error.textContent = message;
            error.hidden = !message;
            field.setAttribute('aria-invalid', String(Boolean(message)));
        }
        for (const output of result.querySelectorAll('[data-estimate]')) {
            output.textContent = estimate ? rubles.format(estimate[output.dataset.estimate] / 100) : '—';
        }
    }

    async function calculate(controller) {
        const url = new URL(form.action);
        url.search = new URLSearchParams(new FormData(form));
        try {
            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
                signal: controller.signal,
                cache: 'no-store',
            });
            const data = await response.json();
            if (controller.signal.aborted) {
                return;
            }
            if (response.status === 503 || (data.version !== undefined && data.version !== Number(form.dataset.version))) {
                window.location.assign(url);
                return;
            }
            if (!response.ok && response.status !== 422) {
                throw new Error('Calculation request failed');
            }

            status.hidden = true;
            display(data.estimate, data.errors);
        } catch (error) {
            if (!controller.signal.aborted) {
                display(null);
                status.textContent = 'Расчёт сейчас недоступен. Попробуйте ещё раз.';
                status.hidden = false;
            }
        }
    }

    function schedule(delay) {
        clearTimeout(timer);
        request?.abort();
        display(null);
        request = new AbortController();
        const controller = request;
        timer = setTimeout(() => calculate(controller), delay);
    }

    form.addEventListener('input', () => schedule(250));
    form.addEventListener('submit', (event) => {
        if (event.submitter?.hasAttribute('data-apply')) {
            clearTimeout(timer);
            request?.abort();
            return;
        }

        event.preventDefault();
        schedule(0);
    });
});
