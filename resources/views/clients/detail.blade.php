@extends('layouts.app_page')
@section('livewire', true)
@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="mb-2">
                <h1>Detalle de {{$client->name}}</h1>
                <nav class="breadcrumb-container d-none d-sm-block d-lg-inline-block" aria-label="breadcrumb">
                        <ol class="breadcrumb pt-0">
                            <li class="breadcrumb-item">
                                {{$client->typeID}}: {{$client->numID}}
                            </li>
                            <li class="breadcrumb-item">
                            Telefono: {{$client->telefono}}
                            </li>
                        </ol>
                    </nav>
            </div>
            <ul class="nav nav-tabs separator-tabs ml-0 mb-5" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="equipments-tab" data-toggle="tab" href="#equipment" role="tab" aria-controls="equipment" aria-selected="true">EQUIPOS</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" id="contacts-tab" data-toggle="tab" href="#contacts" role="tab" aria-controls="contacts" aria-selected="false">CONTACTOS</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" id="categorias-tab" data-toggle="tab" href="#categorias" role="tab" aria-controls="categorias" aria-selected="false">CATEGORÍAS</a>
                </li>
            </ul>
            <div class="tab-content mb-4">
                <div class="tab-pane show active" id="equipment" role="tabpanel" aria-labelledby="equipments-tab">
                    <livewire:clients.equipments :idCliente="$id"/>
                </div>

                <div class="tab-pane fade" id="contacts" role="tabpanel" aria-labelledby="contacts-tab">
                    <livewire:clients.contacts :idCliente="$id"/>
                </div>

                <div class="tab-pane fade" id="categorias" role="tabpanel" aria-labelledby="categorias-tab">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">Categorías del Cliente</h5>
                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#categoriasModal">
                                    <i class="simple-icon-plus"></i> Gestionar Categorías
                                </button>
                            </div>
                            <div id="categoriasClienteList">
                                <!-- Lista de categorías del cliente -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Incluir el modal de gestión de categorías -->
@include('clients.categorias_modal')

@endsection

@push('scripts')
<script>
    // Cargar y mostrar las categorías del cliente al cargar la página
    function cargarCategoriasCliente() {
        $.ajax({
            url: `/clients/{{ $id }}/categorias`,
            method: 'GET',
            success: function(response) {
                let data = JSON.parse(response);
                if (data.success && data.data.length > 0) {
                    let html = '<div class="row">';
                    data.data.forEach(categoria => {
                        html += `
                            <div class="col-md-4 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="card-title">${categoria.nombre}</h6>
                                        <p class="card-text text-muted small">${categoria.descripcion || 'Sin descripción'}</p>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                    html += '</div>';
                    $('#categoriasClienteList').html(html);
                } else {
                    $('#categoriasClienteList').html('<p class="text-center text-muted">Este cliente no tiene categorías asignadas.</p>');
                }
            },
            error: function(xhr) {
                $('#categoriasClienteList').html('<p class="text-center text-danger">Error al cargar las categorías.</p>');
            }
        });
    }

    // Cargar categorías cuando se hace clic en la pestaña
    $('#categorias-tab').on('shown.bs.tab', function (e) {
        cargarCategoriasCliente();
    });

    // Recargar categorías cuando se cierra el modal
    $('#categoriasModal').on('hidden.bs.modal', function (e) {
        cargarCategoriasCliente();
    });
</script>
@endpush