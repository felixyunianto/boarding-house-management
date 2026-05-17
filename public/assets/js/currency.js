function onlyNumber(value) {
    return value.replace(/\D/g, '');
}

function formatRupiah(value) {
    const number = onlyNumber(value);

    if (!number) return '';

    return 'Rp ' + new Intl.NumberFormat('id-ID').format(number);
}

document.addEventListener('DOMContentLoaded', () => {
    const inputs = document.querySelectorAll('.currency-input');

    inputs.forEach((input) => {
        const targetId = input.dataset.target;
        const target = document.getElementById(targetId);

        input.addEventListener('input', () => {
            const rawValue = onlyNumber(input.value);

            input.value = formatRupiah(rawValue);

            if (target) {
                target.value = rawValue;
            }
        });
    });
});