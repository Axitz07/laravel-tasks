<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest; // Pastikan file ini ada!

class TaskController extends Controller
{
    public function index()
    {
      return Task::latest()->get();
    }

    public function store(StoreTaskRequest $request)
    {
        return Task::create($request->validated());
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        // PERBAIKAN: Hapus kurung kurawal ganda di sini
        $task->update($request->validated());
        return $task;
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return response()->noContent();
    }
}
