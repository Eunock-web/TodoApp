<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Tasks;

Route::get('/', Tasks::class)->name('tasks.index');
Route::view('/edit', 'livewire.edit')->name('tasks.edit');
Route::view('/index', 'components.task.index');
Route::view('/delete', 'components.utils.alert');