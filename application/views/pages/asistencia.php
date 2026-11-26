<?php $this->load->view('layouts/header'); ?>

<style>
#asistencia-evento .asistencia-toolbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: .75rem;
}
#asistencia-evento .asistencia-toolbar form {
    flex: 1 1 16rem;
}
#asistencia-evento .asistencia-resumen {
    display: flex;
    flex-wrap: wrap;
    gap: .35rem 1rem;
    color: #515b63;
}
#asistencia-evento .asistencia-resumen strong {
    color: #252b31;
}
#asistencia-evento .asistencia-tabla th,
#asistencia-evento .asistencia-tabla td {
    padding: .65rem 0;
    vertical-align: middle;
}
#asistencia-evento .asistencia-tabla td:first-child {
    padding-right: .75rem;
    overflow-wrap: anywhere;
}
#asistencia-evento .asistencia-tabla td:last-child {
    white-space: nowrap;
}
#asistencia-evento .asistencia-tabla label {
    margin-bottom: 0;
}
#asistencia-evento .asistencia-fecha {
    color: #515b63;
    font-size: .75rem;
}
#asistencia-evento .asistencia-coincidencia {
    padding: 0;
    border-radius: .2em;
    background-color: #fff1cb;
    color: inherit;
}
#asistencia-evento [role="status"]:empty {
    display: none;
}
#modalregistro .modal-content {
    border-radius: 14px;
}
#modalregistro .modal-header,
#modalregistro .modal-body,
#modalregistro .modal-footer {
    padding: 1rem 1.25rem;
}
#modalregistro .modal-header,
#modalregistro .modal-footer {
    border-color: #e9ecef;
}
#modalregistro label,
#modalregistro legend {
    color: #252b31;
    font-weight: 600;
}
#modalregistro .registro-opciones {
    display: flex;
    flex-wrap: wrap;
    gap: .65rem;
}
#modalregistro .registro-opcion {
    display: flex;
    flex: 1 1 8rem;
    align-items: center;
    gap: .55rem;
    min-height: 44px;
    margin: 0;
    padding: .65rem .8rem;
    border: 1px solid #d8dee3;
    border-radius: .55rem;
    cursor: pointer;
}
#modalregistro .registro-opcion:has(input:checked) {
    background: #e9f6f9;
    border-color: #328198;
}
#modalregistro .registro-opcion input {
    width: 1rem;
    height: 1rem;
    accent-color: #246777;
}
#modalregistro #asistencia-form-estado:empty {
    display: none;
}
</style>

<div class="content" id="asistencia-evento" data-endpoint="<?= html_escape(site_url('eventos/' . $evento->id . '/asistencia')) ?>">
    <a href="<?= html_escape(site_url('eventos')) ?>">&larr; Volver a eventos</a>
    <h2 class="mt-2 mb-2"><?= html_escape($evento->nombre) ?></h2>
    <?php $this->load->view('pages/evento_datos', ['evento' => $evento]); ?>

    <section class="card mt-3" aria-labelledby="asistencia-lista-titulo">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                <h3 id="asistencia-lista-titulo" class="h5 mb-2 mr-3">Asistentes recientes</h3>
                <a href="<?= html_escape(site_url('eventos/' . $evento->id . '/asistencia/descargarAsistentesCSV')) ?>" class="btn btn-outline-secondary btn-sm mt-0 mb-2">
                    <i class="fa fa-download mr-1" aria-hidden="true"></i> Descargar CSV
                </a>
            </div>

            <div class="asistencia-toolbar mb-3">
                <form id="formbuscarregistro" role="search" aria-label="Buscar asistentes">
                    <label for="searchname" class="sr-only">Nombre o tipo de asistente</label>
                    <div class="input-group mb-0">
                        <input type="search" name="searchname" id="searchname" maxlength="250"
                               class="form-control" placeholder="Buscar por nombre o tipo">
                        <div class="input-group-append">
                            <button type="submit" id="sbt" class="btn btn-primary m-0">Buscar</button>
                        </div>
                    </div>
                </form>
                <button type="button" id="addasistente" class="btn btn-outline-primary m-0">
                    <i class="fa fa-plus mr-1" aria-hidden="true"></i> Registrar asistente
                </button>
                <button type="button" id="abrir-importacion-asistencia" class="btn btn-outline-secondary m-0"
                        data-toggle="modal" data-target="#modal-importacion-asistencia">
                    <i class="fa fa-upload mr-1" aria-hidden="true"></i> Importar Excel
                </button>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                <div class="asistencia-resumen small" aria-label="Resumen del evento">
                    <span><strong id="p_asistentes">-</strong> presentes</span>
                    <span><strong id="p_pendientes">-</strong> pendientes</span>
                    <span><strong id="p_total">-</strong> en total</span>
                </div>
                <button type="button" id="asistencia-quitar-filtro" class="btn btn-link btn-sm m-0" hidden>Quitar filtro</button>
            </div>
            <p id="asistencia-resumen-estado" role="status" class="small text-danger mb-2"></p>
            <p id="asistencia-estado" role="status" class="small mb-2"></p>

            <table class="table asistencia-tabla mb-0" id="mitblista">
                <thead>
                    <tr>
                        <th scope="col">Nombre</th>
                        <th scope="col" class="text-right">Asistencia</th>
                    </tr>
                </thead>
                <tbody id="datalist"></tbody>
            </table>
        </div>
    </section>
