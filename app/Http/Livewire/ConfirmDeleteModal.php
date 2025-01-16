<?php

namespace App\Http\Livewire;

use Livewire\Component;

class ConfirmDeleteModal extends Component
{
    public $showModal = false;
    public $projectId;

    protected $listeners = ['confirmDeletion'];

    public function confirmDeletion($id)
    {
        $this->projectId = $id;
        $this->showModal = true;
    }

    public function deleteProject()
    {
        // Aquí eliminas el proyecto, por ejemplo:
        \App\Models\Project::find($this->projectId)->delete();

        $this->showModal = false;

        // Puedes emitir un evento para refrescar la lista de proyectos
        return redirect(route('project_Managment'));
        $this->emit('projectCreated', 'Proyecto eliminado exitosamente.');
    }

    public function render()
    {
        return view('livewire.confirm-delete-modal');
    }
}
