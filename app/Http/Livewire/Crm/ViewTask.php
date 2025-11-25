<?php

namespace App\Http\Livewire\Crm;

use Livewire\Component;

class ViewTask extends Component
{
    public $taskId;

    public function mount($taskId)
    {
        $this->taskId = $taskId;
    }

    public function render()
    {
        return view('livewire.crm.view-task');
    }
}
