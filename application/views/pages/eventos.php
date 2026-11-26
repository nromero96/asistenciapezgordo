<?php $this->load->view('layouts/header'); ?>

<style>
.evento-card {
    border: 1px solid #e5e9ed;
    border-radius: 14px;
    box-shadow: 0 3px 10px rgba(25, 48, 65, .06);
}
.evento-card .card-body {
    padding: 1.25rem;
}
.evento-card-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 2.5rem;
    height: 2.5rem;
    border-radius: .75rem;
    background: #e9f6f9;
    color: #246777;
}
.evento-card-title,
.evento-card-detail {
    overflow-wrap: anywhere;
}
.evento-card-title {
    font-size: 1.125rem;
    font-weight: 600;
    line-height: 1.35;
}
.evento-card-detail {
    color: #515b63;
}
.evento-card .card-footer {
    padding: .85rem 1.25rem;
    border-top: 1px solid #eef0f2;
}
</style>

<div class="content">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <h2 class="mb-2 mr-3">Eventos</h2>
        <button type="button" id="nuevo-evento" class="btn btn-primary mt-0 mb-2"
                data-toggle="modal" data-target="#modal-evento">
            <i class="fa fa-plus mr-1" aria-hidden="true"></i> Nuevo evento
        </button>
    </div>

    <?php if (!$eventos): ?>
        <p class="text-muted">Todavía no hay eventos.</p>
    <?php else: ?>
        <div class="row">
            <?php foreach ($eventos as $evento): ?>
                <div class="col-12 col-md-6 col-xl-4 mb-4 d-flex">
                    <article class="card evento-card w-100 mb-0">
                        <div class="card-body">
                            <span class="evento-card-icon mb-3" aria-hidden="true"><i class="fa fa-calendar"></i></span>
                            <h3 class="evento-card-title mb-3"><?= html_escape($evento->nombre) ?></h3>
                            <?php if ($evento->fecha !== null): ?>
                                <div class="evento-card-detail mb-2">
                                    <i class="fa fa-calendar-o fa-fw mr-1" aria-hidden="true"></i>
                                    <time datetime="<?= html_escape($evento->fecha) ?>"><?= html_escape((new DateTimeImmutable($evento->fecha))->format('d/m/Y')) ?></time>
                                </div>
                            <?php endif; ?>
                            <?php if ($evento->ubicacion !== null): ?>
                                <div class="evento-card-detail">
                                    <i class="fa fa-map-marker fa-fw mr-1" aria-hidden="true"></i>
                                    <?= html_escape($evento->ubicacion) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="card-footer mt-auto">
                            <a class="btn btn-outline-primary btn-sm m-0"
                               href="<?= html_escape(site_url('eventos/' . $evento->id . '/asistencia')) ?>"
                               aria-label="<?= html_escape('Abrir asistencia de ' . $evento->nombre) ?>">
                                Abrir asistencia <i class="fa fa-arrow-right ml-1" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<div class="modal fade" id="modal-evento" tabindex="-1" role="dialog" aria-labelledby="titulo-modal-evento" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form id="form-evento" class="modal-content" method="post" action="<?= html_escape(site_url('eventos/crear')) ?>">
            <div class="modal-header">
                <h3 id="titulo-modal-evento" class="modal-title h5">Nuevo evento</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="nombre-evento">Nombre del evento</label>
                    <input type="text" name="nombre" id="nombre-evento" class="form-control" maxlength="150" required>
                </div>
                <div class="form-group">
                    <label for="fecha-evento">Fecha</label>
                    <input type="date" name="fecha" id="fecha-evento" class="form-control" min="1000-01-01" max="9999-12-31" required>
                </div>
                <div class="form-group mb-0">
                    <label for="ubicacion-evento">Ubicación</label>
                    <input type="text" name="ubicacion" id="ubicacion-evento" class="form-control" maxlength="250" required>
                </div>
                <p id="estado-evento" role="status" class="mb-0"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary mr-2" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Crear evento</button>
            </div>
        </form>
    </div>
</div>

<?php $this->load->view('layouts/footer'); ?>

<script>
$(function () {
    var modal = $('#modal-evento');
    var form = $('#form-evento');
    var submit = form.find('button[type=submit]');
    var dismiss = form.find('[data-dismiss=modal]');
    var status = $('#estado-evento');

    modal.on('shown.bs.modal', function () {
        $('#nombre-evento').trigger('focus');
    }).on('hide.bs.modal', function (event) {
        if (submit.prop('disabled')) {
            event.preventDefault();
        }
    }).on('hidden.bs.modal', function () {
        form[0].reset();
        status.text('').removeClass('mt-3 text-danger');
    });

    form.on('submit', function (event) {
        event.preventDefault();
        if (submit.prop('disabled')) {
            return;
        }
        submit.prop('disabled', true);
        dismiss.prop('disabled', true);
        status.removeClass('text-danger').addClass('mt-3').text('Creando evento…');
        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            dataType: 'json'
        }).done(function (result) {
            window.location.assign(result.url);
        }).fail(function (xhr) {
            status.addClass('text-danger').text(xhr.responseJSON && xhr.responseJSON.message || 'No se pudo crear el evento.');
            submit.prop('disabled', false);
            dismiss.prop('disabled', false);
        });
    });
});
</script>
