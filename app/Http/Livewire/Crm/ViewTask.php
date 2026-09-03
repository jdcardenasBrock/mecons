<?php

namespace App\Http\Livewire\Crm;

use Livewire\Component;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ViewTask extends Component
{
    public $taskId;
    public $task;
    public $newnesses = []; // Historial de novedades

    public function mount($taskId)
    {
        $this->taskId = $taskId;
        $this->loadTaskData();
    }

    public function loadTaskData()
    {
        // Cargar la tarea principal con sus relaciones
        $this->task = Task::select('tasks.*', 'users.name as asesor_name', 'contacto_clientes.name as cliente_name', 'clients.name as empresa_name')
            ->leftJoin('users', 'users.id', 'tasks.created_by')
            ->leftJoin('contacto_clientes', 'contacto_clientes.id', 'tasks.id_contact')
            ->leftJoin('clients', 'clients.id', 'tasks.id_cliente')
            ->where('tasks.id', $this->taskId)
            ->first();

        // Cargar todas las novedades (subtareas) ordenadas por fecha descendente
        $this->newnesses = Task::select('tasks.*', 'users.name as asesor_name', 'contacto_clientes.name as cliente_name')
            ->leftJoin('users', 'users.id', 'tasks.created_by')
            ->leftJoin('contacto_clientes', 'contacto_clientes.id', 'tasks.id_contact')
            ->where('tasks.task_Principal', $this->taskId)
            ->orderBy('tasks.created_at', 'desc')
            ->get();
    }

    public function render()
    {
        return view('livewire.crm.view-task');
    }
}
