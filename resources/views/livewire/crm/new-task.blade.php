<div>
    <div class="row">
        <div class="col-12">
            <div class="mb-2">
                <div class="top-right-button-container">
                    @if ($clientSelected != '')
                        <button type="button" class="btn btn-primary btn-lg top-right-button mr-1" data-toggle="modal"
                            data-backdrop="static" data-target="#exampleModalRight">AGREGAR TAREA PRINCIPAL</button>
                    @endif

                    <div class="modal fade modal-right" id="exampleModalRight" tabindex="-1" role="dialog"
                        aria-labelledby="exampleModalRight" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Agregue la informacion para la tarea Inicial</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form>
                                        <div class="form-group">
                                            <label for="taskName">Nombre de la tarea</label>
                                            <input type="text" class="form-control" id="taskName"
                                                wire:model.defer="taskName">
                                            @error('taskName')
                                                <small class="text-danger" role="alert">{{ $message }} </small>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="contactSelected">Seleccionar el contacto cliente</label>
                                            <div class="input-group mb-2 mr-sm-2">
                                                <select class="form-control" name="contactSelected" id="contactSelected"
                                                    wire:model.defer="contactSelected">
                                                    <option value="" selected>Seleccionar</option>
                                                    @foreach ($infoContacts as $contact)
                                                        <option value="{{ $contact->id }}">{{ $contact->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <div class="input-group-prepend">
                                                    @if ($clientSelected)
                                                        <div class="input-group-text">
                                                            <button type="button"
                                                                style="margin: 0px !important; padding: 0px !important;"
                                                                class="btn" data-toggle="modal"
                                                                data-target="#contactModal">
                                                                <div class="glyph-icon iconsminds-add"></div>
                                                            </button>
                                                        </div>
                                                        <div class="modal fade modal-right" id="contactModal"
                                                            tabindex="-1" role="dialog" aria-hidden="true">
                                                            <div class="modal-dialog" role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title" id="contactModalLabel">
                                                                            Agregar nuevo
                                                                            contacto cliente</h5>
                                                                        <button type="button" class="close"
                                                                            data-dismiss="modal" aria-label="Close">
                                                                            <span aria-hidden="true">×</span>
                                                                        </button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="form-group">
                                                                            <label>Nombre completo <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text" class="form-control"
                                                                                wire:model.defer="nameContactClient" />
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label>Telefono <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text" class="form-control"
                                                                                wire:model.defer="phoneContactClient" />
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label>Correo Electrónico</label>
                                                                            <input type="text" class="form-control"
                                                                                wire:model.defer="emailContactClient" />
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label>Cargo <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text" class="form-control"
                                                                                wire:model.defer="positionContactClient" />
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary"
                                                                            data-dismiss="modal">Cerrar</button>
                                                                        <button type="submit" class="btn btn-primary"
                                                                            wire:click.prevent="saveContact"
                                                                            data-dismiss="modal"
                                                                            id="saveChangesBtn">Guardar</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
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
                                            </select>
                                            @error('statusSell')
                                                <small class="text-danger" role="alert">{{ $message }} </small>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="start_date">Fecha de Inicio <span
                                                    class="text-danger">*</span></label>
                                            <input type="date" wire:model.defer="start_date" class="form-control">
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
                                                        @foreach ($infoQoutes as $qoute)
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
                                                                        <div class="glyph-icon simple-icon-eye"></div>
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
                                        <div class="form-group col-md-12">
                                            <label for="notes">Notas</label>
                                            <textarea id="notes" class="form-control" wire:model.defer="notes" cols="30" rows="4"></textarea>
                                        </div>
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-primary"
                                        data-dismiss="modal">Cancel</button>
                                    <button type="button" class="btn btn-primary"
                                        wire:click="saveTask">Guardar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="btn-group">
                        <div class="btn btn-primary btn-lg pl-4 pr-0 check-button">
                            <label class="custom-control custom-checkbox mb-0 d-inline-block">
                                <input type="checkbox" class="custom-control-input" id="checkAll">
                                <span class="custom-control-label">&nbsp;</span>
                            </label>
                        </div>
                        <button type="button" class="btn btn-lg btn-primary dropdown-toggle dropdown-toggle-split"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="sr-only">Toggle Dropdown</span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="#">Action</a>
                            <a class="dropdown-item" href="#">Another action</a>
                        </div>
                    </div>
                </div>

                <div class="modal fade modal-right" id="exampleModal" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Add New</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form>
                                    <div class="form-group">
                                        <label>Title</label>
                                        <input type="text" class="form-control" placeholder="">
                                    </div>
                                    <div class="form-group">
                                        <label>Details</label>
                                        <textarea class="form-control" rows="2"></textarea>
                                    </div>

                                    <div class="form-group">
                                        <label>Category</label>
                                        <select class="form-control select2-single" data-width="100%">
                                            <option label="&nbsp;">&nbsp;</option>
                                            <option value="Flexbox">Flexbox</option>
                                            <option value="Sass">Sass</option>
                                            <option value="React">React</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Labels</label>
                                        <select class="form-control select2-multiple" multiple="multiple"
                                            data-width="100%">
                                            <option value="New Framework">New Framework</option>
                                            <option value="Education">Education</option>
                                            <option value="Personal">Personal</option>
                                        </select>
                                    </div>


                                    <div class="form-group">
                                        <label>Status</label>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="customCheck1">
                                            <label class="custom-control-label" for="customCheck1">Completed</label>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-primary"
                                    data-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-2">
                <a class="btn pt-0 pl-0 d-inline-block d-md-none" data-toggle="collapse" href="#displayOptions"
                    role="button" aria-expanded="true" aria-controls="displayOptions">
                    Display Options
                    <i class="simple-icon-arrow-down align-middle"></i>
                </a>
                <div class="collapse d-md-block" id="displayOptions">
                    <div class="d-block d-md-inline-block">
                        <div class="btn-group float-md-left mr-1 mb-1">
                            <button class="btn btn-outline-dark btn-xs dropdown-toggle" type="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Order By
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="#">Action</a>
                                <a class="dropdown-item" href="#">Another action</a>
                            </div>
                        </div>
                        <div class="search-sm d-inline-block float-md-left mr-1 mb-1 align-top">
                            <input placeholder="Search...">
                        </div>
                    </div>
                </div>
            </div>
            <div class="separator mb-5"></div>
            <div class="col-8 mb-5 ml-0 mr-1">
                <div wire:ignore>
                    <label for="clientSelected"><b>Seleccionar Cliente </b><span class="text-danger">*</span></label>
                    <select class="form-control" name="clientSelected" id="clientSelected"
                        wire:model="clientSelected">
                        <option value="" selected>Select</option>
                        @foreach ($clientsData as $client)
                            <option value="{{ $client->id }}">{{ $client->name }}</option>
                        @endforeach
                    </select>
                    @error('clientSelected')
                        <small class="text-danger" role="alert">{{ $message }} </small>
                    @enderror
                </div>
            </div>
            <div class="list disable-text-selection" data-check-all="checkAll">
                @if ($dataTask)
                    @if ($dataTask->isEmpty())

                        <span colspan="9">Aun no se han asignado tareas.</span>
                    @else
                        @foreach ($dataTask as $task)
                            <div class="card d-flex flex-row mb-3">
                                <div class="d-flex flex-grow-1 min-width-zero">
                                    <div
                                        class="card-body align-self-center d-flex flex-column flex-md-row justify-content-between min-width-zero align-items-md-center">
                                        <a class="list-item-heading mb-0 truncate w-40 w-xs-100 mt-0"
                                            href="Apps.Survey.html">
                                            <i class="simple-icon-refresh heading-icon"></i>
                                            <span class="align-middle d-inline-block">Tarea #
                                                {{ $task->id }}</span>
                                        </a>
                                        <p class="mb-0 text-muted text-small w-15 w-xs-100">{{ $task->taskName }}</p>
                                        <p class="mb-0 text-muted text-small w-15 w-xs-100">
                                            {{ \Carbon\Carbon::parse($task->startDate)->format('d-m-Y') }}
                                            <br> <span
                                                class="badge badge-pill badge-light mb-1">{{ $task->durationDays }}
                                                dias programados</span> <br>
                                            @if ($task->dias_restantes >= 0)
                                                <span style="color: #FF6A05;">{{ $task->dias_restantes }}
                                                    días </span>
                                            @else
                                                <span style="color: red;">{{ abs($task->dias_restantes) }}
                                                    días vencidos</span>
                                            @endif
                                        </p>
                                        <div class="w-15 w-xs-100">
                                            <span class="badge badge-pill badge-secondary">{{ $task->current_status }}
                                                <br>
                                                @if ($task->is_active)
                                                    <span
                                                        class="badge badge-pill badge-outline-success mb-1">Abierta</span>
                                                @else
                                                    <span
                                                        class="badge badge-pill badge-outline-danger mb-1">Cerrada</span>
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                    <label class="custom-control custom-checkbox mb-1 align-self-center mr-4">
                                        <input type="checkbox" class="custom-control-input">
                                        <span class="custom-control-label">&nbsp;</span>
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    @endif
                @endif
            </div>
        </div>
    </div>

</div>
