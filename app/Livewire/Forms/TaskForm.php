<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Validate;
use Livewire\Form;
use App\Models\Task;

class TaskForm extends Form
{
    public ?Task $tasks;

    #[Validate('required|string|max:255')]
    public string $title = '';

    #[Validate('required|string|min:20')]
    public string $description = '';

    #[Validate('nullable|in:pending,in_progress,completed')]
    public string $status = '';
    
    public function create(){
        $this->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:20',
            'status' => 'nullable|in:pending,in_progress,completed',
        ]);

        Task::create([
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status ? : 'pending',
        ]);
    }

    public function update(){
        $this->validate();

        Task::update([
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status ?? 'pending'    ,
        ]);

        $this->reset();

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

}
