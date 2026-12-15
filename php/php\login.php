<?php
require __DIR__ . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($login === '' || $password === '') {
        $error = 'Введите логин и пароль';
    } else {
        try {
            $db = getDb();
            $stmt = $db->prepare('SELECT id, login, password, fullname FROM users WHERE login = ? OR email = ?');
            $stmt->execute([$login, $login]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = (int)$user['id'];
                $_SESSION['login'] = $user['login'];
                $_SESSION['fullname'] = $user['fullname'];

                header('Location: request.php');
                exit;
            }
            $error = 'Неверный логин или пароль';
        } catch (PDOException $e) {
            error_log('login.php DB error: ' . $e->getMessage());
            $error = 'Ошибка базы данных';
        }
    }
}

renderHeader('Вход — Конференции.РФ');
?>

<section class="section">
    <div class="container">
        <div class="auth-wrap">
            <p class="eyebrow">Аккаунт</p>
            <h2 class="section-title">Вход</h2>
            <div class="form-card auth-card" style="margin-top:32px;">
                <?php if ($error !== ''): ?>
                    <p class="form-error"><?= htmlspecialchars($error) ?></p>
                <?php endif; ?>
                <form method="post" action="login.php">
                    <div class="field">
                        <label for="login">Логин или email</label>
                        <input type="text" id="login" name="login" required>
                    </div>
                    <div class="field">
                        <label for="password">Пароль</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-dark">Войти</button>
                    <p class="auth-link">Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
                </form>
            </div>
        </div>
    </div>
</section>

<?php
renderFooter();