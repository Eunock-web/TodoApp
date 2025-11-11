<?php

namespace App\Livewire;

use Livewire\Component;

class Edit extends Component
{
    public TaskForm $form;

    public function edit($id){
        $this->form->tasks = Task::findOrFail($id);
    }

    public function render()
    {
        return view('livewire.edit');
    }
}
