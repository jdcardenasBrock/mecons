<div>
    <style>
        .card-novedad {
            border-left: solid;
            border-color: cadetblue;
            border-width: 25px;
        }

        .card-normal {
            border-left: solid;
            border-color: rgb(44, 101, 166);
            border-width: 25px;
        }
    </style>
        <div class="row">
        <div class="col-12">
            <div class="mb-2">
                <div class="top-right-button-container">
                    <div x-data="{ showModal: false }">
                        <!-- Botón para abrir el modal -->
                        <button @click="showModal = true" wire:click="openTaskModal" class="btn btn-primary btn-lg top-right-button">AGREGAR
                            NEGOCIO</button>                            <!-- Modal -->
                            <div x-show="showModal" class="fixed inset-0 flex items-center justify-center z-50"
                                style="position: fixed !important ;z-index: 60 !important;right: 40px;"
                                @keydown.escape.window="showModal = false">
                                <div class="absolute inset-0 bg-gray-900 bg-opacity-50" @click="showModal = false">
                                </div>
                                <div class="bg-white w-full max-w-lg mx-auto p-6 rounded shadow-lg relative z-10"
                                    style="padding: 23px;width: 440px!important; max-height: 85vh; overflow: hidden; display: flex; flex-direction: column;">
                                    <!-- Encabezado -->
                                    <div class="modal-header flex justify-between items-center border-b pb-2 mb-4">
                                        <button @click="showModal = false" class="close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body" style="flex: 1 1 auto; overflow-y: auto; padding-bottom: 70px;">
                                        <form wire:submit.prevent>
                                            <div class="form-group">
                                                <label for="taskName">Nombre de la tarea</label>
                                                <input type="text" class="form-control" id="taskName"
                                                    wire:model.defer="taskName">
                                                @error('taskName')
                                                    <small class="text-danger" role="alert">{{ $message }} </small>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="modalClientSelected">Seleccionar el cliente <span class="text-danger">*</span></label>
                                                <div class="input-group mb-2 mr-sm-2">
                                                    <select class="form-control" name="modalClientSelected"
                                                        id="modalClientSelected" wire:model.live="modalClientSelected">
                                                        <option value="" selected>Seleccione un cliente</option>
                                                        @foreach ($clientsData as $client)
                                                            <option value="{{ $client->id }}">{{ $client->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <small class="text-muted d-block mb-2">Primero seleccione un cliente para cargar sus contactos.</small>
                                                @error('modalClientSelected')
                                                    <small class="text-danger" role="alert">{{ $message }} </small>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="contactSelected">Seleccionar el contacto cliente</label>
                                                <div class="input-group mb-2 mr-sm-2">
                                                    <select class="form-control" name="contactSelected"
                                                        id="contactSelected" wire:model.defer="contactSelected" {{ !$modalClientSelected ? 'disabled' : '' }}>
                                                        <option value="" selected>{{ $modalClientSelected ? 'Seleccionar contacto' : 'Seleccione primero un cliente' }}</option>
                                                        @foreach ($modalInfoContacts as $contact)
                                                            <option value="{{ $contact->id }}">{{ $contact->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                @if ($modalClientSelected && $modalInfoContacts->isEmpty())
                                                    <small class="text-muted" role="alert">El cliente seleccionado no tiene contactos registrados.</small>
                                                @endif
                                                @error('contactSelected')
                                                    <small class="text-danger" role="alert">{{ $message }} </small>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="statusSell">Seleccionar el estado Inicial de venta <span
                                                        class="text-danger">*</span></label>
                                                <select class="form-control" name="statusSell" id="statusSell"
                                                    wire:model.defer="statusSell">
                                                    <option value="" selected>Seleccionar</option>
                                                    <option value="Prospecto">Prospecto</option>
                                                    <option value="Contactado">Contactado</option>
                                                    <option value="Cotizado">Cotizado</option>
                                                    <option value="Ganado">Ganado</option>
                                                    <option value="Cerrado">Cerrado</option>
                                                    <option value="Perdido">Perdido</option>
                                                </select>
                                                @error('statusSell')
                                                    <small class="text-danger" role="alert">{{ $message }} </small>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="start_date">Fecha de Inicio <span
                                                        class="text-danger">*</span></label>
                                                <input type="date" wire:model.defer="start_date"
                                                    class="form-control">
                                                @error('start_date')
                                                    <small class="text-danger" role="alert">{{ $message }} </small>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="durationDays">Dias de Proceso <span
                                                        class="text-danger">*</span></label>
                                                <input type="number" class="form-control" id="durationDays" min=0
                                                    wire:model.defer="durationDays">
                                                @error('durationDays')
                                                    <small class="text-danger" role="alert">{{ $message }} </small>
                                                @enderror
                                            </div>
                                            @if ($statusSell == 'Cotizado')
                                                <div class="form-group">
                                                    <label for="qouteSelected">Relacionar Cotización</label>
                                                    <div class="input-group mb-2 mr-sm-2">
                                                        <select class="form-control" name="qouteSelected"
                                                            id="qouteSelected" wire:model.lazy="qouteSelected">
                                                            <option value="" selected>Seleccionar</option>
                                                            @foreach ($modalInfoQoutes as $qoute)
                                                                <option value="{{ $qoute->id }}">#
                                                                    {{ $qoute->num_cotizacion }} //
                                                                    Creada en: {{ $qoute->created_at }}</option>
                                                            @endforeach
                                                        </select>
                                                        <div class="input-group-prepend">
                                                            @if ($qouteSelected)
                                                                <div class="input-group-text">
                                                                    <a href="{{ route('cotizacion.preview', ['id' => $qouteSelected]) }}"
                                                                        target="_blank">
                                                                        <button type="button" class="btn"
                                                                            style="margin: 0px !important; padding: 0px !important;">
                                                                            <div class="glyph-icon simple-icon-eye">
                                                                            </div>
                                                                        </button></a>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    @error('qouteSelected')
                                                        <small class="text-danger" role="alert">{{ $message }}
                                                        </small>
                                                    @enderror
                                                </div>
                                            @endif
                                            <div class="form-group col-md-12 p-0">
                                                <label for="notes">Notas</label>
                                                <textarea id="notes" class="form-control" wire:model.defer="notes" cols="30" rows="4"></textarea>
                                            </div>
                                            <div class="d-flex justify-content-end mt-3" style="gap: 8px; position: sticky; bottom: 0; background: #fff; padding: 12px 0 6px; border-top: 1px solid #e9ecef; z-index: 2;">
                                                <button type="button" @click="showModal = false" class="btn btn-secondary">Cerrar</button>
                                                <button type="button" wire:click.prevent='saveTaskAndClose' class="btn btn-danger">Finalizar Tarea</button>
                                                <button type="button" wire:click.prevent='saveTask' class="btn btn-primary">Guardar</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="modal-footer" style="position: sticky; bottom: 0; background: #fff; padding-top: 10px; margin-top: 10px;">
                                        <button @click="showModal = false" class="btn btn-secondary">Cerrar</button>
                                        <button wire:click.prevent='saveTaskAndClose' class="btn btn-danger">Finalizar Tarea</button>
                                        <button wire:click.prevent='saveTask' class="btn btn-primary">Guardar</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
            </div>

            <!-- Filtros de búsqueda - Siempre visibles -->
            <div class="row mb-4">
                <!-- Filtro por Cliente -->
                <div class="col-md-2 mb-2">
                    <label for="filterClientSelected">Filtrar por Cliente</label>
                    <select class="form-control" wire:model.live="filterClientSelected">
                        <option value="">Seleccionar Cliente</option>
                        @foreach ($clientsData as $client)
                            <option value="{{ $client->id }}">{{ $client->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filtro por Estado de la Venta -->
                <div class="col-md-2 mb-2">
                    <label for="filterStatus">Filtrar por Estado de la Venta</label>
                    <select class="form-control" wire:model.live="filterStatus">
                        <option value="">Seleccionar Estado</option>
                        <option value="Prospecto">Prospecto</option>
                        <option value="Contactado">Contactado</option>
                        <option value="Cotizado">Cotizado</option>
                        <option value="Ganado">Ganado</option>
                        <option value="Cerrado">Cerrado</option>
                        <option value="Perdido">Perdido</option>
                    </select>
                </div>

                <!-- Filtro por Estado de la Tarea -->
                <div class="col-md-2 mb-2">
                    <label for="filterTaskStatus">Filtrar por Estado de la Tarea</label>
                    <select class="form-control" wire:model.live="filterTaskStatus">
                        <option value="">Todos</option>
                        <option value="1">Abierta</option>
                        <option value="0">Cerrada</option>
                    </select>
                </div>

                <!-- Filtro por Fecha -->
                <div class="col-md-2 mb-2">
                    <label for="filterFechaVencimiento">Filtrar por Fecha</label>
                    <input type="date" class="form-control" wire:model.live="filterFechaVencimiento">
                </div>

                <!-- Filtro por Asesor -->
                <div class="col-md-2 mb-2">
                    <label for="filterAsesor">Filtrar por Asesor</label>
                    <select class="form-control" wire:model.live="filterAsesor">
                        <option value="">Seleccionar Asesor</option>
                        @foreach ($this->asesores as $asesor)
                            <option value="{{ $asesor->id }}">{{ $asesor->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="list">
                <div>
                    @if (session()->has('success_message'))
                        <div class="alert alert-success col-5">
                            {{ session('success_message') }}
                        </div>
                    @endif
                </div>

                @if ($dataTask)
                    @if ($dataTask->isEmpty())

                        <span colspan="9">Aun no se han asignado tareas.</span>
                    @else
                        <div x-data="{ showModalNovedad: false, selectedTaskId: null }"
                        x-init="
                        window.addEventListener('close-modal', () => {
                            showModalNovedad = false;
                        });
                     ">
                            @foreach ($dataTask as $task)
                                @php
                                    $numTaskNewness = $this->countTaskNewness($task->id);
                                    $TaskClassColorBorder = 'card-normal';
                                    if ($numTaskNewness > 0) {
                                        $TaskClassColorBorder = 'card-novedad';
                                    }
                                @endphp

                                @if ($numTaskNewness > 0)
                                    @php
                                        $lastNewness = $this->getNewnessData($task->id);
                                    @endphp
                                    <div class="card d-flex flex-row mb-3 {{ $TaskClassColorBorder }}"
                                        style="z-index: 3">
                                        <div class="d-flex flex-grow-1 min-width-zero">
                                            <div
                                                class="card-body align-self-center d-flex flex-column flex-md-row justify-content-between min-width-zero align-items-md-center">
                                                <a class="list-item-heading mb-0 truncate w-20 w-xs-100 mt-0"
                                                    href="{{ route('view_task', ['id' => $task->id]) }}">
                                                    <i class="glyph-icon simple-icon-paper-plane heading-icon"></i>
                                                    <span class="align-middle d-inline-block">Tarea Principal #
                                                        {{ $task->id }}</span>
                                                    <br>
                                                    <p class="mb-0" style="font-size: 13px; color: #666;">
                                                        <b>Cliente:</b> {{ $task->clienteName ?? 'N/A' }}
                                                    </p>
                                                    <p class="mb-0   w-40 w-xs-100"
                                                        style="font-size: 15px !important">
                                                        {{ ucfirst($lastNewness->taskName) }}</p>
                                                </a>
                                                <p class="mb-0 w-15 w-xs-100">
                                                    <b>Estado de Venta:</b><br>
                                                    <span class="badge badge-pill badge-secondary"
                                                        style="font-size: 13px">{{ $lastNewness->current_status }}</span>
                                                </p>
                                                <p class="mb-0 w-15 w-xs-100">
                                                    <b>Contacto registrado:</b><br>
                                                    {{ $lastNewness->clientName }}
                                                </p>
                                                <p class="mb-0   w-15 w-xs-100">
                                                    <b>Fecha de Inicio:</b><br>
                                                    {{ \Carbon\Carbon::parse($lastNewness->startDate)->translatedFormat('l d \d\e F \d\e Y') }}
                                                    <br><br>
                                                    @if ($lastNewness->dias_restantes > 1)
                                                        <span style="color: #eb9054; font-weight:900"> Vence en
                                                            {{ $lastNewness->dias_restantes }} días</span>
                                                    @elseif ($lastNewness->dias_restantes == 1)
                                                        <span style="color: #FF6A05; font-weight:900">Vence en
                                                            {{ $lastNewness->dias_restantes }} dia</span>
                                                    @elseif ($lastNewness->dias_restantes == 0)
                                                        <span style="color: #FF6A05; font-weight:900">Vence hoy</span>
                                                    @elseif($lastNewness->dias_restantes == -1)
                                                        <span style="color: red; font-weight:900">Vencio hace
                                                            {{ abs($lastNewness->dias_restantes) }} dia</span>
                                                    @else
                                                        <span style="color: red; font-weight:900">Vencio hace
                                                            {{ abs($lastNewness->dias_restantes) }} días</span>
                                                    @endif
                                                    <br>
                                                    <span style="color: #000000;"> <b>Dias de Plazo:</b>
                                                        {{ $lastNewness->durationDays }} Dias</span>
                                                </p>
                                                <div class="w-15 w-xs-100">
                                                    <p>
                                                        <b>Estado de la Tarea:</b><br>
                                                        @if ($lastNewness->is_active)
                                                            <span class="badge badge-pill badge-outline-success mb-1"
                                                                style="font-size: 13px">Abierta</span>
                                                        @else
                                                            <span class="badge badge-pill badge-outline-danger mb-1"
                                                                style="font-size: 13px">Cerrada</span>
                                                        @endif
                                                    </p>
                                                </div>

                                                <div class=" d-flex flex-column justify-content-between position-relative"
                                                    style="min-height: 45px;">
                                                    <!-- Botón centrado arriba -->

                                                    <div class="top-right-button-container">
                                                        <button
                                                            @click="showModalNovedad = true; selectedTaskId = {{ $task->id }}" wire:click="prepareNewnessModal({{ $task->id }})"
                                                            class="btn btn-primary">
                                                            Agregar Novedad
                                                        </button>
                                                    </div>
                                                    @if ($numTaskNewness > 0)
                                                        <span class="badge badge-pill badge-outline-info mt-3">
                                                            Novedades: {{ $numTaskNewness }}</span>
                                                    @endif


                                                    <!-- Texto alineado abajo a la derecha -->
                                                    <div class="mt-auto text-end text-muted text-small font-weight-light"
                                                        style="padding-top: 15px;">
                                                        Actualizado Por: {{ $lastNewness->asesor }}<br>
                                                        Creado el
                                                        {{ \Carbon\Carbon::parse($lastNewness->created_at)->translatedFormat('l d \d\e F \d\e Y') }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card d-flex flex-row mb-3 card-normal"
                                        style=" height: 20px; top: -23px; z-index: 2; border-color: antiquewhite; background-color: #fcfcfc;">
                                    </div>
                                @else
                                    <div class="card d-flex flex-row mb-3 {{ $TaskClassColorBorder }}"
                                        style="z-index: 3">
                                        <div class="d-flex flex-grow-1 min-width-zero">
                                            <div
                                                class="card-body align-self-center d-flex flex-column flex-md-row justify-content-between min-width-zero align-items-md-center">
                                                <a class="list-item-heading mb-0 truncate w-20 w-xs-100 mt-0"
                                                    href="{{ route('view_task', ['id' => $task->id]) }}">
                                                    <i class="glyph-icon simple-icon-paper-plane heading-icon"></i>
                                                    <span class="align-middle d-inline-block">Tarea Principal #
                                                        {{ $task->id }}</span>
                                                    <br>
                                                    <p class="mb-0" style="font-size: 13px; color: #666;">
                                                        <b>Cliente:</b> {{ $task->clienteName ?? 'N/A' }}
                                                    </p>
                                                    <p class="mb-0   w-40 w-xs-100"
                                                        style="font-size: 15px !important">
                                                        {{ ucfirst($task->taskName) }}</p>
                                                </a>
                                                <p class="mb-0 w-15 w-xs-100">
                                                    <b>Estado de Venta:</b><br>
                                                    <span class="badge badge-pill badge-secondary"
                                                        style="font-size: 13px">{{ $task->current_status }}</span>
                                                </p>
                                                <p class="mb-0 w-15 w-xs-100">
                                                    <b>Contacto registrado:</b><br>
                                                    {{ $task->clientName }}
                                                </p>
                                                <p class="mb-0   w-15 w-xs-100">
                                                    <b>Fecha de Inicio:</b><br>
                                                    {{ \Carbon\Carbon::parse($task->startDate)->translatedFormat('l d \d\e F \d\e Y') }}
                                                    <br><br>
                                                    @if ($task->dias_restantes > 1)
                                                        <span style="color: #eb9054; font-weight:900"> Vence en
                                                            {{ $task->dias_restantes }} días</span>
                                                    @elseif ($task->dias_restantes == 1)
                                                        <span style="color: #FF6A05; font-weight:900">Vence en
                                                            {{ $task->dias_restantes }} dia</span>
                                                    @elseif ($task->dias_restantes == 0)
                                                        <span style="color: #FF6A05; font-weight:900">Vence hoy</span>
                                                    @elseif($task->dias_restantes == -1)
                                                        <span style="color: red; font-weight:900">Vencio hace
                                                            {{ abs($task->dias_restantes) }} dia</span>
                                                    @else
                                                        <span style="color: red; font-weight:900">Vencio hace
                                                            {{ abs($task->dias_restantes) }} días</span>
                                                    @endif
                                                    <br>
                                                    <span style="color: #000000;"> <b>Dias de Plazo:</b>
                                                        {{ $task->durationDays }} Dias</span>
                                                </p>
                                                <div class="w-15 w-xs-100">
                                                    <p>
                                                        <b>Estado de la Tarea:</b><br>
                                                        @if ($task->is_active)
                                                            <span class="badge badge-pill badge-outline-success mb-1"
                                                                style="font-size: 13px">Abierta</span>
                                                        @else
                                                            <span class="badge badge-pill badge-outline-danger mb-1"
                                                                style="font-size: 13px">Cerrada</span>
                                                        @endif
                                                    </p>
                                                </div>

                                                <div class=" d-flex flex-column justify-content-between position-relative"
                                                    style="min-height: 45px;">
                                                    <!-- Botón centrado arriba -->

                                                    <div class="top-right-button-container">
                                                        <button
                                                            @click="showModalNovedad = true; selectedTaskId = {{ $task->id }}" wire:click="prepareNewnessModal({{ $task->id }})"
                                                            class="btn btn-primary">
                                                            Agregar Novedad
                                                        </button>
                                                    </div>
                                                    @if ($numTaskNewness > 0)
                                                        <span class="badge badge-pill badge-outline-info mt-3">
                                                            Novedades: {{ $numTaskNewness }}</span>
                                                    @endif


                                                    <!-- Texto alineado abajo a la derecha -->
                                                    <div class="mt-auto text-end text-muted text-small font-weight-light"
                                                        style="padding-top: 15px;">
                                                        Actualizado Por: {{ $task->asesor }}<br>
                                                        Creado el
                                                        {{ \Carbon\Carbon::parse($task->created_at)->translatedFormat('l d \d\e F \d\e Y') }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                            <div x-show="showModalNovedad" class="fixed inset-0 flex items-center justify-center z-50"
                                style="position: fixed !important; z-index: 60 !important; right: 40px;top: 210px !important"
                                @keydown.escape.window="showModalNovedad = false">

                                <div class="absolute inset-0 bg-gray-900 bg-opacity-50"
                                    @click="showModalNovedad = false"></div>

                                <div class="bg-white w-full max-w-lg mx-auto p-6 rounded shadow-lg relative z-10"
                                    style="padding: 23px; width: 440px !important;">

                                    <!-- Encabezado -->
                                    <div class="modal-header flex justify-between items-center border-b pb-2 mb-4">
                                        <h3 class="text-lg font-semibold">Agregar Novedad a la tarea #<span
                                                x-text="selectedTaskId"></span></h3>
                                        <button @click="showModalNovedad = false" class="close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>

                                    <div class="modal-body">
                                        <form wire:submit.prevent="saveTaskNovedad">
                                            <div class="form-group">
                                                <label for="noveTaskName">Nombre de la Novedad</label>
                                                <input type="text" class="form-control" id="noveTaskName"
                                                    wire:model.defer="noveTaskName">
                                                @error('noveTaskName')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="noveContactSelected">Seleccionar el contacto
                                                    cliente</label>
                                                <div class="input-group mb-2 mr-sm-2">
                                                    <select class="form-control" name="noveContactSelected"
                                                        id="noveContactSelected"
                                                        wire:model.defer="noveContactSelected">
                                                        <option value="" selected>Seleccionar</option>
                                                        @foreach ($infoContacts as $contact)
                                                            <option value="{{ $contact->id }}">{{ $contact->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                @error('noveContactSelected')
                                                    <small class="text-danger" role="alert">{{ $message }}
                                                    </small>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="noveStatusSell">Seleccionar el estado de venta <span
                                                        class="text-danger">*</span></label>
                                                <select class="form-control" name="noveStatusSell"
                                                    id="noveStatusSell" wire:model="noveStatusSell">
                                                    <option value="" selected>Seleccionar</option>
                                                    <option value="Prospecto">Prospecto</option>
                                                    <option value="Contactado">Contactado</option>
                                                    <option value="Cotizado">Cotizado</option>
                                                    <option value="Ganado">Ganado</option>
                                                    <option value="Cerrado">Cerrado</option>
                                                    <option value="Perdido">Perdido</option>
                                                </select>
                                                @error('noveStatusSell')
                                                    <small class="text-danger" role="alert">{{ $message }}
                                                    </small>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="noveStart_date">Fecha de Inicio <span
                                                        class="text-danger">*</span></label>
                                                <input type="date" wire:model.defer="noveStart_date"
                                                    class="form-control">
                                                @error('noveStart_date')
                                                    <small class="text-danger" role="alert">{{ $message }}
                                                    </small>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="noveDurationDays">Dias de Proceso <span
                                                        class="text-danger">*</span></label>
                                                <input type="number" class="form-control" id="noveDurationDays"
                                                    min=0 wire:model.defer="noveDurationDays">
                                                @error('noveDurationDays')
                                                    <small class="text-danger" role="alert">{{ $message }}
                                                    </small>
                                                @enderror
                                            </div>
                                            @if ($noveStatusSell == 'Cotizado')
                                                <div class="form-group">
                                                    <label for="noveQouteSelected">Relacionar Cotización</label>
                                                    <div class="input-group mb-2 mr-sm-2">
                                                        <select class="form-control" name="noveQouteSelected"
                                                            id="noveQouteSelected"
                                                            wire:model.lazy="noveQouteSelected">
                                                            <option value="" selected>Seleccionar</option>
                                                            @foreach ($infoQoutes as $qoute)
                                                                <option value="{{ $qoute->id }}">#
                                                                    {{ $qoute->num_cotizacion }} //
                                                                    Creada en: {{ $qoute->created_at }}</option>
                                                            @endforeach
                                                        </select>
                                                        <div class="input-group-prepend">
                                                            @if ($noveQouteSelected)
                                                                <div class="input-group-text">
                                                                    <a href="{{ route('cotizacion.preview', ['id' => $noveQouteSelected]) }}"
                                                                        target="_blank">
                                                                        <button type="button" class="btn"
                                                                            style="margin: 0px !important; padding: 0px !important;">
                                                                            <div class="glyph-icon simple-icon-eye">
                                                                            </div>
                                                                        </button></a>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    @error('noveQouteSelected')
                                                        <small class="text-danger" role="alert">{{ $message }}
                                                        </small>
                                                    @enderror
                                                </div>
                                            @endif
                                            <div class="form-group col-md-12 p-0">
                                                <label for="noveNotes">Notas</label>
                                                <textarea id="noveNotes" class="form-control" wire:model.defer="noveNotes" cols="30" rows="4"></textarea>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" @click="showModalNovedad = false"
                                                    class="btn btn-secondary">Cerrar</button>
                                                <button type="submit" class="btn btn-primary">
                                                    Guardar
                                                </button>
                                            </div>

                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>

    @section('scripts')
    @endsection
</div>
