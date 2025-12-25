<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\LoginController;

class CompleteTaskController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, Task $task) // Pastikan inject "Task $task"
    {
        // Ubah status completed
        $task->is_completed = $request->boolean('is_completed');


        // Simpan perubahan (ini akan menjalankan UPDATE, bukan INSERT)
        $task->save();

        return $task;
    }
}
