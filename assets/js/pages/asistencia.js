$(function () {
    var endpoint = $('#asistencia-evento').attr('data-endpoint') + '/';
    var list = $('#datalist');
    var search = $('#searchname');
    var clearFilters = $('#asistencia-quitar-filtro');
    var registration = $('#formregistro');
    var typeField = $('#tipo');
    var listStatus = $('#asistencia-estado');
    var formStatus = $('#asistencia-form-estado');
    var summaryRequest;
    var busy = false;

    function setBusy(value) {
        busy = value;
        list.find('.cbxasistencia').prop('disabled', value);
        $('#sbt, #asistencia-quitar-filtro, #addasistente, #btnsave, #btnreset, #abrir-importacion-asistencia').prop('disabled', value);
    }

    function errorMessage(xhr, fallback) {
        return xhr.responseJSON && xhr.responseJSON.message || fallback;
    }

    function appendHighlighted(container, value, pattern) {
        var content = value == null ? '' : String(value);
        if (!pattern) {
            return container.text(content);
        }

        var offset = 0;
        for (var match of content.matchAll(pattern)) {
            container.append(document.createTextNode(content.slice(offset, match.index)));
            container.append($('<mark>', { class: 'asistencia-coincidencia' }).text(match[0]));
            offset = match.index + match[0].length;
        }
        return container.append(document.createTextNode(content.slice(offset)));
    }

    function renderRows(rows, term) {
        list.empty();
        var pattern = term ? new RegExp(term.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'), 'giu') : null;
        rows.forEach(function (row) {
            var id = 'swasistencia' + row.id;
            var input = $('<input>', {
                id: id,
                type: 'checkbox',
                class: 'cbxasistencia',
                'data-id': row.id,
                'data-version': row.version_asistencia,
                'aria-label': 'Asistencia de ' + row.nombre
            }).prop('checked', row.ingreso === 'si').prop('disabled', busy);
            var toggle = $('<label>', { for: id, class: 'toggle-switchy', 'data-size': 'xs' }).append(
                input,
                $('<span>', { class: 'toggle' }).append($('<span>', { class: 'switch' }))
            );

            list.append($('<tr>').append(
                $('<td>').append(
                    appendHighlighted($('<div>', { class: 'font-weight-bold' }), row.nombre, pattern),
                    appendHighlighted($('<div>', { class: 'asistencia-fecha' }), row.tipo, pattern)
                ),
                $('<td>', { class: 'text-right' }).append(
                    toggle,
                    $('<div>', { class: 'fecharegistro asistencia-fecha' }).text(row.fechayhora === '-' ? '' : row.fechayhora)
                )
            ));
        });

        $('#asistencia-lista-titulo').text(term ? 'Resultados de búsqueda' : 'Asistentes recientes');
        clearFilters.prop('hidden', !term);
        listStatus.text(rows.length ? '' : term
            ? 'No se encontraron asistentes con esa búsqueda.'
            : 'Todavía no hay asistentes registrados.');
    }

    function loadRows(term, message) {
        setBusy(true);
        listStatus.text(term ? 'Buscando…' : 'Cargando asistentes…');
        $.ajax({
            url: endpoint + (term ? 'buscarAsistente' : 'showAllRegistro'),
            method: term ? 'POST' : 'GET',
            data: term ? { searchname: term } : undefined,
            dataType: 'json'
        }).done(function (rows) {
            renderRows(rows, term);
            if (message) {
                listStatus.text(message);
            }
        }).fail(function (xhr) {
            listStatus.text(errorMessage(xhr, 'No se pudo cargar la lista. Intenta de nuevo.'));
        }).always(function () {
            setBusy(false);
        });
    }

    function refreshSummary() {
        if (summaryRequest) {
            summaryRequest.abort();
        }
        summaryRequest = $.getJSON(endpoint + 'getResumen').done(function (summary) {
            $('#p_asistentes').text(summary.asistieron);
            $('#p_pendientes').text(summary.no_asistieron);
            $('#p_total').text(summary.total);
            $('#asistencia-resumen-estado').text('');
        }).fail(function (xhr, status) {
            if (status !== 'abort') {
                $('#p_asistentes, #p_pendientes, #p_total').text('-');
                $('#asistencia-resumen-estado').text(errorMessage(xhr, 'No se pudo actualizar el resumen.'));
            }
        });
    }

    function updateRow(input, row) {
        input.prop('checked', row.ingreso === 'si').attr('data-version', row.version_asistencia);
        input.closest('tr').find('.fecharegistro').text(row.fechayhora === '-' ? '' : row.fechayhora);
    }

    list.on('change', '.cbxasistencia', function () {
        var input = $(this);
        var checked = input.prop('checked');
        if (busy) {
            input.prop('checked', !checked);
            return;
        }
        if (!checked && !window.confirm('¿Quieres desmarcar la asistencia de esta persona?')) {
            input.prop('checked', true);
            return;
        }

        setBusy(true);
        listStatus.text('Guardando asistencia…');
        $.ajax({
            url: endpoint + 'updateAsistencia',
            method: 'POST',
            dataType: 'json',
            data: {
                idu: input.attr('data-id'),
                ingreso: checked ? 'si' : 'no',
                version: input.attr('data-version')
            }
        }).done(function (row) {
            updateRow(input, row);
            listStatus.text('Asistencia actualizada.');
            refreshSummary();
        }).fail(function (xhr) {
            if (xhr.status === 409 && xhr.responseJSON && xhr.responseJSON.asistencia) {
                updateRow(input, xhr.responseJSON.asistencia);
                refreshSummary();
            } else {
                input.prop('checked', !checked);
            }
            listStatus.text(errorMessage(xhr, 'No se pudo confirmar el cambio. Vuelve a buscar al asistente para verificar su estado.'));
        }).always(function () {
            setBusy(false);
        });
    });

    $('#formbuscarregistro').on('submit', function (event) {
        event.preventDefault();
        if (!busy) {
            loadRows(search.val().trim());
        }
    });

    clearFilters.on('click', function () {
        if (!busy) {
            search.val('').trigger('focus');
            loadRows('');
        }
    });

    $('#addasistente').on('click', function () {
        registration[0].reset();
        formStatus.text('');
        $('#modalregistro').modal({ backdrop: 'static', keyboard: false });
    });

    $('#modalregistro').on('shown.bs.modal', function () {
        $('#nombre').trigger('focus');
    });

    registration.on('click', '[data-tipo]', function () {
        typeField.val($(this).attr('data-tipo')).trigger('focus');
    });

    registration.on('submit', function (event) {
        event.preventDefault();
        if (busy) {
            return;
        }

        var name = $('#nombre').val().trim();
        if (!name) {
            formStatus.text('Escribe el nombre del asistente.');
            $('#nombre').trigger('focus');
            return;
        }

        var type = typeField.val().trim();
        if (!type) {
            formStatus.text('Escribe el tipo de asistente.');
            typeField.trigger('focus');
            return;
        }

        $('#nombre').val(name);
        typeField.val(type);
        var data = registration.serialize();
        setBusy(true);
        formStatus.text('Guardando asistente…');
        $.ajax({
            url: endpoint + 'addAsistente',
            method: 'POST',
            dataType: 'json',
            data: data
        }).done(function () {
            $('#modalregistro').modal('hide');
            search.val('');
            loadRows('');
            refreshSummary();
        }).fail(function (xhr) {
            formStatus.text(errorMessage(xhr, 'No se pudo registrar al asistente. Intenta de nuevo.'));
            setBusy(false);
        });
    });

    var importModal = $('#modal-importacion-asistencia');
    var importForm = $('#form-importacion-asistencia');
    var importSubmit = importForm.find('button[type=submit]');
    var importStatus = $('#estado-importacion-asistencia');

    importModal.on('hide.bs.modal', function (event) {
        if (importSubmit.prop('disabled')) {
            event.preventDefault();
        }
    }).on('hidden.bs.modal', function () {
        importForm[0].reset();
        importStatus.removeClass('mt-3 text-danger').text('');
    });

    importForm.on('submit', function (event) {
        event.preventDefault();
        if (busy) {
            return;
        }
        var data = new FormData(this);
        setBusy(true);
        importSubmit.prop('disabled', true);
        importStatus.removeClass('text-danger').addClass('mt-3').text('Importando asistentes…');
        $.ajax({
            url: endpoint + 'importarAsistentes',
            method: 'POST',
            data: data,
            processData: false,
            contentType: false,
            dataType: 'json'
        }).done(function (result) {
            importSubmit.prop('disabled', false);
            importModal.modal('hide');
            search.val('');
            var message = result.importados === 1 ? 'Se importó 1 asistente.' : 'Se importaron ' + result.importados + ' asistentes.';
            loadRows('', message);
            refreshSummary();
        }).fail(function (xhr) {
            importStatus.addClass('text-danger').text(errorMessage(xhr, 'No se pudo confirmar la importación. Revisa la lista antes de volver a importar.'));
            importSubmit.prop('disabled', false);
            setBusy(false);
        });
    });

    loadRows('');
    refreshSummary();
});
