<?php if ($evento->fecha !== null || $evento->ubicacion !== null): ?>
    <p class="text-muted mb-3">
        <?php if ($evento->fecha !== null): ?>
            Fecha <time datetime="<?= html_escape($evento->fecha) ?>"><?= html_escape((new DateTimeImmutable($evento->fecha))->format('d/m/Y')) ?></time>
        <?php endif; ?>
        <?php if ($evento->fecha !== null && $evento->ubicacion !== null): ?>
            <span aria-hidden="true"> · </span>
        <?php endif; ?>
        <?php if ($evento->ubicacion !== null): ?>
            Ubicación <?= html_escape($evento->ubicacion) ?>
        <?php endif; ?>
    </p>
<?php endif; ?>
