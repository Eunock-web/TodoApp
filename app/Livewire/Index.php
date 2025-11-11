<?php

namespace App\Livewire;

use Livewire\Component;
use App\Livewire\Forms\TaskForm;
use App\Models\Task;

class Index extends Component
{
    public TaskForm $form;

    public function render()
    {
        return view('livewire.index', [
            'tasks'=> Task::all()
        ]);
    }
}
