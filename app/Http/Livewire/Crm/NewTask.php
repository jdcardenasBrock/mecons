<?php

namespace App\Http\Livewire\Crm;

use App\Models\clients;
use App\Models\contactoCliente;
use App\Models\cotizacion;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class NewTask extends Component
{
    public $clientsData, $filterClientSelected, $modalClientSelected,
        $infoQoutes, $modalInfoQoutes, $qouteSelected = null,
        $infoContacts, $contactSelected,
        $statusSell, $start_date, $task, $dataTask,
        $expyreDate, $winReason, $notes, $nameClientSelected,
        $taskName, $durationDays, $modalInfoContacts;


    public $searchTerm, $showModal = false, $showModalNovedad;

    // Filtros adicionales
    public $filterAsesor, $filterStatus, $filterFechaVencimiento, $filterTaskStatus;

    //Variables para modal
    public $nameContactClient,
        $phoneContactClient,
        $emailContactClient,
        $positionContactClient;

    //Modal de novedad
    public $noveTaskName,$noveContactSelected,$noveStatusSell,
    $noveStart_date,$noveDurationDays,$noveQouteSelected,$noveNotes,
    $selectedNewnessTaskId;

    public function redirectToSubTask($id)
    {
        if($id){
            return redirect()->route('new_subtask', ['taskId' => $id]);
        }else{
            session()->flash('message', 'Ha ocurrido un error, intente de nuevo mas tarde.');
        }
    }
    public  function mount()
    {
        $this->clientsData = clients::select('id', 'name')->get();
        $this->infoQoutes = collect(); // Inicia la colección vacía
        $this->modalInfoQoutes = collect();
        $this->infoContacts = collect(); // Inicia la colección vacía
        $this->modalInfoContacts = collect();

        // Inicializar filtros
        $this->filterClientSelected = '';
        $this->modalClientSelected = '';
        $this->filterAsesor = '';
        $this->filterStatus = '';
        $this->filterTaskStatus = '';
        $this->filterFechaVencimiento = '';
    }

    public function getAsesoresProperty()
    {
        return \App\Models\User::select('id', 'name')
            ->whereIn('id', function($query) {
                $query->select('id_asesor')
                      ->from('tasks')
                      ->whereNotNull('id_asesor')
                      ->distinct();
            })
            ->get();
    }

    public function updatedModalClientSelected($value)
    {
        $this->qouteSelected = "";
        $this->contactSelected = "";

        if ($value) {
            $this->modalInfoQoutes = cotizacion::select('id', 'num_cotizacion', 'created_at')
                ->where('client_id', $value)
                ->OrderBy('created_at', 'desc')->get();
            $this->modalInfoContacts = contactoCliente::select('id', 'name')
                ->where('id_cliente', '=', $value)
                ->get();
        } else {
            $this->modalInfoQoutes = collect();
            $this->modalInfoContacts = collect();
        }
    }

    public function openTaskModal()
    {
        $this->taskName = "";
        $this->modalClientSelected = "";
        $this->contactSelected = "";
        $this->statusSell = "";
        $this->qouteSelected = "";
        $this->start_date = "";
        $this->durationDays = "";
        $this->notes = "";
        $this->modalInfoQoutes = collect();
        $this->modalInfoContacts = collect();
        $this->resetValidation();
    }

    public function prepareNewnessModal($taskId)
    {
        $this->selectedNewnessTaskId = $taskId;
        $clientId = Task::where('id', $taskId)->value('id_cliente');

        $this->noveTaskName = "";
        $this->noveContactSelected = "";
        $this->noveStatusSell = "";
        $this->noveStart_date = "";
        $this->noveDurationDays = "";
        $this->noveQouteSelected = "";
        $this->noveNotes = "";

        if ($clientId) {
            $this->infoQoutes = cotizacion::select('id', 'num_cotizacion', 'created_at')
                ->where('client_id', $clientId)
                ->orderBy('created_at', 'desc')
                ->get();
            $this->infoContacts = contactoCliente::select('id', 'name')
                ->where('id_cliente', $clientId)
                ->get();
        } else {
            $this->infoQoutes = collect();
            $this->infoContacts = collect();
        }
    }

    // Listeners para refrescar cuando cambien los filtros
    public function updatedFilterAsesor()
    {
        // Livewire automáticamente re-renderiza
    }

    public function updatedFilterStatus()
    {
        // Livewire automáticamente re-renderiza
    }

    public function updatedFilterTaskStatus()
    {
        // Livewire automáticamente re-renderiza
    }

    public function updatedFilterFechaVencimiento()
    {
        // Livewire automáticamente re-renderiza
    }

    public function render()
    {
        $this->dataTask = Task::select('tasks.id', 'tasks.taskName', 'tasks.startDate', 'tasks.expyreDate', 'tasks.durationDays', 'tasks.current_status', 'tasks.extendedDate', 'tasks.notes', 'tasks.is_active', 'users.name as asesor', 'tasks.created_by', 'tasks.created_at', 'tasks.id_contact', 'tasks.id_cliente', 'tasks.id_qoute','contacto_clientes.name as clientName', 'tasks.id_asesor', 'clients.name as clienteName')
            ->leftJoin('users', 'users.id', 'tasks.created_by')
            ->leftJoin('contacto_clientes', 'contacto_clientes.id', 'tasks.id_contact')
            ->leftJoin('clients', 'clients.id', 'tasks.id_cliente')
            // JOIN con la última novedad para filtrar por su estado Y su is_active
            ->leftJoin(DB::raw('(SELECT task_Principal, current_status as last_newness_status, is_active as last_newness_is_active
                                  FROM tasks
                                  WHERE task_Principal IS NOT NULL
                                  AND id IN (SELECT MAX(id) FROM tasks WHERE task_Principal IS NOT NULL GROUP BY task_Principal)
                                 ) as last_newness'), 'last_newness.task_Principal', '=', 'tasks.id')
            // Filtro por cliente (solo si está seleccionado)
            ->when($this->filterClientSelected, function ($query) {
                return $query->where('tasks.id_cliente', $this->filterClientSelected);
            })
            ->when($this->searchTerm, function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery->where('tasks.current_status', 'like', '%' . $this->searchTerm . '%')
                        ->orWhere('tasks.notes', 'like', '%' . $this->searchTerm . '%')
                        ->orWhere('tasks.id_asesor', 'like', '%' . $this->searchTerm . '%')
                        ->orWhere('tasks.id_contact', 'like', '%' . $this->searchTerm . '%')
                        ->orWhere('tasks.id_qoute', 'like', '%' . $this->searchTerm . '%')
                        ->orWhere('users.name', 'like', '%' . $this->searchTerm . '%'); // Busqueda en nombre del asesor
                });
            })
            // Filtro por asesor
            ->when($this->filterAsesor, function ($query) {
                return $query->where('tasks.id_asesor', $this->filterAsesor);
            })
            // Filtro por estado de venta - AHORA FILTRA POR EL ESTADO DE LA ÚLTIMA NOVEDAD
            ->when($this->filterStatus, function ($query) {
                return $query->where(function($subQuery) {
                    // Si tiene novedad, filtra por el estado de la última novedad
                    $subQuery->whereRaw('LOWER(COALESCE(last_newness.last_newness_status, tasks.current_status)) = ?', [strtolower($this->filterStatus)]);
                });
            })
            // Filtro por estado de tarea (activo/inactivo) - Considera la última novedad si existe
            ->when($this->filterTaskStatus !== null && $this->filterTaskStatus !== '', function ($query) {
                return $query->where(function($subQuery) {
                    // Si tiene novedad, filtra por el is_active de la última novedad, sino por el de la tarea principal
                    $subQuery->whereRaw('COALESCE(last_newness.last_newness_is_active, tasks.is_active) = ?', [$this->filterTaskStatus]);
                });
            })
            // Filtro por fecha de vencimiento (días próximos)
            ->when($this->filterFechaVencimiento, function ($query) {
                return $query->whereRaw('DATEDIFF(tasks.expyreDate, CURDATE()) <= ?', [$this->filterFechaVencimiento])
                            ->whereRaw('DATEDIFF(tasks.expyreDate, CURDATE()) >= 0'); // Solo fechas futuras
            })
            ->addSelect([
                'dias_restantes' => DB::raw('DATEDIFF(tasks.expyreDate, CURDATE()) as dias_restantes'),
            ])->orderByDesc('tasks.is_active') // Primero ordenamos por estado activo (1 es activo)
            ->orderBy(DB::raw('DATEDIFF(tasks.expyreDate, CURDATE())'), 'asc')
            ->where('tasks.task_Principal',null)
            ->get();
        return view('livewire.crm.new-task');
    }

    public function saveTask()
    {
        $this->validate([
            'modalClientSelected' => 'required',
            'statusSell' => 'required',
            'start_date' => 'required',
            'durationDays' => 'required',
        ]);

        if (!is_numeric($this->durationDays)) {
            throw new \Exception("La variable durationDays debe ser un número.");
        }

        $startDate = Carbon::parse($this->start_date);
        $fechaVencimiento = $startDate->addDays($this->durationDays);
        $expyreDate = $fechaVencimiento->format('Y-m-d');
        ($this->qouteSelected == "") ? $this->qouteSelected = null : $this->qouteSelected;

        Task::create([
            'taskName' => $this->taskName,
            'startDate' => $this->start_date,
            'durationDays' => $this->durationDays,
            'expyreDate' => $expyreDate,
            'current_status' => $this->statusSell,
            'notes' => $this->notes,
            'created_by' => Auth::user()->id,
            'id_qoute' => $this->qouteSelected,
            'id_cliente' => $this->modalClientSelected,
            'id_contact' => $this->contactSelected,
            'id_asesor' => Auth::user()->id,
        ]);

        session()->flash('success_message', 'Tarea creada exitosamente.');
        $this->clearForm();
        $this->emit('modalClose');
        $this->loadList();
    }

    public function saveTaskAndClose()
    {
        $this->validate([
            'modalClientSelected' => 'required',
            'statusSell' => 'required',
            'start_date' => 'required',
            'durationDays' => 'required',
        ]);

        if (!is_numeric($this->durationDays)) {
            throw new \Exception("La variable durationDays debe ser un número.");
        }

        $startDate = Carbon::parse($this->start_date);
        $fechaVencimiento = $startDate->addDays($this->durationDays);
        $expyreDate = $fechaVencimiento->format('Y-m-d');
        ($this->qouteSelected == "") ? $this->qouteSelected = null : $this->qouteSelected;

        Task::create([
            'taskName' => $this->taskName,
            'startDate' => $this->start_date,
            'durationDays' => $this->durationDays,
            'expyreDate' => $expyreDate,
            'current_status' => $this->statusSell,
            'notes' => $this->notes,
            'created_by' => Auth::user()->id,
            'id_qoute' => $this->qouteSelected,
            'id_cliente' => $this->modalClientSelected,
            'id_contact' => $this->contactSelected,
            'id_asesor' => Auth::user()->id,
            'is_active' => 0,
        ]);

        session()->flash('success_message', 'Tarea creada y finalizada exitosamente.');
        $this->clearForm();
        $this->emit('modalClose');
        $this->loadList();
    }


    public function clearForm()
    {
        $this->taskName = "";
        $this->modalClientSelected = "";
        $this->contactSelected = "";
        $this->statusSell = "";
        $this->qouteSelected = "";
        $this->start_date = "";
        $this->durationDays = "";
        $this->notes = "";
        $this->modalInfoQoutes = collect();
        $this->modalInfoContacts = collect();

        $this->noveTaskName = "";
        $this->noveContactSelected = "";
        $this->noveStatusSell = "";
        $this->noveQouteSelected = "";
        $this->noveStart_date = "";
        $this->noveDurationDays = "";
        $this->noveNotes = "";
        $this->selectedNewnessTaskId = null;
    }
    public function saveContact()
    {
        $this->validate([
            'nameContactClient' => 'required',
            'phoneContactClient' => 'required',
            'positionContactClient' => 'required',
        ]);
        contactoCliente::create([
            'name' => $this->nameContactClient,
            'email' => $this->emailContactClient,
            'telephone' => $this->phoneContactClient,
            'position' => $this->positionContactClient,
            'id_cliente' => $this->modalClientSelected,
        ]);
        $this->modalInfoContacts = contactoCliente::select('id', 'name')
            ->where('id_cliente', '=', $this->modalClientSelected)
            ->get();
        $this->clearModal();
    }
    public function loadList(){
        $this->dataTask = Task::select('tasks.id', 'taskName', 'startDate', 'expyreDate', 'durationDays', 'current_status', 'extendedDate', 'notes', 'is_active', 'users.name as asesor', 'created_by', 'id_contact', 'id_cliente', 'id_qoute')
        ->leftJoin('users', 'users.id', 'created_by')
        ->when($this->filterClientSelected, function ($query) {
            return $query->where('id_cliente', $this->filterClientSelected);
        })
        ->when($this->searchTerm, function ($query) {
            $query->where(function ($subQuery) {
                $subQuery->where('statusSell', 'like', '%' . $this->searchTerm . '%')
                    ->orWhere('notes', 'like', '%' . $this->searchTerm . '%')
                    ->orWhere('id_asesor', 'like', '%' . $this->searchTerm . '%')
                    ->orWhere('id_contact', 'like', '%' . $this->searchTerm . '%')
                    ->orWhere('id_qoute', 'like', '%' . $this->searchTerm . '%')
                    ->orWhere('users.name', 'like', '%' . $this->searchTerm . '%'); // Busqueda en nombre del asesor
            });
        })
        ->addSelect([
            'dias_restantes' => DB::raw('DATEDIFF(expyreDate, CURDATE()) as dias_restantes'),
        ])->orderByDesc('is_active') // Primero ordenamos por estado activo (1 es activo)
        ->orderBy(DB::raw('DATEDIFF(expyreDate, CURDATE())'), 'asc')
        ->get();
    }
    public function showModal()
    {
        $this->showModal = true;
    }
    public function clearModal()
    {
        $this->showModal = false;
        $this->nameContactClient = "";
        $this->emailContactClient = "";
        $this->phoneContactClient = "";
        $this->positionContactClient = "";
    }

    public function countTaskNewness($idTask){
        $countNewness= Task::select('id')->where('task_Principal','=',$idTask)->count();
        return $countNewness;
    }
    public function getNewnessData($idTask){
        $dataNewness = Task::select('tasks.id', 'taskName', 'startDate', 'expyreDate', 'durationDays', 'current_status', 'extendedDate', 'notes', 'is_active', 'users.name as asesor', 'tasks.created_by', 'tasks.created_at', 'id_contact', 'tasks.id_cliente', 'id_qoute','contacto_clientes.name as clientName', 'clients.name as clienteName')
            ->leftJoin('users', 'users.id', 'tasks.created_by')
            ->leftJoin('contacto_clientes', 'contacto_clientes.id', 'id_contact')
            ->leftJoin('clients', 'clients.id', 'tasks.id_cliente')
            ->addSelect([
                'dias_restantes' => DB::raw('DATEDIFF(expyreDate, CURDATE()) as dias_restantes'),
            ])
            ->where('task_Principal',$idTask)->orderBy('id', 'desc')
            ->first();
            return $dataNewness;
    }

    public function saveTaskNovedad()
    {
        $taskId = $this->selectedNewnessTaskId;

        if (!$taskId) {
            session()->flash('message', 'No se encontró la tarea principal para registrar la novedad.');
            return;
        }

        $clientId = Task::where('id', $taskId)->value('id_cliente');

        $this->validate([
            'noveStatusSell' => 'required',
            'noveStart_date' => 'required',
            'noveDurationDays' => 'required',
        ]);

        if (!is_numeric($this->noveDurationDays)) {
            throw new \Exception("La variable durationDays debe ser un número.");
        }

        $noveStart_date = Carbon::parse($this->noveStart_date);
        $fechaVencimiento = $noveStart_date->addDays($this->noveDurationDays);
        $expyreDate = $fechaVencimiento->format('Y-m-d');
        ($this->noveQouteSelected == "") ? $this->noveQouteSelected = null : $this->noveQouteSelected;

        Task::create([
            'taskName' => $this->noveTaskName,
            'startDate' => $this->noveStart_date,
            'durationDays' => $this->noveDurationDays,
            'expyreDate' => $expyreDate,
            'current_status' => $this->noveStatusSell,
            'notes' => $this->noveNotes,
            'created_by' => Auth::user()->id,
            'id_qoute' => $this->noveQouteSelected,
            'id_cliente' => $clientId,
            'id_contact' => $this->noveContactSelected,
            'task_Principal'=>$taskId,
            'id_asesor' => Auth::user()->id,
        ]);

        session()->flash('success_message', 'Tarea creada exitosamente.');
        $this->clearForm();
        $this->loadList();
        $this->dispatchBrowserEvent('close-modal');
    }
}