</div>

<div class="modal fade" id="modalregistro" tabindex="-1" role="dialog" aria-labelledby="asistencia-registro-titulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form id="formregistro" class="modal-content" method="post">
            <div class="modal-header">
                <h5 id="asistencia-registro-titulo" class="modal-title font-weight-bold">Registrar asistente</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="nombre">Nombre</label>
                    <input type="text" name="nombre" id="nombre" maxlength="250" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="tipo">Tipo</label>
                    <input type="text" name="tipo" id="tipo" maxlength="250" class="form-control" required>
                    <div class="mt-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary mr-1" data-tipo="Invitado">Invitado</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-tipo="Fan">Fan</button>
                    </div>
                </div>
                <fieldset class="form-group mb-0">
                    <legend class="h6 mb-2">¿Ya llegó?</legend>
                    <div class="registro-opciones">
                        <label class="registro-opcion">
                            <input type="radio" name="ingreso" value="no" checked required>
                            <span>No, pendiente</span>
                        </label>
                        <label class="registro-opcion">
                            <input type="radio" name="ingreso" value="si">
                            <span>Sí, presente</span>
                        </label>
                    </div>
                </fieldset>
                <p id="asistencia-form-estado" role="status" class="small mt-3 mb-0"></p>
            </div>
            <div class="modal-footer">
                <button type="button" id="btnreset" class="btn btn-outline-secondary mr-2" data-dismiss="modal">Cancelar</button>
                <button type="submit" id="btnsave" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modal-importacion-asistencia" tabindex="-1" role="dialog" aria-labelledby="titulo-importacion-asistencia" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form id="form-importacion-asistencia" class="modal-content" method="post" enctype="multipart/form-data">
            <div class="modal-header">
                <h5 class="modal-title" id="titulo-importacion-asistencia">Importar asistentes</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>La lista se agregará a <strong><?= html_escape($evento->nombre) ?></strong>.</p>
                <div class="form-group">
                    <label for="archivo-asistencia">Archivo de Excel</label>
                    <input type="file" name="archivo" id="archivo-asistencia" class="form-control-file"
                           accept=".xlsx,.xls" aria-describedby="formato-importacion-asistencia" required>
                </div>
                <p id="formato-importacion-asistencia" class="small text-muted mb-0">
                    En la primera fila de la primera hoja, escribe <strong>Nombre</strong> en A y <strong>Tipo</strong> en B.
                    Los asistentes se agregan como pendientes y sin fecha de marcación.
                    Formatos .xlsx y .xls. Hasta 5 MB y 5.000 asistentes.
                </p>
                <p id="estado-importacion-asistencia" role="status" class="mb-0"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Importar lista</button>
            </div>
        </form>
    </div>
</div>

<?php $this->load->view('layouts/footer'); ?>

<?php
$asistenciaScript = 'assets/js/pages/asistencia.js';
$asistenciaVersion = hash_file('sha256', FCPATH . $asistenciaScript);
?>
<script src="<?= html_escape(base_url($asistenciaScript) . '?v=' . $asistenciaVersion) ?>"></script>
