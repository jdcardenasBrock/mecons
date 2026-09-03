@extends('layouts.app_dash')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="mb-2">
                <h1>Maestro de Clientes</h1>

                <div class="top-right-button-container">
                    @can('crear_cliente')
                    <button type="button" class="btn btn-outline-primary btn-lg top-right-button mr-1" data-toggle="modal" data-backdrop="static" data-target="#addClientsModal">Agregar Nuevo Registro</button>
                    @endcan
                    <button type="button" class="btn btn-outline-secondary btn-lg top-right-button mr-1" data-toggle="modal" data-backdrop="static" data-target="#categoriasModal">Agregar Categoría</button>
                    <div class="modal fade modal-right" id="addClientsModal" tabindex="-1" role="dialog" aria-labelledby="addClientsModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addClientsModalLabel">Formulario Nuevo Cliente</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">×</span>
                                    </button>
                                </div>
                                <div class="modal-body">

                                    <form id="form_clients" name="form_clients"  accept-charset="UTF-8" >
                                        <input type="hidden" id="_url"  name="_url" value="{{url('clients')}}">
                                        <input type="hidden" id="_token" value="{{ csrf_token() }}">
                                        <input type="hidden" id="id_user_create" name="id_user_create" value="{{ Auth::user()->id }}" >
                                        @csrf
                                        <div class="form-group">
                                            <label>Nombre completo del cliente</label>
                                            <input type="text" class="form-control"  id="fullnameClient" name="fullnameClient" placeholder="">
                                        </div>
                                        <div class="form-group">
                                            <label>Tipo de Identificación</label>
                                            <select id="typeId" name="typeId" class="form-control">
                                                <option selected="">Seleccionar...</option>
                                                <option value="CC">CC</option>
                                                <option value="NIT">NIT</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Numero de Identificación</label>
                                            <input type="text" class="form-control"  id="identificationClient" name="identificationClient" placeholder="">
                                        </div>
                                        <div class="form-group">
                                            <label>Dirección</label>
                                            <input type="text" class="form-control" placeholder="" id="directionClient" name="directionClient">
                                        </div>
                                        <div class="form-group">
                                            <label>Telefono</label>
                                            <input type="text" class="form-control" placeholder="" id="phoneClient" name="phoneClient">
                                        </div>
                                        <!-- <div class="form-group">
                                            <label>Margen Sugerido</label>
                                            <input type="number" class="form-control" placeholder="" id="marginClient" name="marginClient">
                                        </div> -->
                                        <div class="form-group">
                                            <label>Pagina Web</label>
                                            <input type="text" class="form-control" placeholder="" id="webClient" name="webClient">
                                        </div>
                                        <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Cancelar</button>
                                        <button type="submit"  class="btn btn-primary">Guardar</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Modal para edicion --}}
                    <div class="modal fade modal-right" id="EditClients" tabindex="-1" role="dialog" aria-labelledby="EditClientsLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="EditClientsLabel">Formulario Edición de Registro</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">×</span>
                                    </button>
                                </div>
                                <div class="modal-body">

                                    <form id="form_edit_clients" name="form_edit_clients"  accept-charset="UTF-8" >
                                        <input type="hidden" id="_url"  name="_url" value="{{url('clients')}}">
                                        <input type="hidden" id="_edit_id"  name="_edit_id" value="{{url('clients')}}">
                                        <input type="hidden" id="id_user_edit" name="id_user_edit" value="{{ Auth::user()->id }}" >
                                        <input type="hidden" id="_token" value="{{ csrf_token() }}">
                                        @csrf
                                        <div class="form-group">
                                            <label>Nombre completo del cliente</label>
                                            <input type="text" class="form-control"  id="edit_fullnameClient" name="edit_fullnameClient" placeholder="">
                                        </div>
                                        <div class="form-group">
                                            <label>Tipo de Identificación</label>
                                            <select id="edit_typeId" name="edit_typeId" class="form-control">
                                                <option selected="">Seleccionar...</option>
                                                <option value="CC">CC</option>
                                                <option value="NIT">NIT</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Numero de Identificación</label>
                                            <input type="text" class="form-control"  id="edit_identificationClient" name="edit_identificationClient" placeholder="">
                                        </div>
                                        <div class="form-group">
                                            <label>Dirección</label>
                                            <input type="text" class="form-control" placeholder="" id="edit_directionClient" name="edit_directionClient">
                                        </div>
                                        <div class="form-group">
                                            <label>Telefono</label>
                                            <input type="text" class="form-control" placeholder="" id="edit_phoneClient" name="edit_phoneClient">
                                        </div>
                                        <!-- <div class="form-group">
                                            <label>Margen Sugerido</label>
                                            <input type="number" class="form-control" placeholder="" id="edit_marginClient" name="edit_marginClient">
                                        </div> -->
                                        <div class="form-group">
                                            <label>Pagina Web</label>
                                            <input type="text" class="form-control" placeholder="" id="edit_webClient" name="edit_webClient">
                                        </div>
                                        <div class="form-group">
                                            <label>Categorías</label>
                                            <select class="form-control select2-multiple" id="edit_categoria_id" name="edit_categoria_id[]" multiple="multiple">
                                            </select>
                                            <small class="form-text text-muted">Puede buscar y seleccionar múltiples categorías</small>
                                        </div>
                                        <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Cancelar</button>
                                        <button type="submit"  class="btn btn-primary">Editar</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="separator mb-5"></div>


        @can('visualizar_cliente')
            <table class="table table-bordered" id="clients_table">
                <thead>
                    <tr>

                        <th>Nombre del Cliente</th>
                        <th>Numero de Identificación</th>
                        <th>Página Web</th>
                        <th>Categoría</th>
                        <th>Descripción</th>
                        <th>Fecha de Creación</th>
                        <th></th>
                    </tr>
                </thead>
            </table>
            @endcan

            {{-- Modal para CRUD de categorías --}}
            <div class="modal fade" id="categoriasModal" tabindex="-1" role="dialog" aria-labelledby="categoriasModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="categoriasModalLabel">Gestión de Categorías</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <button type="button" class="btn btn-primary mb-3" onclick="showAddCategoriaForm()">
                                <i class="simple-icon-plus"></i> Nueva Categoría
                            </button>

                            <div id="addCategoriaForm" style="display:none;" class="mb-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h6>Agregar Nueva Categoría</h6>
                                        <form id="form_new_categoria">
                                            <input type="hidden" id="_token_cat" value="{{ csrf_token() }}">
                                            <div class="form-group">
                                                <label>Nombre</label>
                                                <input type="text" class="form-control" id="new_cat_nombre" name="nombre" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Descripción</label>
                                                <textarea class="form-control" id="new_cat_descripcion" name="descripcion" rows="2"></textarea>
                                            </div>
                                            <button type="submit" class="btn btn-success">Guardar</button>
                                            <button type="button" class="btn btn-secondary" onclick="hideAddCategoriaForm()">Cancelar</button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <table class="table table-sm" id="categorias_table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Descripción</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="categorias_tbody">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Modal para editar categoría --}}
            <div class="modal fade" id="editCategoriaModal" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Editar Categoría</h5>
                            <button type="button" class="close" data-dismiss="modal">
                                <span>×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="form_edit_categoria">
                                <input type="hidden" id="edit_cat_id">
                                <div class="form-group">
                                    <label>Nombre</label>
                                    <input type="text" class="form-control" id="edit_cat_nombre" required>
                                </div>
                                <div class="form-group">
                                    <label>Descripción</label>
                                    <textarea class="form-control" id="edit_cat_descripcion" rows="2"></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Actualizar</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection

