<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskApiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $tasks = Task::query()
            ->where(fn($q) => $q->where('user_id', $user->id)
                ->orWhere('observer_id', $user->id))
            ->latest('id')
            ->get(['id', 'title', 'description', 'status', 'due_date']);

        return response()->json([
            'data' => $tasks
        ]);
    }
}
