@extends('layouts.app_dash')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="mb-2">
                <h1>Maestro de Reparaciones</h1>

                <div class="top-right-button-container">
                    <button type="button" class="btn btn-outline-primary btn-lg top-right-button  mr-1" data-toggle="modal" data-backdrop="static" data-target="#exampleModal">Agregar Nueva Reparación</button>

                    {{-- Modal para crear nueva reparación --}}
                    <div class="modal fade modal-right" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Nueva Reparación</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">×</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form id="form_reparaciones" name="form_reparaciones" accept-charset="UTF-8">
                                        <input type="hidden" id="_url" name="_url" value="{{url('reparaciones')}}">
                                        <input type="hidden" id="_token" name="_token" value="{{ csrf_token() }}">
                                        @csrf

                                        <div class="form-group w-100">
                                            <label>Marca</label>
                                            <select class="form-control w-100" name="marca_id" id="marca_id">
                                                <option value="">Seleccione...</option>
                                                @foreach($marcas as $marca)
                                                    <option value="{{$marca->id}}">{{$marca->nombre}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group w-100">
                                            <label>Modelo</label>
                                            <select class="form-control w-100" name="modelo_id" id="modelo_id">
                                                <option value="">Seleccione marca primero...</option>
                                            </select>
                                        </div>
                                        <div class="form-group w-100">
                                            <label>Nombre</label>
                                            <select class="form-control w-100" name="nombre_modelo_id" id="nombre_modelo_id">
                                                <option value="">Seleccione modelo primero...</option>
                                            </select>
                                        </div>
                                        <div class="form-group w-100">
                                            <label>Prefijo Serie</label>
                                            <input type="text" class="form-control w-100" name="prefijo_serie">
                                        </div>
                                        <div class="form-group w-100">
                                            <label>Rango Serie</label>
                                            <input type="text" class="form-control w-100" name="rango_serie">
                                        </div>
                                        <div class="form-group w-100">
                                            <label>Categoría</label>
                                            <select class="form-control w-100" name="categoria_id" id="categoria_id">
                                                <option value="">Seleccione...</option>
                                                @foreach($categorias as $categoria)
                                                    <option value="{{$categoria->id}}">{{$categoria->nombre}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group w-100">
                                            <label>Componente Completo</label>
                                            <select class="form-control w-100" name="componente_id" id="componente_id">
                                                <option value="">Seleccione categoría primero...</option>
                                            </select>
                                        </div>
                                        <div class="form-group w-100">
                                            <label>Referencia</label>
                                            <input type="text" class="form-control w-100" name="referencia">
                                        </div>
                                        <div class="form-group w-100">
                                            <label>¿Es Reparación?</label>
                                            <select class="form-control w-100" name="es_reparacion">
                                                <option value="1">Sí</option>
                                                <option value="0">No</option>
                                            </select>
                                        </div>
                                        <div class="form-group w-100">
                                            <label>Tipo</label>
                                            <select class="form-control w-100" name="tipo_componente">
                                                <option value="">Seleccione...</option>
                                                <option value="Empaquetadura">Empaquetadura</option>
                                                <option value="Componente">Componente</option>
                                            </select>
                                        </div>
                                        <hr>
                                        <h6 class="mb-3"><strong>Repuestos a Utilizar</strong></h6>
                                        <div id="repuestos-container">
                                            <div class="repuesto-item mb-3 p-3 border rounded" data-index="0">
                                                <div class="form-group w-100">
                                                    <label><strong>Referencia</strong></label>
                                                    <input type="text" class="form-control w-100" name="repuestos[0][referencia]" placeholder="Ingrese la referencia del repuesto">
                                                </div>
                                                <div class="form-group w-100">
                                                    <label><strong>Descripción</strong></label>
                                                    <input type="text" class="form-control w-100" name="repuestos[0][descripcion]" placeholder="Descripción del repuesto">
                                                </div>
                                                <div class="form-group w-100">
                                                    <label><strong>Cantidad</strong></label>
                                                    <input type="number" class="form-control w-100" name="repuestos[0][cantidad]" placeholder="Cantidad" value="1" min="1">
                                                </div>
                                                <div class="form-group w-100">
                                                    <label><strong>Notas</strong></label>
                                                    <input type="text" class="form-control w-100" name="repuestos[0][notas]" placeholder="Notas adicionales">
                                                </div>
                                                <button type="button" class="btn btn-sm btn-danger w-100" onclick="eliminarRepuesto(this)">
                                                    <i class="simple-icon-trash"></i> Eliminar Repuesto
                                                </button>
                                            </div>
                                        </div>
                                        <div class="text-center mb-4">
                                            <button type="button" class="btn btn-secondary" onclick="agregarRepuesto()">
                                                <i class="simple-icon-plus"></i> Agregar Otro Repuesto
                                            </button>
                                        </div>

                                        <hr>
                                        <div class="d-flex justify-content-between">
                                            <button type="button" class="btn btn-primary" onclick="guardarReparacion()">
                                                Guardar Reparación
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">
                                                Cancelar
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Modal para edición --}}
                    <div class="modal fade modal-right" id="EditReparacion" tabindex="-1" role="dialog" aria-labelledby="EditReparacionLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="EditReparacionLabel">Editar Reparación</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">×</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form id="form_edit_reparaciones" name="form_edit_reparaciones" accept-charset="UTF-8">
                                        <input type="hidden" id="_url" name="_url" value="{{url('reparaciones')}}">
                                        <input type="hidden" id="_edit_id" name="_edit_id" value="">
                                        <input type="hidden" id="_token" value="{{ csrf_token() }}">
                                        @csrf

                                        <div class="form-group w-100">
                                            <label>Marca</label>
                                            <select class="form-control w-100" name="marca_id" id="edit_marca_id">
                                                <option value="">Seleccione...</option>
                                                @foreach($marcas as $marca)
                                                    <option value="{{$marca->id}}">{{$marca->nombre}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group w-100">
                                            <label>Modelo</label>
                                            <select class="form-control w-100" name="modelo_id" id="edit_modelo_id">
                                                <option value="">Seleccione marca primero...</option>
                                            </select>
                                        </div>
                                        <div class="form-group w-100">
                                            <label>Nombre</label>
                                            <select class="form-control w-100" name="nombre_modelo_id" id="edit_nombre_modelo_id">
                                                <option value="">Seleccione modelo primero...</option>
                                            </select>
                                        </div>
                                        <div class="form-group w-100">
                                            <label>Prefijo Serie</label>
                                            <input type="text" class="form-control w-100" name="prefijo_serie" id="edit_prefijo_serie" placeholder="Ejemplo: ABC">
                                        </div>
                                        <div class="form-group w-100">
                                            <label>Rango Serie</label>
                                            <input type="text" class="form-control w-100" name="rango_serie" id="edit_rango_serie" placeholder="Ejemplo: 001-100">
                                        </div>
                                        <div class="form-group w-100">
                                            <label>Categoría</label>
                                            <select class="form-control w-100" name="categoria_id" id="edit_categoria_id">
                                                <option value="">Seleccione...</option>
                                                @foreach($categorias as $categoria)
                                                    <option value="{{$categoria->id}}">{{$categoria->nombre}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group w-100">
                                            <label>Componente</label>
                                            <select class="form-control w-100" name="componente_id" id="edit_componente_id">
                                                <option value="">Seleccione categoría primero...</option>
                                            </select>
                                        </div>
                                        <div class="form-group w-100">
                                            <label>Referencia</label>
                                            <input type="text" class="form-control w-100" name="referencia" id="edit_referencia" placeholder="Referencia del producto">
                                        </div>
                                        <div class="form-group w-100">
                                            <label>¿Es Reparación?</label>
                                            <select class="form-control w-100" name="es_reparacion" id="edit_es_reparacion">
                                                <option value="1">Sí</option>
                                                <option value="0">No</option>
                                            </select>
                                        </div>
                                        <div class="form-group w-100">
                                            <label>Tipo (Empaquetadura/Componente)</label>
                                            <select class="form-control w-100" name="tipo_componente" id="edit_tipo_componente">
                                                <option value="">Seleccione...</option>
                                                <option value="Empaquetadura">Empaquetadura</option>
                                                <option value="Componente">Componente</option>
                                            </select>
                                        </div>

                                        <hr>
                                        <h6 class="mb-3">Repuestos</h6>
                                        <div id="edit-repuestos-container">
                                            <div class="repuesto-item mb-3 p-3 border rounded" data-index="0">
                                                <div class="form-group w-100">
                                                    <label><strong>Referencia</strong></label>
                                                    <input type="text" class="form-control w-100" name="repuestos[0][referencia]" placeholder="Ingrese la referencia del repuesto">
                                                </div>
                                                <div class="form-group w-100">
                                                    <label><strong>Descripción</strong></label>
                                                    <input type="text" class="form-control w-100" name="repuestos[0][descripcion]" placeholder="Descripción del repuesto">
                                                </div>
                                                <div class="form-group w-100">
                                                    <label><strong>Cantidad</strong></label>
                                                    <input type="number" class="form-control w-100" name="repuestos[0][cantidad]" placeholder="Cantidad" value="1" min="1">
                                                </div>
                                                <div class="form-group w-100">
                                                    <label><strong>Notas</strong></label>
                                                    <input type="text" class="form-control w-100" name="repuestos[0][notas]" placeholder="Notas adicionales">
                                                </div>
                                                <button type="button" class="btn btn-sm btn-danger w-100" onclick="eliminarRepuestoEdit(this)">
                                                    <i class="simple-icon-trash"></i> Eliminar Repuesto
                                                </button>
                                            </div>
                                        </div>

                                        <button type="button" class="btn btn-info w-100 mb-3" onclick="agregarRepuestoEdit()">
                                            <i class="simple-icon-plus"></i> Agregar Otro Repuesto
                                        </button>

                                        <div class="d-flex justify-content-between mt-4">
                                            <button type="button" class="btn btn-primary" onclick="actualizarReparacion()">Guardar</button>
                                            <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Cancelar</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="separator mb-5"></div>
            <div class="row">
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="mb-4">Filtrar Reparaciones</h5>
                            <form method="POST" id="search-form" class="tooltip-label-right" role="form">
                                <div class="row">
                                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                                        <div class="form-group">
                                            <label for="marca_filter">Marca:</label>
                                            <select class="form-control" name="marca_filter" id="marca_filter">
                                                <option value="">Todas</option>
                                                @foreach($marcas as $marca)
                                                    <option value="{{$marca->id}}">{{$marca->nombre}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                                        <div class="form-group">
                                            <label for="modelo_filter">Modelo:</label>
                                            <select class="form-control" name="modelo_filter" id="modelo_filter">
                                                <option value="">Todos</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                                        <div class="form-group">
                                            <label for="nombre_filter">Nombre:</label>
                                            <select class="form-control" name="nombre_filter" id="nombre_filter">
                                                <option value="">Todos</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                                        <div class="form-group">
                                            <label for="categoria_filter">Categoría:</label>
                                            <select class="form-control" name="categoria_filter" id="categoria_filter">
                                                <option value="">Todas</option>
                                                @foreach($categorias as $categoria)
                                                    <option value="{{$categoria->id}}">{{$categoria->nombre}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                                        <div class="form-group">
                                            <label for="componente_filter">Componente:</label>
                                            <select class="form-control" name="componente_filter" id="componente_filter">
                                                <option value="">Todos</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                                        <div class="form-group">
                                            <label for="prefijo_serie_filter">Prefijo Serie:</label>
                                            <input type="text" class="form-control" name="prefijo_serie_filter" id="prefijo_serie_filter" placeholder="Prefijo">
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                                        <div class="form-group">
                                            <label for="rango_serie_filter">Rango Serie:</label>
                                            <input type="text" class="form-control" name="rango_serie_filter" id="rango_serie_filter" placeholder="Rango">
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                                        <div class="form-group">
                                            <label for="referencia_filter">Referencia:</label>
                                            <input type="text" class="form-control" name="referencia_filter" id="referencia_filter" placeholder="Referencia">
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                                        <div class="form-group">
                                            <label for="es_reparacion_filter">¿Es Reparación?:</label>
                                            <select class="form-control" name="es_reparacion_filter" id="es_reparacion_filter">
                                                <option value="">Todos</option>
                                                <option value="1">Sí</option>
                                                <option value="0">No</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                                        <div class="form-group">
                                            <label for="tipo_componente_filter">Tipo:</label>
                                            <select class="form-control" name="tipo_componente_filter" id="tipo_componente_filter">
                                                <option value="">Todos</option>
                                                <option value="Empaquetadura">Empaquetadura</option>
                                                <option value="Componente">Componente</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <button type="submit" class="btn btn-primary">Buscar</button>
                                    <button type="button" class="btn btn-outline-secondary" onclick="limpiarFiltros()">Limpiar Filtros</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <hr>
            <table class="table table-bordered" id="reparaciones_table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Componente</th>
                        <th>Referencia</th>
                        <th>¿Es Reparación?</th>
                        <th>Tipo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Verificar que jQuery y DataTables estén disponibles
    if (typeof jQuery === 'undefined') {
        console.error('jQuery no está cargado');
    }

    $(document).ready(function() {
        console.log('Document ready - Inicializando DataTable');

        // Configurar fecha de ingreso por defecto a hoy
        if (document.getElementById('fecha_ingreso')) {
            document.getElementById('fecha_ingreso').valueAsDate = new Date();
        }

        console.log('Inicializando DataTable...');
        console.log('URL DataTable:', "{{ route('reparaciones.data') }}");

        var oTable = $('#reparaciones_table').DataTable({
            "language": {
                "decimal": "",
                "emptyTable": "No hay información",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ Entradas",
                "infoEmpty": "Mostrando 0 to 0 of 0 Entradas",
                "infoFiltered": "(Filtrado de _MAX_ total entradas)",
                "infoPostFix": "",
                "thousands": ",",
                "lengthMenu": "Mostrar _MENU_ Entradas",
                "loadingRecords": "Cargando...",
                "processing": "Procesando...",
                "search": "Buscar:",
                "zeroRecords": "Sin resultados encontrados",
                "paginate": {
                    "first": "Primero",
                    "last": "Ultimo",
                    "next": "Siguiente",
                    "previous": "Anterior"
                }
            },
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('reparaciones.data') }}",
                type: 'GET',
                data: function(d) {
                    console.log('Preparando datos para AJAX...', d);
                    d.marca = $('#marca_filter').length ? $('#marca_filter').val() : '';
                    d.modelo = $('#modelo_filter').length ? $('#modelo_filter').val() : '';
                    d.nombre = $('#nombre_filter').length ? $('#nombre_filter').val() : '';
                    d.categoria = $('#categoria_filter').length ? $('#categoria_filter').val() : '';
                    d.componente = $('#componente_filter').length ? $('#componente_filter').val() : '';
                    d.prefijo_serie = $('#prefijo_serie_filter').length ? $('#prefijo_serie_filter').val() : '';
                    d.rango_serie = $('#rango_serie_filter').length ? $('#rango_serie_filter').val() : '';
                    d.referencia = $('#referencia_filter').length ? $('#referencia_filter').val() : '';
                    d.es_reparacion = $('#es_reparacion_filter').length ? $('#es_reparacion_filter').val() : '';
                    d.tipo_componente = $('#tipo_componente_filter').length ? $('#tipo_componente_filter').val() : '';
                    return d;
                },
                error: function(xhr, error, code) {
                    console.error('Error en AJAX DataTable:', error, code, xhr);
                }
            },
            columns: [
                { data: 'id', name: 'id' },
                { data: 'marca', name: 'marca', orderable: false, searchable: false },
                { data: 'modelo', name: 'modelo', orderable: false, searchable: false },
                { data: 'nombre', name: 'nombre', orderable: false, searchable: false },
                { data: 'categoria', name: 'categoria', orderable: false, searchable: false },
                { data: 'componente', name: 'componente', orderable: false, searchable: false },
                { data: 'referencia', name: 'referencia' },
                { data: 'es_reparacion', name: 'es_reparacion', orderable: false, searchable: false },
                { data: 'tipo_componente', name: 'tipo_componente', orderable: false, searchable: false },
                { data: 'actions', name: 'actions', orderable: false, searchable: false }
            ],
            initComplete: function(settings, json) {
                console.log('DataTable inicializado correctamente', json);
            }
        });

        console.log('DataTable creado:', oTable);

        $('#search-form').on('submit', function(e) {
            oTable.draw();
            e.preventDefault();
        });

        // Formulario de edición
        $('#form_edit_reparaciones').submit(function(event) {
            var id = $("#_edit_id").val();
            var data = $("#form_edit_reparaciones").serialize();
            $.ajax({
                url: $("#form_edit_reparaciones #_url").val() + "/" + id,
                headers: { 'X-CSRF-TOKEN': $("#form_edit_reparaciones #_token").val() },
                type: 'PUT',
                cache: false,
                data: data,
                success: function(response) {
                    var json = $.parseJSON(response);
                    if (json.success) {
                        $('#EditReparacion').modal('hide');
                        $('#reparaciones_table').DataTable().ajax.reload();
                        alert('Reparación actualizada exitosamente');
                    } else {
                        alert('Error: ' + JSON.stringify(json.data));
                    }
                }
            }).fail(function(response) {
                alert('Error: No se pudo actualizar la reparación');
            });
            return false;
        });
    });

    // Función para eliminar registro
    function drop(event) {
        var ID = event.id;
        let confirmacion = confirm("¿Está seguro de eliminar? No puede reversar esta acción.");
        if (confirmacion) {
            $.ajax({
                url: $("#form_reparaciones #_url").val() + "/" + ID,
                headers: { 'X-CSRF-TOKEN': $('#_token').val() },
                type: 'DELETE',
                success: function(response) {
                    var json = $.parseJSON(response);
                    if (json.success) {
                        $('#reparaciones_table').DataTable().ajax.reload();
                        alert('Reparación eliminada exitosamente');
                    } else {
                        alert(json.data);
                    }
                }
            }).fail(function(response) {
                alert('Error: No se puede eliminar');
            });
        }
    }

    // Función para editar
    function edit(event) {
        var ID = event.id;
        $.ajax({
            url: $("#form_reparaciones #_url").val() + "/" + ID + "/edit",
            headers: { 'X-CSRF-TOKEN': $('#_token').val() },
            type: 'GET',
            success: function(response) {
                var json = $.parseJSON(response);
                if (json.success) {
                    $('#EditReparacion').modal('show');
                    var data = json.data;
                    $("#_edit_id").val(data.id);

                    // Llenar campos básicos
                    $('#edit_marca_id').val(data.marca_id);
                    $('#edit_prefijo_serie').val(data.prefijo_serie);
                    $('#edit_rango_serie').val(data.rango_serie);
                    $('#edit_categoria_id').val(data.categoria_id);
                    $('#edit_referencia').val(data.referencia);
                    $('#edit_es_reparacion').val(data.es_reparacion ? '1' : '0');
                    $('#edit_tipo_componente').val(data.tipo_componente);

                    // Cargar modelos basados en la marca
                    if (data.marca_id) {
                        $.ajax({
                            url: "{{ url('reparaciones/ajax/modelos') }}/" + data.marca_id,
                            type: 'GET',
                            success: function(response) {
                                if (response.success) {
                                    var options = '<option value="">Seleccione...</option>';
                                    $.each(response.data, function(key, value) {
                                        var selected = value.id == data.modelo_id ? 'selected' : '';
                                        options += '<option value="' + value.id + '" ' + selected + '>' + value.nombre + '</option>';
                                    });
                                    $('#edit_modelo_id').html(options);

                                    // Cargar nombres basados en el modelo
                                    if (data.modelo_id) {
                                        $.ajax({
                                            url: "{{ url('reparaciones/ajax/nombres') }}/" + data.modelo_id,
                                            type: 'GET',
                                            success: function(response) {
                                                if (response.success) {
                                                    var options = '<option value="">Seleccione...</option>';
                                                    $.each(response.data, function(key, value) {
                                                        var selected = value.id == data.nombre_modelo_id ? 'selected' : '';
                                                        options += '<option value="' + value.id + '" ' + selected + '>' + value.nombre + '</option>';
                                                    });
                                                    $('#edit_nombre_modelo_id').html(options);
                                                }
                                            }
                                        });
                                    }
                                }
                            }
                        });
                    }

                    // Cargar componentes basados en la categoría
                    if (data.categoria_id) {
                        $.ajax({
                            url: "{{ url('reparaciones/ajax/componentes') }}/" + data.categoria_id,
                            type: 'GET',
                            success: function(response) {
                                if (response.success) {
                                    var options = '<option value="">Seleccione...</option>';
                                    $.each(response.data, function(key, value) {
                                        var selected = value.id == data.componente_id ? 'selected' : '';
                                        options += '<option value="' + value.id + '" ' + selected + '>' + value.nombre + '</option>';
                                    });
                                    $('#edit_componente_id').html(options);
                                }
                            }
                        });
                    }

                    // Cargar repuestos
                    $('#edit-repuestos-container').empty();
                    editRepuestoIndex = 0;
                    if (data.repuestos && data.repuestos.length > 0) {
                        $.each(data.repuestos, function(index, repuesto) {
                            var html = '<div class="repuesto-item mb-3 p-3 border rounded" data-index="' + editRepuestoIndex + '">' +
                                '<input type="hidden" name="repuestos[' + editRepuestoIndex + '][id]" value="' + repuesto.id + '">' +
                                '<div class="form-group w-100">' +
                                '<label><strong>Referencia</strong></label>' +
                                '<input type="text" class="form-control w-100" name="repuestos[' + editRepuestoIndex + '][referencia]" value="' + (repuesto.referencia || '') + '" placeholder="Ingrese la referencia del repuesto">' +
                                '</div>' +
                                '<div class="form-group w-100">' +
                                '<label><strong>Descripción</strong></label>' +
                                '<input type="text" class="form-control w-100" name="repuestos[' + editRepuestoIndex + '][descripcion]" value="' + (repuesto.descripcion || '') + '" placeholder="Descripción del repuesto">' +
                                '</div>' +
                                '<div class="form-group w-100">' +
                                '<label><strong>Cantidad</strong></label>' +
                                '<input type="number" class="form-control w-100" name="repuestos[' + editRepuestoIndex + '][cantidad]" value="' + (repuesto.cantidad || 1) + '" placeholder="Cantidad" min="1">' +
                                '</div>' +
                                '<div class="form-group w-100">' +
                                '<label><strong>Notas</strong></label>' +
                                '<input type="text" class="form-control w-100" name="repuestos[' + editRepuestoIndex + '][notas]" value="' + (repuesto.notas || '') + '" placeholder="Notas adicionales">' +
                                '</div>' +
                                '<button type="button" class="btn btn-sm btn-danger w-100" onclick="eliminarRepuestoEdit(this)">' +
                                '<i class="simple-icon-trash"></i> Eliminar Repuesto' +
                                '</button>' +
                                '</div>';
                            $('#edit-repuestos-container').append(html);
                            editRepuestoIndex++;
                        });
                    } else {
                        // Si no hay repuestos, agregar uno por defecto
                        agregarRepuestoEdit();
                    }
                } else {
                    alert(json.data);
                }
            }
        }).fail(function(response) {
            alert('Error: Ha ocurrido un error');
        });
    }

    // Función para limpiar filtros
    function limpiarFiltros() {
        $('#marca_filter').val('');
        $('#modelo_filter').html('<option value="">Todos</option>');
        $('#nombre_filter').html('<option value="">Todos</option>');
        $('#categoria_filter').val('');
        $('#componente_filter').html('<option value="">Todos</option>');
        $('#prefijo_serie_filter').val('');
        $('#rango_serie_filter').val('');
        $('#referencia_filter').val('');
        $('#es_reparacion_filter').val('');
        $('#tipo_componente_filter').val('');
        $('#reparaciones_table').DataTable().ajax.reload();
    }

    // AJAX para selectores dinámicos de filtros
    $('#marca_filter').on('change', function() {
        var marca_id = $(this).val();
        $('#modelo_filter').html('<option value="">Cargando...</option>');
        $('#nombre_filter').html('<option value="">Todos</option>');

        if (marca_id) {
            $.ajax({
                url: "{{ url('reparaciones/ajax/modelos') }}/" + marca_id,
                type: 'GET',
                success: function(response) {
                    if (response.success) {
                        var options = '<option value="">Todos</option>';
                        $.each(response.data, function(key, value) {
                            options += '<option value="' + value.id + '">' + value.nombre + '</option>';
                        });
                        $('#modelo_filter').html(options);
                    }
                }
            });
        } else {
            $('#modelo_filter').html('<option value="">Todos</option>');
            $('#nombre_filter').html('<option value="">Todos</option>');
        }
    });

    $('#modelo_filter').on('change', function() {
        var modelo_id = $(this).val();
        $('#nombre_filter').html('<option value="">Cargando...</option>');

        if (modelo_id) {
            $.ajax({
                url: "{{ url('reparaciones/ajax/nombres') }}/" + modelo_id,
                type: 'GET',
                success: function(response) {
                    if (response.success) {
                        var options = '<option value="">Todos</option>';
                        $.each(response.data, function(key, value) {
                            options += '<option value="' + value.id + '">' + value.nombre + '</option>';
                        });
                        $('#nombre_filter').html(options);
                    }
                }
            });
        } else {
            $('#nombre_filter').html('<option value="">Todos</option>');
        }
    });

    $('#categoria_filter').on('change', function() {
        var categoria_id = $(this).val();
        $('#componente_filter').html('<option value="">Cargando...</option>');

        if (categoria_id) {
            $.ajax({
                url: "{{ url('reparaciones/ajax/componentes') }}/" + categoria_id,
                type: 'GET',
                success: function(response) {
                    if (response.success) {
                        var options = '<option value="">Todos</option>';
                        $.each(response.data, function(key, value) {
                            options += '<option value="' + value.id + '">' + value.nombre + '</option>';
                        });
                        $('#componente_filter').html(options);
                    }
                }
            });
        } else {
            $('#componente_filter').html('<option value="">Todos</option>');
        }
    });

    // AJAX para selectores dinámicos del formulario
    $('#marca_id').on('change', function() {
        var marca_id = $(this).val();
        $('#modelo_id').html('<option value="">Cargando...</option>');
        $('#nombre_modelo_id').html('<option value="">Seleccione modelo primero...</option>');

        if (marca_id) {
            $.ajax({
                url: "{{ url('reparaciones/ajax/modelos') }}/" + marca_id,
                type: 'GET',
                success: function(response) {
                    if (response.success) {
                        var options = '<option value="">Seleccione...</option>';
                        $.each(response.data, function(key, value) {
                            options += '<option value="' + value.id + '">' + value.nombre + '</option>';
                        });
                        $('#modelo_id').html(options);
                    }
                }
            });
        } else {
            $('#modelo_id').html('<option value="">Seleccione marca primero...</option>');
        }
    });

    $('#modelo_id').on('change', function() {
        var modelo_id = $(this).val();
        $('#nombre_modelo_id').html('<option value="">Cargando...</option>');

        if (modelo_id) {
            $.ajax({
                url: "{{ url('reparaciones/ajax/nombres') }}/" + modelo_id,
                type: 'GET',
                success: function(response) {
                    if (response.success) {
                        var options = '<option value="">Seleccione...</option>';
                        $.each(response.data, function(key, value) {
                            options += '<option value="' + value.id + '">' + value.nombre + '</option>';
                        });
                        $('#nombre_modelo_id').html(options);
                    }
                }
            });
        } else {
            $('#nombre_modelo_id').html('<option value="">Seleccione modelo primero...</option>');
        }
    });

    function loadComponentes(targetSelector, categoriaId, emptyText) {
        if (!categoriaId) {
            $(targetSelector).html('<option value="">' + (emptyText || 'Seleccione categoría primero...') + '</option>');
            return;
        }
        $(targetSelector).html('<option value="">Cargando...</option>');
        var url = "{{ url('reparaciones/ajax/componentes') }}/" + categoriaId;
        $.ajax({
            url: url,
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    var options = '<option value="">' + (emptyText || 'Seleccione...') + '</option>';
                    $.each(response.data, function(key, value) {
                        options += '<option value="' + value.id + '">' + value.nombre + '</option>';
                    });
                    $(targetSelector).html(options);
                }
            }
        });
    }

    $('#categoria_id').on('change', function() {
        var categoria_id = $(this).val();
        loadComponentes('#componente_id', categoria_id, 'Seleccione...');
    });

    $('#exampleModal').on('shown.bs.modal', function() {
        var categoria_id = $('#categoria_id').val();
        loadComponentes('#componente_id', categoria_id, 'Seleccione categoría primero...');
    });

    // Eventos para el formulario de edición
    $('#edit_marca_id').on('change', function() {
        var marca_id = $(this).val();
        $('#edit_modelo_id').html('<option value="">Cargando...</option>');
        $('#edit_nombre_modelo_id').html('<option value="">Seleccione modelo primero...</option>');

        if (marca_id) {
            $.ajax({
                url: "{{ url('reparaciones/ajax/modelos') }}/" + marca_id,
                type: 'GET',
                success: function(response) {
                    if (response.success) {
                        var options = '<option value="">Seleccione...</option>';
                        $.each(response.data, function(key, value) {
                            options += '<option value="' + value.id + '">' + value.nombre + '</option>';
                        });
                        $('#edit_modelo_id').html(options);
                    }
                }
            });
        } else {
            $('#edit_modelo_id').html('<option value="">Seleccione marca primero...</option>');
        }
    });

    $('#edit_modelo_id').on('change', function() {
        var modelo_id = $(this).val();
        $('#edit_nombre_modelo_id').html('<option value="">Cargando...</option>');

        if (modelo_id) {
            $.ajax({
                url: "{{ url('reparaciones/ajax/nombres') }}/" + modelo_id,
                type: 'GET',
                success: function(response) {
                    if (response.success) {
                        var options = '<option value="">Seleccione...</option>';
                        $.each(response.data, function(key, value) {
                            options += '<option value="' + value.id + '">' + value.nombre + '</option>';
                        });
                        $('#edit_nombre_modelo_id').html(options);
                    }
                }
            });
        } else {
            $('#edit_nombre_modelo_id').html('<option value="">Seleccione modelo primero...</option>');
        }
    });

    $('#edit_categoria_id').on('change', function() {
        var categoria_id = $(this).val();
        $('#edit_componente_id').html('<option value="">Cargando...</option>');

        if (categoria_id) {
            $.ajax({
                url: "{{ url('reparaciones/ajax/componentes') }}/" + categoria_id,
                type: 'GET',
                success: function(response) {
                    if (response.success) {
                        var options = '<option value="">Seleccione...</option>';
                        $.each(response.data, function(key, value) {
                            options += '<option value="' + value.id + '">' + value.nombre + '</option>';
                        });
                        $('#edit_componente_id').html(options);
                    }
                }
            });
        } else {
            $('#edit_componente_id').html('<option value="">Seleccione categoría primero...</option>');
        }
    });

    // Función para agregar más repuestos
    var repuestoIndex = 1;
    function agregarRepuesto() {
        var html = '<div class="repuesto-item mb-3 p-3 border rounded" data-index="' + repuestoIndex + '">' +
            '<div class="form-group w-100">' +
            '<label><strong>Referencia</strong></label>' +
            '<input type="text" class="form-control w-100" name="repuestos[' + repuestoIndex + '][referencia]" placeholder="Ingrese la referencia del repuesto">' +
            '</div>' +
            '<div class="form-group w-100">' +
            '<label><strong>Descripción</strong></label>' +
            '<input type="text" class="form-control w-100" name="repuestos[' + repuestoIndex + '][descripcion]" placeholder="Descripción del repuesto">' +
            '</div>' +
            '<div class="form-group w-100">' +
            '<label><strong>Cantidad</strong></label>' +
            '<input type="number" class="form-control w-100" name="repuestos[' + repuestoIndex + '][cantidad]" placeholder="Cantidad" value="1" min="1">' +
            '</div>' +
            '<div class="form-group w-100">' +
            '<label><strong>Notas</strong></label>' +
            '<input type="text" class="form-control w-100" name="repuestos[' + repuestoIndex + '][notas]" placeholder="Notas adicionales">' +
            '</div>' +
            '<button type="button" class="btn btn-sm btn-danger w-100" onclick="eliminarRepuesto(this)">' +
            '<i class="simple-icon-trash"></i> Eliminar Repuesto' +
            '</button>' +
            '</div>';
        $('#repuestos-container').append(html);
        repuestoIndex++;
    }

    // Función para eliminar un repuesto
    function eliminarRepuesto(btn) {
        var repuestoItem = $(btn).closest('.repuesto-item');
        var totalRepuestos = $('.repuesto-item').length;

        // No permitir eliminar si solo hay un repuesto
        if (totalRepuestos > 1) {
            repuestoItem.remove();
        } else {
            alert('Debe mantener al menos un repuesto en el formulario.');
        }
    }

    // Función para guardar reparación (fuera del document.ready para que sea accesible globalmente)
    function guardarReparacion() {
        console.log('Guardando reparación...');

        var data = $("#form_reparaciones").serialize();
        console.log('Datos serializados:', data);

        $.ajax({
            url: $("#form_reparaciones #_url").val(),
            headers: { 'X-CSRF-TOKEN': $("#form_reparaciones #_token").val() },
            type: 'POST',
            cache: false,
            dataType: 'json',
            data: data,
            success: function(response) {
                console.log('Respuesta recibida:', response);
                if (response.success) {
                    $('#exampleModal').modal('hide');
                    $('#reparaciones_table').DataTable().ajax.reload();
                    alert('Reparación creada exitosamente');
                    $('#form_reparaciones')[0].reset();
                } else {
                    console.error('Error de validación:', response.data);
                    alert('Error: ' + JSON.stringify(response.data));
                }
            },
            error: function(xhr, status, error) {
                console.error('Error en AJAX:', xhr.responseText);
                alert('Error al guardar: ' + error);
            }
        });
    }

    // Funciones para el formulario de edición
    var editRepuestoIndex = 1;

    function agregarRepuestoEdit() {
        var html = '<div class="repuesto-item mb-3 p-3 border rounded" data-index="' + editRepuestoIndex + '">' +
            '<div class="form-group w-100">' +
            '<label><strong>Referencia</strong></label>' +
            '<input type="text" class="form-control w-100" name="repuestos[' + editRepuestoIndex + '][referencia]" placeholder="Ingrese la referencia del repuesto">' +
            '</div>' +
            '<div class="form-group w-100">' +
            '<label><strong>Descripción</strong></label>' +
            '<input type="text" class="form-control w-100" name="repuestos[' + editRepuestoIndex + '][descripcion]" placeholder="Descripción del repuesto">' +
            '</div>' +
            '<div class="form-group w-100">' +
            '<label><strong>Cantidad</strong></label>' +
            '<input type="number" class="form-control w-100" name="repuestos[' + editRepuestoIndex + '][cantidad]" placeholder="Cantidad" value="1" min="1">' +
            '</div>' +
            '<div class="form-group w-100">' +
            '<label><strong>Notas</strong></label>' +
            '<input type="text" class="form-control w-100" name="repuestos[' + editRepuestoIndex + '][notas]" placeholder="Notas adicionales">' +
            '</div>' +
            '<button type="button" class="btn btn-sm btn-danger w-100" onclick="eliminarRepuestoEdit(this)">' +
            '<i class="simple-icon-trash"></i> Eliminar Repuesto' +
            '</button>' +
            '</div>';
        $('#edit-repuestos-container').append(html);
        editRepuestoIndex++;
    }

    function eliminarRepuestoEdit(btn) {
        var repuestoItem = $(btn).closest('.repuesto-item');
        var totalRepuestos = $('#edit-repuestos-container .repuesto-item').length;

        if (totalRepuestos > 1) {
            repuestoItem.remove();
        } else {
            alert('Debe mantener al menos un repuesto en el formulario.');
        }
    }

    function actualizarReparacion() {
        console.log('Actualizando reparación...');

        var id = $("#_edit_id").val();
        var data = $("#form_edit_reparaciones").serialize();
        console.log('Datos serializados:', data);

        $.ajax({
            url: $("#form_edit_reparaciones #_url").val() + "/" + id,
            headers: { 'X-CSRF-TOKEN': $("#form_edit_reparaciones #_token").val() },
            type: 'PUT',
            cache: false,
            dataType: 'json',
            data: data,
            success: function(response) {
                console.log('Respuesta recibida:', response);
                if (response.success) {
                    $('#EditReparacion').modal('hide');
                    $('#reparaciones_table').DataTable().ajax.reload();
                    alert('Reparación actualizada exitosamente');
                } else {
                    console.error('Error de validación:', response.data);
                    alert('Error: ' + JSON.stringify(response.data));
                }
            },
            error: function(xhr, status, error) {
                console.error('Error en AJAX:', xhr.responseText);
                alert('Error al actualizar: ' + error);
            }
        });
    }
</script>
@endpush