@push('styles')
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    
    <style>
        /* Contenedor principal */
        .select2-container {
            width: 100% !important;
        }
        
        /* Campo de selección múltiple */
        .select2-container--default .select2-selection--multiple {
            border: 1px solid #ced4da !important;
            border-radius: 0.25rem !important;
            min-height: 38px !important;
            padding: 2px 5px !important;
        }
        
        .select2-container--default.select2-container--focus .select2-selection--multiple {
            border-color: #80bdff !important;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25) !important;
        }
        
        /* Ocultar TODOS los elementos tipo checkbox, input, label dentro de los chips */
        .select2-selection__choice input,
        .select2-selection__choice input[type="checkbox"],
        .select2-selection__choice label,
        .select2-selection__choice .custom-control,
        .select2-selection__choice > *:first-child:not(.select2-selection__choice__remove) {
            display: none !important;
        }
        
        /* Chips/Tags de categorías seleccionadas */
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #5d9cec !important;
            border: 1px solid #4a8ce0 !important;
            color: white !important;
            padding: 2px 8px !important;
            padding-left: 25px !important;
            margin: 3px 3px 0 0 !important;
            border-radius: 3px !important;
            font-size: 14px !important;
            line-height: 1.5 !important;
            display: inline-flex !important;
            align-items: center !important;
        }
        
        /* Botón X para remover (aparece al inicio) */
        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            color: white !important;
            font-weight: bold !important;
            font-size: 18px !important;
            margin-right: 5px !important;
            margin-left: -20px !important;
            float: none !important;
            position: relative !important;
            border: none !important;
            background: transparent !important;
            cursor: pointer !important;
        }
        
        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
            color: #ff6b6b !important;
            background: transparent !important;
        }
        
        /* Campo de búsqueda dentro del select */
        .select2-search--inline .select2-search__field {
            margin-top: 5px !important;
            padding: 0 !important;
        }
        
        /* Dropdown */
        .select2-container--default .select2-dropdown {
            border: 1px solid #ced4da !important;
            border-radius: 0.25rem !important;
        }
        
        /* Opciones en el dropdown */
        .select2-container--default .select2-results__option {
            padding: 6px 12px !important;
        }
        
        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: #5d9cec !important;
            color: white !important;
        }
        
        .select2-container--default .select2-results__option[aria-selected=true] {
            background-color: #e9ecef !important;
            color: #495057 !important;
        }
    </style>
