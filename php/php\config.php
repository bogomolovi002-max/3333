<?php
// config.php — подключение к БД, шапка и подвал сайта Конференции.РФ

define('DB_HOST', 'localhost');
define('DB_NAME', 'conference_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function getDb(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $pdo;
}

// Шапка
function renderHeader(string $title = 'Конференции.РФ'): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $currentUser = $_SESSION['fullname'] ?? null;
    ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: "Inter", "Segoe UI", Arial, sans-serif;
            line-height: 1.6; color: #1a1f2e; background: #fff;
            -webkit-font-smoothing: antialiased;
            display: flex; flex-direction: column; min-height: 100vh;
        }
        main { flex: 1 0 auto; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 40px; }
        a { color: inherit; }

        .site-header { background: #fff; border-bottom: 1px solid #eef0f4; }
        .site-header .container {
            display: flex; align-items: center; justify-content: space-between;
            height: 72px;
        }
        .logo { font-size: 22px; font-weight: 800; letter-spacing: -0.02em; text-decoration: none; }
        .logo span { color: #e8552b; }
        .site-nav { display: flex; align-items: center; gap: 28px; font-size: 15px; }
        .site-nav a { text-decoration: none; color: #5b6273; }
        .site-nav a:hover { color: #1a1f2e; }
        .site-nav .nav-user { color: #1a1f2e; font-weight: 600; }

        .eyebrow {
            color: #e8552b; font-size: 12px; font-weight: 700;
            letter-spacing: 0.14em; text-transform: uppercase; margin-bottom: 14px;
        }
        .section { padding: 96px 0; }
        h2.section-title { font-size: 44px; font-weight: 800; letter-spacing: -0.02em; line-height: 1.1; }
        .section-lead { margin-top: 18px; color: #6b7280; font-size: 17px; max-width: 560px; }

        .hero {
            color: #fff; padding: 130px 0 150px;
            background:
                radial-gradient(900px 500px at 88% 35%, rgba(232, 85, 43, .9), rgba(232, 85, 43, 0) 65%),
                linear-gradient(115deg, #1b2544 0%, #232f52 55%, #3a3050 78%, #7a4636 100%);
        }
        .hero .eyebrow { color: #ff7a4d; }
        .hero h1 {
            font-size: 64px; line-height: 1.05; font-weight: 800;
            letter-spacing: -0.03em; max-width: 620px;
        }
        .hero p { margin-top: 26px; font-size: 19px; color: rgba(255, 255, 255, .82); max-width: 520px; }
        .btn {
            display: inline-block; border: none; cursor: pointer; text-decoration: none;
            font-family: inherit; font-size: 16px; font-weight: 600;
            padding: 15px 30px; border-radius: 5px; transition: .2s;
        }
        .btn-light { background: #fff; color: #1c2742; }
        .btn-light:hover { background: #f1f3f8; }
        .btn-dark { background: #1c2742; color: #fff; width: 100%; }
        .btn-dark:hover { background: #2a3760; }
        .hero .btn { margin-top: 34px; }

        .cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-top: 48px; }
        .card {
            border: 1px solid #e6e8ee; border-radius: 10px; padding: 30px 28px;
            background: #fff;
        }
        .card .num { color: #e8552b; font-weight: 700; font-size: 14px; }
        .card h3 { margin-top: 14px; font-size: 20px; font-weight: 700; }
        .card p { margin-top: 10px; color: #6b7280; font-size: 15px; }

        .program { margin-top: 48px; }
        .program-row {
            display: grid; grid-template-columns: 140px 1fr; gap: 24px;
            padding: 26px 0; border-bottom: 1px solid #e6e8ee;
        }
        .program-row:first-child { border-top: 1px solid #e6e8ee; }
        .program-time { color: #e8552b; font-weight: 700; font-size: 19px; }
        .program-row h3 { font-size: 18px; font-weight: 700; color: #23283a; }
        .program-row p { color: #6b7280; font-size: 15px; margin-top: 4px; }

        .request-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 64px; align-items: start; }
        .form-card {
            background: #fff; border: 1px solid #eceef4; border-radius: 14px;
            box-shadow: 0 18px 50px rgba(20, 30, 60, .08); padding: 34px;
        }
        .field { margin-bottom: 20px; }
        .field label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px; }
        .field input, .field select, .field textarea {
            width: 100%; padding: 13px 14px; font-family: inherit; font-size: 15px;
            color: #1a1f2e; border: 1px solid #dfe2ea; border-radius: 7px; background: #fff;
            outline: none; transition: border-color .15s;
        }
        .field input:focus, .field select:focus, .field textarea:focus { border-color: #1c2742; }
        .field textarea { min-height: 120px; resize: vertical; }
        .field input::placeholder, .field textarea::placeholder { color: #9aa1b1; }
        .form-note { margin-top: 14px; font-size: 13px; color: #8b92a3; }
        .form-success {
            display: none; background: #eef7f0; border: 1px solid #cfe8d6; color: #25603a;
            border-radius: 8px; padding: 16px 18px; font-size: 15px; margin-bottom: 22px;
        }
        .form-success.show { display: block; }

        .site-footer { background: #222b45; color: #fff; padding: 42px 0; margin-top: 0; }
        .site-footer .container { display: flex; align-items: center; justify-content: space-between; gap: 20px; }
        .site-footer .logo { color: #fff; font-size: 21px; }
        .site-footer .copy { color: rgba(255, 255, 255, .65); font-size: 14px; }

        .auth-wrap { max-width: 520px; margin: 0 auto; }
        .auth-card { margin-top: 0; }
        .form-error {
            background: #fdeeee; border: 1px solid #f3cccc; color: #9d2b2b;
            border-radius: 8px; padding: 13px 16px; font-size: 14px; margin-bottom: 20px;
        }
        .auth-link { margin-top: 18px; font-size: 14px; color: #6b7280; }
        .auth-link a { color: #1c2742; font-weight: 600; }

        @media (max-width: 900px) {
            .container { padding: 0 22px; }
            .site-header .container { height: auto; padding-top: 16px; padding-bottom: 16px; flex-direction: column; gap: 12px; }
            .site-nav { flex-wrap: wrap; justify-content: center; gap: 16px; }
            .hero { padding: 90px 0 100px; }
            .hero h1 { font-size: 42px; }
            .section { padding: 64px 0; }
            h2.section-title { font-size: 32px; }
            .cards, .request-grid { grid-template-columns: 1fr; }
            .program-row { grid-template-columns: 80px 1fr; }
            .site-footer .container { flex-direction: column; text-align: center; }
        }
    </style>
</head>
<body>
<header class="site-header">
    <div class="container">
        <a class="logo" href="index.php">Конференции<span>.РФ</span></a>
        <nav class="site-nav">
            <a href="index.php#about">О конференции</a>
            <a href="index.php#program">Программа</a>
            <a href="request.php">Заявка</a>
            <?php if ($currentUser): ?>
                <span class="nav-user"><?= htmlspecialchars($currentUser) ?></span>
                <a href="logout.php">Выход</a>
            <?php else: ?>
                <a href="login.php">Вход</a>
                <a href="register.php">Регистрация</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main>
    <?php
}

// Подвал
function renderFooter(): void {
    ?>
</main>
<footer class="site-footer">
    <div class="container">
        <span class="logo">Конференции<span>.РФ</span></span>
        <span class="copy">&copy; <?= date('Y') ?> Конференции РФ &middot; Учебный проект</span>
    </div>
</footer>
</body>
</html>
    <?php
}

// Подключение к БД при инициализации (ошибка не роняет сайт)
try {
    getDb();
} catch (PDOException $e) {
    error_log('DB connection failed: ' . $e->getMessage());
}