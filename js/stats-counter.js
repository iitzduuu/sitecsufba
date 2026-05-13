document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.stats-count')
        .forEach((c) => {
            c.innerHTML = '0';
            const max = c.getAttribute('num');

            const intervalId = setInterval(() => {
                c.innerHTML = parseInt(c.innerHTML) + 1 + '';
                if (c.innerHTML === max)
                    clearInterval(intervalId);
            }, 30);
        });
});
