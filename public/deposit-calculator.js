const form = document.querySelector('#deposit-calculator');

if (form) {
    const amountInput = form.elements.amount;
    const termInput = form.elements.term;
    const incomeOutput = document.querySelector('#deposit-income');
    const totalOutput = document.querySelector('#deposit-total');
    const status = document.querySelector('#deposit-calculate-status');
    const money = new Intl.NumberFormat('ru-RU', { style: 'currency', currency: 'RUB' });
    let timer;
    let pendingRequest;

    form.noValidate = true;

    function showEstimate(estimate) {
        incomeOutput.textContent = estimate ? money.format(estimate.income / 100) : '—';
        totalOutput.textContent = estimate ? money.format(estimate.total / 100) : '—';
    }

    function showError(input, message = '') {
        const error = document.querySelector('#' + input.id + '-error');
        error.textContent = message;
        error.hidden = !message;
        input.setAttribute('aria-invalid', String(Boolean(message)));
    }

    function showStatus(message = '') {
        status.textContent = message;
        status.hidden = !message;
    }

    function readAmount() {
        const value = amountInput.value.trim();
        if (!/^[0-9]{1,8}(?:[,.][0-9]{1,2})?$/.test(value)) {
            showError(amountInput, 'Введите сумму в рублях, до двух знаков после запятой.');
            return null;
        }
        const [rubles, fraction = ''] = value.replace(',', '.').split('.');
        const kopecks = Number(rubles) * 100 + Number(fraction.padEnd(2, '0'));
        if (kopecks < Number(form.dataset.minAmount) || kopecks > Number(form.dataset.maxAmount)) {
            showError(amountInput, 'Введите сумму в допустимом диапазоне.');
            return null;
        }
        return kopecks;
    }

    function readTerm() {
        const term = Number(termInput.value);
        if (termInput.value === '' || !Number.isInteger(term)) {
            showError(termInput, 'Введите целое число месяцев.');
            return null;
        }
        if (term < Number(termInput.min) || term > Number(termInput.max)) {
            showError(termInput, 'Введите срок в допустимом диапазоне.');
            return null;
        }
        return term;
    }

    async function confirmEstimate(url) {
        const request = new AbortController();
        pendingRequest = request;
        try {
            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
                cache: 'no-store',
                signal: request.signal,
            });
            const result = await response.json();
            if (request.signal.aborted) {
                return;
            }
            if (response.status === 503 || (result.version !== undefined && result.version !== Number(form.dataset.version))) {
                window.location.assign(url);
                return;
            }
            if (!response.ok && response.status !== 422) {
                throw new Error('Calculation request failed');
            }
            showError(amountInput, result.errors.amount?.[0]);
            showError(termInput, result.errors.term?.[0]);
            showEstimate(result.estimate);
        } catch (error) {
            if (error.name !== 'AbortError') {
                showStatus('Показан предварительный расчёт. Сервер сейчас недоступен.');
            }
        }
    }

    function calculate(delay) {
        clearTimeout(timer);
        pendingRequest?.abort();
        showError(amountInput);
        showError(termInput);
        showStatus();

        const amount = readAmount();
        const term = readTerm();
        if (amount === null || term === null) {
            showEstimate(null);
            return;
        }

        // Считаем в копейках и округляем только доход.
        const income = Math.floor((amount * Number(form.dataset.rate) * term + 60_000) / 120_000);
        showEstimate({ income, total: amount + income });

        const url = new URL(form.action);
        url.search = new URLSearchParams({ amount: amountInput.value, term: String(term) });
        timer = setTimeout(() => confirmEstimate(url), delay);
    }

    form.addEventListener('input', () => calculate(250));
    form.addEventListener('submit', (event) => {
        if (event.submitter?.id === 'deposit-apply') {
            clearTimeout(timer);
            pendingRequest?.abort();
            return;
        }
        event.preventDefault();
        calculate(0);
    });
}
