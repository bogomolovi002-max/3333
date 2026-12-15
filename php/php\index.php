<?php
require __DIR__ . '/config.php';
renderHeader('Конференции.РФ — идеи, которые меняют будущее');
?>

<section class="hero">
    <div class="container">
        <p class="eyebrow">Ежегодная встреча специалистов</p>
        <h1>Идеи, которые меняют будущее</h1>
        <p>Обсуждаем технологии, делимся опытом и знакомимся с людьми, которые создают новые цифровые продукты.</p>
        <a href="request.php" class="btn btn-light">Подать заявку</a>
    </div>
</section>

<section class="section" id="about">
    <div class="container">
        <p class="eyebrow">О мероприятии</p>
        <h2 class="section-title">Больше, чем конференция</h2>
        <p class="section-lead">Один день лекций, практических выступлений и знакомств. Для начинающих специалистов и тех, кто уже работает в IT.</p>
        <div class="cards">
            <div class="card">
                <div class="num">01</div>
                <h3>Полезные доклады</h3>
                <p>Практические знания от специалистов из индустрии.</p>
            </div>
            <div class="card">
                <div class="num">02</div>
                <h3>Новые знакомства</h3>
                <p>Возможность найти коллег, команду или наставника.</p>
            </div>
            <div class="card">
                <div class="num">03</div>
                <h3>Живое общение</h3>
                <p>Обсуждаем идеи и задаём вопросы спикерам.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" id="program" style="padding-top:0;">
    <div class="container">
        <p class="eyebrow">Расписание</p>
        <h2 class="section-title">Программа дня</h2>
        <div class="program">
            <div class="program-row">
                <div class="program-time">10:00</div>
                <div>
                    <h3>Регистрация участников</h3>
                    <p>Знакомство и приветственный кофе.</p>
                </div>
            </div>
            <div class="program-row">
                <div class="program-time">11:00</div>
                <div>
                    <h3>Технологии и люди</h3>
                    <p>Выступления приглашённых специалистов.</p>
                </div>
            </div>
            <div class="program-row">
                <div class="program-time">14:00</div>
                <div>
                    <h3>Практические сессии</h3>
                    <p>Разбираем реальные задачи и решения.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" id="request" style="padding-top:0;">
    <div class="container">
        <div class="request-grid">
            <div>
                <p class="eyebrow">Участие</p>
                <h2 class="section-title">Оставить заявку</h2>
                <p class="section-lead">Заполните форму, чтобы сообщить организаторам о своём желании принять участие в конференции.</p>
            </div>
            <?php require __DIR__ . '/request-form.php'; ?>
        </div>
    </div>
</section>

<?php
renderFooter();