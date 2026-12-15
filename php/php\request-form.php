<div class="form-card">
    <p class="form-success" id="formSuccess">Заявка отправлена. Мы свяжемся с вами по указанной почте.</p>
    <form id="requestForm" method="post" action="submit.php" novalidate>
        <div class="field">
            <label for="fullname">Ваше имя</label>
            <input type="text" id="fullname" name="fullname" placeholder="Например, Анна Иванова" required>
        </div>
        <div class="field">
            <label for="email">Электронная почта</label>
            <input type="email" id="email" name="email" placeholder="name@example.com" required>
        </div>
        <div class="field">
            <label for="format">Формат участия</label>
            <select id="format" name="format" required>
                <option value="" selected disabled>Выберите формат</option>
                <option value="Очно">Очно</option>
                <option value="Онлайн">Онлайн</option>
                <option value="Не определился">Пока не определился</option>
            </select>
        </div>
        <button type="submit" class="btn btn-dark">Отправить заявку</button>
        <p class="form-note">Учебный пример: данные сохраняются в базу conference_db.</p>
    </form>
</div>

<script>
(function () {
    const form = document.getElementById('requestForm');
    if (!form) return;

    const success = document.getElementById('formSuccess');

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const data = Object.fromEntries(new FormData(form).entries());
        const text =
            'Отправить заявку?\n\n' +
            'Имя: ' + data.fullname + '\n' +
            'Почта: ' + data.email + '\n' +
            'Формат: ' + data.format;

        if (!window.confirm(text)) {
            return;
        }

        const button = form.querySelector('button[type="submit"]');
        button.disabled = true;
        button.textContent = 'Отправка…';

        fetch('submit.php', { method: 'POST', body: new URLSearchParams(data) })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (res && res.ok) {
                    form.reset();
                    success.classList.add('show');
                    success.scrollIntoView({ behavior: 'smooth', block: 'center' });
                } else {
                    alert('Не удалось отправить заявку: ' + ((res && res.error) || 'ошибка сервера'));
                }
            })
            .catch(function () {
                alert('Сетевая ошибка. Попробуйте ещё раз.');
            })
            .finally(function () {
                button.disabled = false;
                button.textContent = 'Отправить заявку';
            });
    });
})();
</script>