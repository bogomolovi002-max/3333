<?php
require __DIR__ . '/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    $fullname = trim($_POST['fullname'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($login === '' || $password === '' || $fullname === '' || $email === '') {
        $error = 'Заполните обязательные поля';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Некорректный email';
    } elseif (mb_strlen($password) < 6) {
        $error = 'Пароль должен содержать не менее 6 символов';
    } else {
        try {
            $db = getDb();

            $stmt = $db->prepare('SELECT id FROM users WHERE login = ?');
            $stmt->execute([$login]);
            if ($stmt->fetch()) {
                $error = 'Такой логин уже занят, выберите другой';
            } else {
                $stmt = $db->prepare('SELECT id, login FROM users WHERE email = ?');
                $stmt->execute([$email]);
                $existing = $stmt->fetch();

                $hash = password_hash($password, PASSWORD_DEFAULT);

                if ($existing && strpos($existing['login'], 'guest_') !== 0) {
                    $error = 'Этот email уже зарегистрирован — войдите под ним';
                } elseif ($existing) {
                    // Гостевой аккаунт из формы заявки — занимаем его
                    $stmt = $db->prepare('UPDATE users SET login = ?, password = ?, fullname = ?, phone = ? WHERE id = ?');
                    $stmt->execute([$login, $hash, $fullname, $phone, $existing['id']]);
                    header('Location: login.php');
                    exit;
                } else {
                    $stmt = $db->prepare('INSERT INTO users (login, password, fullname, phone, email) VALUES (?, ?, ?, ?, ?)');
                    $stmt->execute([$login, $hash, $fullname, $phone, $email]);
                    header('Location: login.php');
                    exit;
                }
            }
        } catch (PDOException $e) {
            error_log('register.php DB error: ' . $e->getMessage());
            $error = 'Ошибка базы данных';
        }
    }
}

renderHeader('Регистрация — Конференции.РФ');
?>

<section class="section">
    <div class="container">
        <div class="auth-wrap">
            <p class="eyebrow">Аккаунт</p>
            <h2 class="section-title">Регистрация</h2>
            <div class="form-card auth-card" style="margin-top:32px;">
                <?php if ($error !== ''): ?>
                    <p class="form-error"><?= htmlspecialchars($error) ?></p>
                <?php endif; ?>
                <form method="post" action="register.php">
                    <div class="field">
                        <label for="login">Логин</label>
                        <input type="text" id="login" name="login" value="<?= htmlspecialchars($_POST['login'] ?? '') ?>" required>
                    </div>
                    <div class="field">
                        <label for="password">Пароль</label>
                        <input type="password" id="password" name="password" minlength="6" required>
                    </div>
                    <div class="field">
                        <label for="fullname">ФИО</label>
                        <input type="text" id="fullname" name="fullname" placeholder="Например, Анна Иванова" value="<?= htmlspecialchars($_POST['fullname'] ?? '') ?>" required>
                    </div>
                    <div class="field">
                        <label for="phone">Телефон</label>
                        <input type="tel" id="phone" name="phone" placeholder="+7 (___) ___-__-__" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                    </div>
                    <div class="field">
                        <label for="email">Электронная почта</label>
                        <input type="email" id="email" name="email" placeholder="name@example.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                    </div>
                    <button type="submit" class="btn btn-dark">Зарегистрироваться</button>
                    <p class="auth-link">Уже есть аккаунт? <a href="login.php">Войти</a></p>
                </form>
            </div>
        </div>
    </div>
</section>

<?php
renderFooter();