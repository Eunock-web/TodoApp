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

    #[Validate('nullable|in:en cours,faite,a faire')]
    public string $status = '';

}
