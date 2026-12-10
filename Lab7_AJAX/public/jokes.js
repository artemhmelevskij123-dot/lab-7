let lastJoke = '';
function loadJoke() {
    const xhr = new XMLHttpRequest();
    const output = document.getElementById('joke');
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                const jokes = xhr.responseText.split(/\r?\n/).filter(line => line.trim());
                const otherJokes = jokes.filter(joke => joke !== lastJoke);
                const choices = otherJokes.length ? otherJokes : jokes;
                lastJoke = choices[Math.floor(Math.random() * choices.length)] || '';
                output.textContent = lastJoke || 'Файл порожній.';
            } else {
                output.textContent = 'Не вдалося завантажити жарти.';
            }
        }
    };
    xhr.open('GET', 'jokes.txt', true);
    xhr.send();
}
document.getElementById('new-joke').addEventListener('click', loadJoke);
loadJoke();
