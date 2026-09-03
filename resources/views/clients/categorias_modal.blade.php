<!-- Modal para Gestionar Categorías -->
<div class="modal fade" id="categoriasModal" tabindex="-1" role="dialog" aria-labelledby="categoriasModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="categoriasModalLabel">Gestionar Categorías del Cliente</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <!-- Categorías Disponibles -->
                    <div class="col-md-5">
                        <h6>Categorías Disponibles</h6>
                        <div class="list-group" id="categoriasDisponibles" style="max-height: 400px; overflow-y: auto;">
                            <!-- Se llenará dinámicamente -->
                        </div>
                    </div>

                    <!-- Botones de acción -->
                    <div class="col-md-2 d-flex flex-column justify-content-center align-items-center">
                        <button type="button" class="btn btn-primary mb-2" id="btnAgregarCategoria" title="Agregar categoría seleccionada">
                            <i class="simple-icon-arrow-right"></i>
                        </button>
                        <button type="button" class="btn btn-danger" id="btnRemoverCategoria" title="Remover categoría seleccionada">
                            <i class="simple-icon-arrow-left"></i>
                        </button>
                    </div>

                    <!-- Categorías Asignadas -->
                    <div class="col-md-5">
                        <h6>Categorías Asignadas</h6>
                        <div class="list-group" id="categoriasAsignadas" style="max-height: 400px; overflow-y: auto;">
                            <!-- Se llenará dinámicamente -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .list-group-item.active {
        background-color: #145388;
        border-color: #145388;
    }
    .categoria-disponible, .categoria-asignada {
        cursor: pointer;
    }
</style>
@endpush

@push('scripts')
<script>
    let clienteId = {{ $id }};
    let categoriasAsignadas = [];
    let todasLasCategorias = [];
    let categoriaDisponibleSeleccionada = null;
    let categoriaAsignadaSeleccionada = null;

    // Cargar categorías al abrir el modal
    $('#categoriasModal').on('show.bs.modal', function (e) {
        cargarCategorias();
    });

    // Cargar todas las categorías y las asignadas al cliente
    function cargarCategorias() {
        // Cargar categorías asignadas al cliente
        $.ajax({
            url: `/clients/${clienteId}/categorias`,
            method: 'GET',
            success: function(response) {
                let data = JSON.parse(response);
                if (data.success) {
                    categoriasAsignadas = data.data;
                    cargarTodasLasCategorias();
                }
            },
            error: function(xhr) {
                toastr.error('Error al cargar categorías del cliente');
            }
        });
    }

    // Cargar todas las categorías disponibles
    function cargarTodasLasCategorias() {
        $.ajax({
            url: '/categorias/all',
            method: 'GET',
            success: function(response) {
                let data = JSON.parse(response);
                if (data.success) {
                    todasLasCategorias = data.data;
                    renderizarCategorias();
                }
            },
            error: function(xhr) {
                toastr.error('Error al cargar categorías');
            }
        });
    }

    // Renderizar las listas de categorías
    function renderizarCategorias() {
        // Categorías disponibles (las que no están asignadas)
        let idsAsignados = categoriasAsignadas.map(c => c.id);
        let disponibles = todasLasCategorias.filter(c => !idsAsignados.includes(c.id));

        let htmlDisponibles = '';
        disponibles.forEach(categoria => {
            htmlDisponibles += `
                <a href="#" class="list-group-item list-group-item-action categoria-disponible" data-id="${categoria.id}">
                    <div class="d-flex w-100 justify-content-between">
                        <h6 class="mb-1">${categoria.nombre}</h6>
                    </div>
                    <small class="text-muted">${categoria.descripcion || ''}</small>
                </a>
            `;
        });
        $('#categoriasDisponibles').html(htmlDisponibles || '<p class="text-center text-muted p-3">No hay categorías disponibles</p>');

        // Categorías asignadas
        let htmlAsignadas = '';
        categoriasAsignadas.forEach(categoria => {
            htmlAsignadas += `
                <a href="#" class="list-group-item list-group-item-action list-group-item-success categoria-asignada" data-id="${categoria.id}">
                    <div class="d-flex w-100 justify-content-between">
                        <h6 class="mb-1">${categoria.nombre}</h6>
                    </div>
                    <small class="text-muted">${categoria.descripcion || ''}</small>
                </a>
            `;
        });
        $('#categoriasAsignadas').html(htmlAsignadas || '<p class="text-center text-muted p-3">No hay categorías asignadas</p>');

        // Eventos de selección
        $('.categoria-disponible').on('click', function(e) {
            e.preventDefault();
            $('.categoria-disponible').removeClass('active');
            $(this).addClass('active');
            categoriaDisponibleSeleccionada = $(this).data('id');
            categoriaAsignadaSeleccionada = null;
        });

        $('.categoria-asignada').on('click', function(e) {
            e.preventDefault();
            $('.categoria-asignada').removeClass('active');
            $(this).addClass('active');
            categoriaAsignadaSeleccionada = $(this).data('id');
            categoriaDisponibleSeleccionada = null;
        });
    }

    // Agregar categoría
    $('#btnAgregarCategoria').on('click', function() {
        if (!categoriaDisponibleSeleccionada) {
            toastr.warning('Selecciona una categoría disponible');
            return;
        }

        $.ajax({
            url: `/clients/${clienteId}/categorias/add`,
            method: 'POST',
            data: {
                categoria_id: categoriaDisponibleSeleccionada,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                let data = JSON.parse(response);
                if (data.success) {
                    toastr.success(data.message);
                    categoriaDisponibleSeleccionada = null;
                    cargarCategorias();
                } else {
                    toastr.warning(data.message);
                }
            },
            error: function(xhr) {
                toastr.error('Error al agregar categoría');
            }
        });
    });

    // Remover categoría
    $('#btnRemoverCategoria').on('click', function() {
        if (!categoriaAsignadaSeleccionada) {
            toastr.warning('Selecciona una categoría asignada');
            return;
        }

        $.ajax({
            url: `/clients/${clienteId}/categorias/remove`,
            method: 'DELETE',
            data: {
                categoria_id: categoriaAsignadaSeleccionada,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                let data = JSON.parse(response);
                if (data.success) {
                    toastr.success(data.message);
                    categoriaAsignadaSeleccionada = null;
                    cargarCategorias();
                }
            },
            error: function(xhr) {
                toastr.error('Error al remover categoría');
            }
        });
    });
</script>
@endpush
