<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

class PublicTasksPageController extends Controller
{
    public function index(Request $request)
    {
        $token = $request->query('token');

        if (!$token) {
            // Brak tokenu -> pokaż prosty formularz
            return view('public.tasks-form', [
                'token' => '',
                'owner' => null,
                'tasks' => collect(),
            ]);
        }

        $pat = PersonalAccessToken::findToken($token);
        if (!$pat) {
            return view('public.tasks-form', [
                'token' => $token,
                'owner' => null,
                'tasks' => collect(),
                'error' => __('Nieprawidłowy token.'),
            ]);
        }

        $owner = $pat->tokenable;

        $tasks = Task::query()
            ->where(fn($q) => $q->where('user_id', $owner->id)
                ->orWhere('observer_id', $owner->id))
            ->with(['user:id,name', 'observer:id,name'])
            ->latest('id')
            ->get();

        return view('public.tasks-form', [
            'token' => $token,
            'owner' => $owner,
            'tasks' => $tasks,
            'error' => null,
        ]);
    }
}
