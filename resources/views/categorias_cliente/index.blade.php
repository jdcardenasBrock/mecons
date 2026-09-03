@extends('layouts.app_dash')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="mb-2">
                <h1>Categorías de Clientes</h1>
                <nav class="breadcrumb-container d-none d-sm-block d-lg-inline-block" aria-label="breadcrumb">
                    <ol class="breadcrumb pt-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('clients.index') }}">Clientes</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Categorías</li>
                    </ol>
                </nav>

                <div class="top-right-button-container">
                    <button type="button" class="btn btn-outline-primary btn-lg top-right-button mr-1" data-toggle="modal" data-backdrop="static" data-target="#addCategoriaModal">
                        <i class="simple-icon-plus"></i> Agregar Nueva Categoría
                    </button>

                    <!-- Modal para Agregar Categoría -->
                    <div class="modal fade modal-right" id="addCategoriaModal" tabindex="-1" role="dialog" aria-labelledby="addCategoriaModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addCategoriaModalLabel">Nueva Categoría de Cliente</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">×</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form id="form_categoria" name="form_categoria" accept-charset="UTF-8">
                                        <input type="hidden" id="_url" name="_url" value="{{ url('categorias-cliente') }}">
                                        <input type="hidden" id="_token" value="{{ csrf_token() }}">
                                        @csrf

                                        <div class="form-group">
                                            <label for="nombre">Nombre de la Categoría <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Ej: Cliente VIP, Cliente Corporativo, etc." required>
                                        </div>

                                        <div class="form-group">
                                            <label for="descripcion">Descripción</label>
                                            <textarea class="form-control" id="descripcion" name="descripcion" rows="3" placeholder="Descripción opcional de la categoría"></textarea>
                                        </div>

                                        <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Cancelar</button>
                                        <button type="submit" class="btn btn-primary">Guardar</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal para Editar Categoría -->
                    <div class="modal fade modal-right" id="editCategoriaModal" tabindex="-1" role="dialog" aria-labelledby="editCategoriaModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editCategoriaModalLabel">Editar Categoría</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">×</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form id="form_edit_categoria" name="form_edit_categoria" accept-charset="UTF-8">
                                        <input type="hidden" id="edit_id" name="edit_id">
                                        <input type="hidden" id="edit_url" name="edit_url" value="{{ url('categorias-cliente') }}">
                                        <input type="hidden" id="_token" value="{{ csrf_token() }}">
                                        @csrf
                                        @method('PUT')

                                        <div class="form-group">
                                            <label for="edit_nombre">Nombre de la Categoría <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="edit_nombre" name="nombre" placeholder="Ej: Cliente VIP, Cliente Corporativo, etc." required>
                                        </div>

                                        <div class="form-group">
                                            <label for="edit_descripcion">Descripción</label>
                                            <textarea class="form-control" id="edit_descripcion" name="descripcion" rows="3" placeholder="Descripción opcional de la categoría"></textarea>
                                        </div>

                                        <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Cancelar</button>
                                        <button type="submit" class="btn btn-primary">Actualizar</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="separator mb-5"></div>
            </div>

            <!-- Tabla de Categorías -->
            <div class="row">
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-body">
                            <table class="table table-bordered table-hover" id="categorias_table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Descripción</th>
                                        <th>Clientes Asignados</th>
                                        <th>Fecha Creación</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        console.log('Script cargado correctamente');

        // Verificar si la tabla ya está inicializada y destruirla si es necesario
        if ($.fn.DataTable.isDataTable('#categorias_table')) {
            $('#categorias_table').DataTable().destroy();
        }

        // DataTable
        var table = $('#categorias_table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('CategoriasCliente.data') }}",
            columns: [
                { data: 'id', name: 'id' },
                { data: 'nombre', name: 'nombre' },
                { data: 'descripcion', name: 'descripcion' },
                { data: 'clientes_count', name: 'clientes_count', orderable: false, searchable: false },
                { data: 'date_created', name: 'created_at' },
                { data: 'actions', name: 'actions', orderable: false, searchable: false }
            ],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json'
            }
        });

        // Crear Categoría
        $('#form_categoria').off('submit').on('submit', function(e) {
            e.preventDefault();
            e.stopPropagation();

            console.log('Formulario enviado - preventDefault ejecutado');

            var url = $('#_url').val();
            var formData = $(this).serialize();

            console.log('URL:', url);
            console.log('FormData:', formData);

            $.ajax({
                url: url,
                method: 'POST',
                data: formData,
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    console.log('Response:', response);
                    if (response.success) {
                        alert(response.message);
                        $('#addCategoriaModal').modal('hide');
                        $('#form_categoria')[0].reset();
                        table.ajax.reload();
                    } else {
                        alert(response.message);
                    }
                },
                error: function(xhr) {
                    console.log('Error:', xhr);
                    console.log('Response Text:', xhr.responseText);
                    console.log('Status:', xhr.status);
                    alert('Error al crear la categoría: ' + (xhr.responseJSON?.message || xhr.statusText));
                }
            });

            return false;
        });

        // Editar Categoría
        window.editCategoria = function(id) {
            $.ajax({
                url: "{{ url('categorias-cliente') }}/" + id + "/edit",
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        $('#edit_id').val(response.data.id);
                        $('#edit_nombre').val(response.data.nombre);
                        $('#edit_descripcion').val(response.data.descripcion);
                        $('#editCategoriaModal').modal('show');
                    }
                },
                error: function(xhr) {
                    alert('Error al cargar la categoría');
                }
            });
        };

        // Actualizar Categoría
        $('#form_edit_categoria').on('submit', function(e) {
            e.preventDefault();
            var id = $('#edit_id').val();
            var url = $('#edit_url').val() + '/' + id;

            $.ajax({
                url: url,
                method: 'PUT',
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        $('#editCategoriaModal').modal('hide');
                        table.ajax.reload();
                    } else {
                        alert(response.message);
                    }
                },
                error: function(xhr) {
                    alert('Error al actualizar la categoría');
                }
            });
        });

        // Eliminar Categoría
        window.deleteCategoria = function(id) {
            if (confirm('¿Está seguro de eliminar esta categoría?')) {
                $.ajax({
                    url: "{{ url('categorias-cliente') }}/" + id,
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            alert(response.message);
                            table.ajax.reload();
                        } else {
                            alert(response.message);
                        }
                    },
                    error: function(xhr) {
                        alert('Error al eliminar la categoría');
                    }
                });
            }
        };
    });
</script>
@endpush
