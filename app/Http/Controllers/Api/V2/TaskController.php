<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;

class TaskController extends Controller
{

    public function _construct()
    {
        $this->authorizeResource(Task::class);
    }

    public function index()
    {
        return TaskResource::collection(auth()->user()->tasks()->get());
    }

    public function store(StoreTaskRequest $request)
    {
        $task = $request->user()->tasks()->create($request->validated());

        return Task::create($request->validated());
    }

    public function update(Request $request, Task $task)
{
    $task->update($request->all());

    return response()->json([
        'message' => 'Task updated successfully',
        'data' => $task
    ]);
}


    public function destroy(Task $task)
    {
        $task->delete();
        return response()->noContent();
    }

    public function show(Task $task)
    {
        return TaskResource::make($task);
    }
}
