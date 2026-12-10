const form = document.getElementById('survey-form');

if (form) {
    form.addEventListener('submit', function (event) {
        event.preventDefault(); // Не перезавантажуємо сторінку.
        const result = document.getElementById('survey-result');
        const button = form.querySelector('button[type="submit"]');
        const xhr = new XMLHttpRequest();
        const data = new FormData(form);

        button.disabled = true;
        result.hidden = false;
        result.className = 'notice';
        result.textContent = 'Надсилання…';

        xhr.onreadystatechange = function () {
            if (xhr.readyState !== 4) return;
            button.disabled = false;
            if (xhr.status === 0) {
                result.className = 'notice error';
                result.textContent = 'Не вдалося зв’язатися із сервером.';
                return;
            }
            try {
                const response = JSON.parse(xhr.responseText);
                if (xhr.status === 200 && response.ok) {
                    result.textContent = `${response.name}, анкету збережено! Дата та час (Київ): ${response.saved_at}`;
                    form.reset();
                } else {
                    result.className = 'notice error';
                    result.textContent = response.message || 'Помилка надсилання.';
                }
            } catch (error) {
                result.className = 'notice error';
                result.textContent = 'Сервер повернув некоректну відповідь.';
            }
        };
        xhr.open('POST', 'survey.php', true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.send(data);
    });
}
