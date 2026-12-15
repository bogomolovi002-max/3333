<?php
require __DIR__ . '/config.php';
renderHeader('Оставить заявку — Конференции.РФ');
?>

<section class="section">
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