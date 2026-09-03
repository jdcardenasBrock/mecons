@extends('layouts.app_dash')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center">
                            <h5 class="mb-0 mr-3">Componentes</h5>
                            <select id="f_categoria" class="form-control form-control-sm" style="width: 250px;">
                                <option value="">-- Todas las categorías --</option>
                                @foreach($categorias as $c)
                                    <option value="{{ $c->id }}">{{ $c->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button class="btn btn-primary" id="btnNuevoComponente">Nuevo componente</button>
                    </div>
                    <table id="tabla_componentes" class="table table-bordered w-100">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Categoría</th>
                                <th>Descripción</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Componente -->
<div class="modal fade" id="modalComponente" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tituloModalComponente">Nuevo componente</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="formComponente">
            <input type="hidden" id="componente_id">
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Nombre</label>
                    <input type="text" class="form-control" id="c_nombre" name="nombre" required>
                </div>
                <div class="form-group col-md-6">
                    <label>Categoría</label>
                    <select id="c_categoria_id" name="categoria_id" class="form-control" required>
                        <option value="">Seleccione...</option>
                        @foreach($categorias as $c)
                            <option value="{{ $c->id }}">{{ $c->nombre }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Descripción</label>
                <textarea class="form-control" id="c_descripcion" name="descripcion" rows="3"></textarea>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-primary" id="btnGuardarComponente">Guardar</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
$(function(){
    const tabla = $('#tabla_componentes').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: `{{ route('componentes.data') }}`,
            type: 'GET',
            data: function(d){
                d.categoria = $('#f_categoria').val();
            }
        },
        columns: [
            {data: 'id', name: 'id'},
            {data: 'nombre', name: 'nombre'},
            {data: 'categoria', name: 'categoria'},
            {data: 'descripcion', name: 'descripcion'},
            {data: 'actions', name: 'actions', orderable: false, searchable: false}
        ]
    });

    $('#f_categoria').change(function(){ tabla.ajax.reload(); });

    $('#btnNuevoComponente').on('click', function(){
        $('#componente_id').val('');
        $('#tituloModalComponente').text('Nuevo componente');
        $('#formComponente')[0].reset();
        $('#modalComponente').modal('show');
    });

    $('#btnGuardarComponente').on('click', function(){
        const id = $('#componente_id').val();
        const url = id ? (`{{ url('componentes') }}/${id}`) : `{{ route('componentes.store') }}`;
        const method = id ? 'PUT' : 'POST';
        $.ajax({
            url, method,
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                nombre: $('#c_nombre').val(),
                categoria_id: $('#c_categoria_id').val(),
                descripcion: $('#c_descripcion').val()
            },
            success: function(res){
                if(res.success){
                    $('#modalComponente').modal('hide');
                    tabla.ajax.reload(null, false);
                } else {
                    alert('No se pudo guardar');
                }
            },
            error: function(xhr){
                alert('Error: ' + (xhr.responseJSON?.message || 'verifique los datos'));
            }
        });
    });

    $('#tabla_componentes').on('click', '.btn-edit', function(){
        const id = $(this).data('id');
        $.get(`{{ url('componentes') }}/${id}/edit`, function(res){
            if(res.success){
                $('#componente_id').val(res.data.id);
                $('#c_nombre').val(res.data.nombre);
                $('#c_categoria_id').val(res.data.categoria_id);
                $('#c_descripcion').val(res.data.descripcion || '');
                $('#tituloModalComponente').text('Editar componente');
                $('#modalComponente').modal('show');
            }
        });
    });

    $('#tabla_componentes').on('click', '.btn-delete', function(){
        if(!confirm('¿Eliminar este componente?')) return;
        const id = $(this).data('id');
        $.ajax({
            url: `{{ url('componentes') }}/${id}`,
            method: 'DELETE',
            data: { _token: $('meta[name="csrf-token"]').attr('content') },
            success: function(res){
                if(res.success){ tabla.ajax.reload(null, false); }
                else { alert(res.message || 'No se pudo eliminar'); }
            },
            error: function(xhr){
                alert(xhr.responseJSON?.message || 'No se pudo eliminar');
            }
        });
    });
});
</script>
@endpush
