<div>
    @if($task)
    <div class="container-fluid">
        <div class="row app-row">
            <div class="col-12" data-check-all="checkAll">
                <div class="row">
                    <div class="col-lg-4 col-12 mb-4">
                        <div class="card mb-4">
                            <div class="position-absolute card-top-buttons">
                                <a href="{{ route('new_task') }}" class="btn btn-header-light icon-button">
                                    <i class="simple-icon-arrow-left"></i>
                                </a>
                            </div>
                            <div class="card-body">
                                <p class="list-item-heading mb-4">Resumen</p>
                                <p class="text-muted text-small mb-2">Información</p>
                                <p class="mb-3">
                                    <strong>Nombre:</strong> {{ $task->taskName ?? 'Sin nombre' }}
                                    <br><br>
                                    <strong>Cliente:</strong> {{ $task->empresa_name ?? 'N/A' }}<br>
                                    <strong>Contacto:</strong> {{ $task->cliente_name ?? 'N/A' }}
                                    <br><br>
                                    <strong>Notas:</strong> {{ $task->notes ?? 'Sin notas adicionales' }}
                                </p>

                                <p class="text-muted text-small mb-2">Date</p>
                                <p class="mb-3">
                                    {{ \Carbon\Carbon::parse($task->startDate)->format('d.m.Y') }} - {{ \Carbon\Carbon::parse($task->expyreDate)->format('d.m.Y') }}
                                </p>
                                <p class="text-muted text-small mb-2">Asignado a</p>
                                <div class="mb-3">
                                    <p class="mb-0">
                                        <i class="simple-icon-user"></i> {{ $task->asesor_name ?? 'No asignado' }}
                                    </p>
                                </div>
                                <p class="text-muted text-small mb-2">Etiquetas</p>
                                <div>
                                    <p class="d-sm-inline-block mb-1">
                                        <span class="badge badge-pill
                                            @if($task->current_status == 'Ganado') badge-outline-success
                                            @elseif($task->current_status == 'Perdido') badge-outline-danger
                                            @elseif($task->current_status == 'Cerrado') badge-outline-secondary
                                            @else badge-outline-theme-3
                                            @endif mb-1">
                                            {{ $task->current_status }}
                                        </span>
                                    </p>
                                    <p class="d-sm-inline-block  mb-1">
                                        <span class="badge badge-pill badge-outline-{{ $task->is_active ? 'success' : 'secondary' }} mb-1">
                                            {{ $task->is_active ? 'ACTIVA' : 'INACTIVA' }}
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-8">
                        <div class="card">
                            <div class="position-absolute card-top-buttons">
                                <button class="btn btn-header-light icon-button" wire:click="loadTaskData">
                                    <i class="simple-icon-refresh"></i>
                                </button>
                            </div>
                            <div class="card-body">
                                <p class="list-item-heading mb-4">Proceso</p>

                                @if($newnesses && count($newnesses) > 0)
                                    @foreach($newnesses as $novedad)
                                    <div class="d-flex flex-row mb-3 pb-3 border-bottom">
                                        <a href="#">
                                            <img alt="Profile Picture" src="{{ asset('img/profiles/l-1.jpg') }}" class="img-thumbnail border-0 rounded-circle list-thumbnail align-self-center xsmall">
                                        </a>
                                        <div class="pl-3">
                                            <a href="#">
                                                <p class="font-weight-medium mb-2">{{ $novedad->asesor_name ?? 'Sin asignar' }}</p>
                                                <p class="text-semi-muted mb-1">
                                                    <strong>Estado:</strong>
                                                    <span class="badge badge-pill
                                                        @if($novedad->current_status == 'Ganado') badge-success
                                                        @elseif($novedad->current_status == 'Perdido') badge-danger
                                                        @elseif($novedad->current_status == 'Cerrado') badge-secondary
                                                        @else badge-info
                                                        @endif">
                                                        {{ $novedad->current_status }}
                                                    </span>
                                                    <br>
                                                    {{ $novedad->notes ?? 'Sin notas adicionales' }}
                                                </p>
                                                <p class="text-muted mb-0 text-small">
                                                    {{ \Carbon\Carbon::parse($novedad->created_at)->format('d.m.Y - H:i') }}
                                                </p>
                                            </a>
                                        </div>
                                    </div>
                                    @endforeach
                                @else
                                    <div class="d-flex flex-row mb-3 pb-3">
                                        <div class="pl-3">
                                            <p class="text-muted mb-0">No hay novedades registradas para esta tarea.</p>
                                        </div>
                                    </div>
                                @endif

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="container-fluid">
        <div class="alert alert-warning">
            No se encontró la tarea solicitada.
        </div>
    </div>
    @endif
</div>