@endpush

@push('scripts')
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <script src="{{asset('js/clients.js')}}"></script>
   <script>




    var ClientsTable= $('#clients_table').DataTable({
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
                Search:true,
                ajax: {
                    url: '{!! route('Clients.data') !!}',
                },

                columns: [
                    { data: 'name', name: 'name' },
                    { data: 'typeNumID', name: 'numID'},
                    { data: 'web', name: 'web'},
                    { data: 'categoria', name: 'categoria' , orderable:false, searchable:false},
                    { data: 'direccion', name: 'direccion' , orderable:false, searchable:false},
                    { data: 'date_created', name: 'date_created', orderable:false, searchable:false },
                    { data: 'actions', name: 'actions', orderable:false, searchable:false },
                ]
        });
    $('#search-form').on('submit', function(e) {
        ClientsTable.draw();
        e.preventDefault();
    });
    //metodo para eliminar registro
    function drop(event){
        var ID =event.id;
        let confirmacion=confirm("¿Esta seguro de eliminar? No puede reversar esta accion.");
        if(confirmacion){
            $.ajax({
                url: $("#form_clients #_url").val() +"/"+ ID,
                headers: {'X-CSRF-TOKEN': $('#_token').val()},
                type: 'DELETE',
                success: function (response) {
                  var json = $.parseJSON(response);
                  if(json.success){
                    $('#clients_table').DataTable().ajax.reload();
                    alert('Cliente eliminado exitosamente');
                    location.href=$("#_url").val();
                    }else{
                    alert(json.data);
                    }
                }
              }).fail( function( response ) {
                alert( 'Error 101-1 : No se puede Eliminar - Este registro hace parte de otro modulo!' );
            });
            return false;

        }
    }
    function vaciarEditInputs(){
            $("#_edit_id").val("");
            $('#edit_name_reference').val("");
            $('#edit_weights_pounds').val("");
            $('#edit_description').val("");
            $('#edit_brand').val("");
            $('#edit_notes').val("");
            $('#edit_webClient').val("");
        }

    function edit(event){
        vaciarEditInputs();
        var ID =event.id;
            $.ajax({
                url: $("#form_clients #_url").val() +"/"+ID+"/edit" ,
                headers: {'X-CSRF-TOKEN': $('#_token').val()},
                type: 'GET',
                success: function (response) {
                  var json = $.parseJSON(response);
                  if(json.success){
                    // Cargar categorías primero
                    loadCategoriasForEdit();

                    $('#EditClients').modal('show');
                    $("#_edit_id").val(json.data.id);
                    $('#edit_fullnameClient').val(json.data.name);
                    $('#edit_typeId').val(json.data.typeID);
                    $('#edit_identificationClient').val(json.data.numID);
                    $('#edit_directionClient').val(json.data.direccion);
                    $('#edit_phoneClient').val(json.data.telefono);
                    $('#edit_webClient').val(json.data.web);

                    // Establecer las categorías si existen
                    if(json.categorias && json.categorias.length > 0) {
                        setTimeout(function() {
                            $('#edit_categoria_id').val(json.categorias).trigger('change');
                        }, 400);
                    } else {
                        setTimeout(function() {
                            $('#edit_categoria_id').val(null).trigger('change');
                        }, 400);
                    }
                    }else{
                    alert(json.data);
                    }
                }
              }).fail( function( response ) {
                alert( 'Error 101-1 : Ha ocurrido un error!' );
            });
            return false;
    }

    // ============ FUNCIONES PARA CATEGORÍAS ============
    function loadCategorias() {
        $.ajax({
            url: "{{ route('categorias-clientes.list') }}",
            type: 'GET',
            success: function(response) {
                if(response.success) {
                    let tbody = $('#categorias_tbody');
                    tbody.empty();
                    response.data.forEach(function(cat) {
                        tbody.append(`
                            <tr>
                                <td>${cat.id}</td>
                                <td>${cat.nombre}</td>
                                <td>${cat.descripcion || ''}</td>
                                <td>
                                    <button class="btn btn-sm btn-warning" onclick="editCategoria(${cat.id})">Editar</button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteCategoria(${cat.id})">Eliminar</button>
                                </td>
                            </tr>
                        `);
                    });

                    // Actualizar el select del modal de editar cliente
                    let select = $('#edit_categoria_id');
                    select.empty().append('<option value="">Seleccionar...</option>');
                    response.data.forEach(function(cat) {
                        select.append(`<option value="${cat.id}">${cat.nombre}</option>`);
                    });
                }
            }
        });
    }

    function showAddCategoriaForm() {
        $('#addCategoriaForm').slideDown();
    }

    function hideAddCategoriaForm() {
        $('#addCategoriaForm').slideUp();
        $('#form_new_categoria')[0].reset();
    }

    $('#form_new_categoria').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: "{{ route('categorias-clientes.store') }}",
            type: 'POST',
            data: {
                _token: $('#_token_cat').val(),
                nombre: $('#new_cat_nombre').val(),
                descripcion: $('#new_cat_descripcion').val()
            },
            success: function(response) {
                if(response.success) {
                    alert('Categoría creada exitosamente');
                    hideAddCategoriaForm();
                    loadCategorias();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function() {
                alert('Error al crear la categoría');
            }
        });
    });

    function editCategoria(id) {
        $.ajax({
            url: "{{ url('categorias-clientes') }}/" + id,
            type: 'GET',
            success: function(response) {
                if(response.success) {
                    $('#edit_cat_id').val(response.data.id);
                    $('#edit_cat_nombre').val(response.data.nombre);
                    $('#edit_cat_descripcion').val(response.data.descripcion);
                    $('#editCategoriaModal').modal('show');
                }
            }
        });
    }

    $('#form_edit_categoria').on('submit', function(e) {
        e.preventDefault();
        let id = $('#edit_cat_id').val();
        $.ajax({
            url: "{{ url('categorias-clientes') }}/" + id,
            type: 'PUT',
            data: {
                _token: "{{ csrf_token() }}",
                nombre: $('#edit_cat_nombre').val(),
                descripcion: $('#edit_cat_descripcion').val()
            },
            success: function(response) {
                if(response.success) {
                    alert('Categoría actualizada exitosamente');
                    $('#editCategoriaModal').modal('hide');
                    loadCategorias();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function() {
                alert('Error al actualizar la categoría');
            }
        });
    });

    function deleteCategoria(id) {
        if(confirm('¿Está seguro de eliminar esta categoría?')) {
            $.ajax({
                url: "{{ url('categorias-clientes') }}/" + id,
                type: 'DELETE',
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if(response.success) {
                        alert('Categoría eliminada exitosamente');
                        loadCategorias();
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function() {
                    alert('Error al eliminar la categoría');
                }
            });
        }
    }

    // Cargar categorías cuando se abre el modal
    $('#categoriasModal').on('show.bs.modal', function() {
        loadCategorias();
    });

    // Limpiar Select2 cuando se cierra el modal de edición
    $('#EditClients').on('hidden.bs.modal', function() {
        if ($('#edit_categoria_id').hasClass("select2-hidden-accessible")) {
            $('#edit_categoria_id').val(null).trigger('change');
        }
    });

    // Cargar categorías cuando se edita un cliente
    function loadCategoriasForEdit() {
        $.ajax({
            url: "{{ route('categorias-clientes.list') }}",
            type: 'GET',
            success: function(response) {
                if(response.success) {
                    let select = $('#edit_categoria_id');
                    
                    // Destruir Select2 si ya existe
                    if (select.hasClass("select2-hidden-accessible")) {
                        select.select2('destroy');
                    }
                    
                    // Limpiar y llenar opciones
                    select.empty();
                    response.data.forEach(function(cat) {
                        select.append(`<option value="${cat.id}">${cat.nombre}</option>`);
                    });
                    
                    // Inicializar Select2 con configuración personalizada
                    select.select2({
                        placeholder: 'Seleccionar categorías...',
                        allowClear: true,
                        closeOnSelect: false,
                        width: '100%',
                        language: {
                            noResults: function() {
                                return "No se encontraron resultados";
                            },
                            searching: function() {
                                return "Buscando...";
                            },
                            removeAllItems: function() {
                                return "Quitar todos los elementos";
                            }
                        }
                    });
                }
            }
        });
    }

    </script>
@endpush
