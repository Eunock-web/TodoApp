<?php

namespace App\Livewire;

use Livewire\Component;
use App\Livewire\Forms\TaskForm;
use App\Models\Task;

class Tasks extends Component
{
    public TaskForm $form;

    public function create(){
        $this->validate([
            'form.title' => 'required|string|max:255',
            'form.description' => 'required|string|min:20',
            'form.status' => 'nullable|in:en cours,faite,a faire',
        ]);

        Task::create([
            'title' => $this->form->title,
            'description' => $this->form->description,
            'status' => $this->form->status ?: 'a faire',
        ]);
        $this->form->reset();

        session()->flash('success', 'Task created successfully');
        return redirect()->route('tasks.index');
    }

    public function update(){
        $this->validate();

        Task::update([
            'title' => $this->form->title,
            'description' => $this->form->description,
            'status' => $this->form->status ?? 'a faire'    ,
        ]);

        $this->form->reset();

        $this->redirect(route('tasks.index'))->with('success', 'Task updated successfully');
    }

    public function delete($id){
        $task = Task::findOrFail($id);
        $task->delete();

        $this->redirect(route('tasks.index'))->with('success', 'Task deleted successfully');
    }

    public function deleteAll(){
        Task::truncate();

        $this->redirect(route('tasks.index'))->with('success', 'All tasks deleted successfully');
    }

    public function render()
    {
        return view('livewire.tasks');
    }


}
