<?php

namespace App\Livewire;

use Livewire\Component;
use App\Livewire\Forms\TaskForm;
use App\Models\Task;

class Tasks extends Component
{
    public TaskForm $form;

    public function store(){
        
        $this->form->create();
        $this->reset();

        session()->flash('success', 'Task created successfully');
        return redirect()->route('tasks.index');

    }

    public function render()
    {
        return view('livewire.tasks');
    }


}
