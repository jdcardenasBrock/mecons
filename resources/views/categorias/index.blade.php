@extends('layouts.app_dash')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Categorías</h5>
                        <button class="btn btn-primary" id="btnNuevaCategoria">Nueva categoría</button>
                    </div>
                    <table id="tabla_categorias" class="table table-bordered w-100">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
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

<!-- Modal Categoria -->
<div class="modal fade" id="modalCategoria" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tituloModalCategoria">Nueva categoría</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="formCategoria">
            <input type="hidden" id="categoria_id">
            <div class="form-group">
                <label>Nombre</label>
                <input type="text" class="form-control" id="nombre" name="nombre" required>
            </div>
            <div class="form-group">
                <label>Descripción</label>
                <textarea class="form-control" id="descripcion" name="descripcion" rows="3"></textarea>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-primary" id="btnGuardarCategoria">Guardar</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
$(function(){
    const tabla = $('#tabla_categorias').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: `{{ route('categorias.data') }}`,
            type: 'GET'
        },
        columns: [
            {data: 'id', name: 'id'},
            {data: 'nombre', name: 'nombre'},
            {data: 'descripcion', name: 'descripcion'},
            {data: 'actions', name: 'actions', orderable: false, searchable: false}
        ]
    });

    $('#btnNuevaCategoria').on('click', function(){
        $('#categoria_id').val('');
        $('#tituloModalCategoria').text('Nueva categoría');
        $('#formCategoria')[0].reset();
        $('#modalCategoria').modal('show');
    });

    $('#btnGuardarCategoria').on('click', function(){
    const id = $('#categoria_id').val();
    const url = id ? (`{{ url('categorias') }}/${id}`) : `{{ route('categorias.store') }}`;
        const method = id ? 'PUT' : 'POST';
        $.ajax({
            url, method,
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                nombre: $('#nombre').val(),
                descripcion: $('#descripcion').val()
            },
            success: function(res){
                if(res.success){
                    $('#modalCategoria').modal('hide');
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

    // Delegación para editar/eliminar
    $('#tabla_categorias').on('click', '.btn-edit', function(){
        const id = $(this).data('id');
    $.get(`{{ url('categorias') }}/${id}/edit`, function(res){
            if(res.success){
                $('#categoria_id').val(res.data.id);
                $('#nombre').val(res.data.nombre);
                $('#descripcion').val(res.data.descripcion || '');
                $('#tituloModalCategoria').text('Editar categoría');
                $('#modalCategoria').modal('show');
            }
        });
    });

    $('#tabla_categorias').on('click', '.btn-delete', function(){
        if(!confirm('¿Eliminar esta categoría?')) return;
        const id = $(this).data('id');
        $.ajax({
            url: `{{ url('categorias') }}/${id}`,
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
