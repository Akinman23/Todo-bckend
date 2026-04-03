<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — To-Do List
|--------------------------------------------------------------------------
|
| All routes are prefixed with /api automatically by Laravel.
|
| GET    /api/tasks        → index   (list all tasks)
| POST   /api/tasks        → store   (create a task)
| GET    /api/tasks/{id}   → show    (get one task)
| PUT    /api/tasks/{id}   → update  (update a task)
| DELETE /api/tasks/{id}   → destroy (delete a task)
|
*/

Route::apiResource('tasks', TaskController::class);
