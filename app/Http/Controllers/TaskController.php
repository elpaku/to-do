<?php

namespace App\Http\Controllers;


use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\User;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $userId = Auth::id();

        $tasksQuery = Task::with(['user', 'observer'])->where(function ($query) use ($userId) {
            $query->where('user_id', $userId)
                ->orWhere('observer_id', $userId);
        });

        // Implementacja wyszukiwania/filtrowania
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $tasksQuery->where(function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        if ($request->has('status') && $request->status != '') {
            $tasksQuery->where('status', $request->status);
        }

        //  paginacja
        $tasks = $tasksQuery->orderBy('created_at', 'desc')->paginate(6); // 6 zadań na stronę

        // Pobranie statystyk dla kart
        $totalTasks = Task::where(function ($query) use ($userId) {
            $query->where('user_id', $userId)
                ->orWhere('observer_id', $userId);
        })->count();
        $tasksToDo = Task::where(function ($query) use ($userId) {
            $query->where('user_id', $userId)
                ->orWhere('observer_id', $userId);
        })->where('status', 'to-do')->count();
        $tasksInProgress = Task::where(function ($query) use ($userId) {
            $query->where('user_id', $userId)
                ->orWhere('observer_id', $userId);
        })->where('status', 'in-progress')->count();
        $tasksDone = Task::where(function ($query) use ($userId) {
            $query->where('user_id', $userId)
                ->orWhere('observer_id', $userId);
        })->where('status', 'done')->count();

        return view('tasks.index', compact('tasks', 'totalTasks', 'tasksToDo', 'tasksInProgress', 'tasksDone'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all(); // wszyscy użytkownicy dla listy obserwatorów
        return view('tasks.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:25',
            'description' => 'nullable|string',
            'status' => ['required', Rule::in(['to-do', 'in-progress', 'done'])],
            'due_date' => 'nullable|date',
            'observer_id' => 'nullable|exists:users,id',
        ], [
            'title.required' => 'Tytuł jest wymagany.',
            'title.max' => 'Tytuł nie może być dłuższe niż 25 znaków.',
            'status.required' => 'Status jest wymagany.',
            'status.in' => 'Wybrany status jest nieprawidłowy.',
        ]);

        //  user_id do walidowanych danych
        $validated['user_id'] = Auth::id();

        Task::create($validated);

        return redirect()->route('tasks.index')->with('success', 'Zadanie zostało pomyślnie dodane!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        // Autoryzacja: właściciel lub obserwator
        if (Auth::user()->id !== $task->user_id && Auth::user()->id !== $task->observer_id) {
            return redirect()->route('tasks.index')->with('error', 'Nie masz uprawnień do przeglądania tego zadania.');
        }
        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        // Autoryzacja: tylko właściciel zadania może je edytować
        if (Auth::user()->id !== $task->user_id) {
            return redirect()->route('tasks.index')->with('error', 'Nie masz uprawnień do edycji tego zadania.');
        }

        $users = User::all(); // Pobierz wszystkich użytkowników dla listy obserwatorów
        return view('tasks.edit', compact('task', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        // Autoryzacja: tylko właściciel zadania może je aktualizować
        if (Auth::user()->id !== $task->user_id) {
            return redirect()->route('tasks.index')->with('error', 'Nie masz uprawnień do aktualizacji tego zadania.');
        }

        //walidacja formularza
        $validated = $request->validate([
            'title' => 'required|string|max:25',
            'description' => 'nullable|string',
            'status' => ['required', Rule::in(['to-do', 'in-progress', 'done'])],
            'due_date' => 'nullable|date',
            'observer_id' => 'nullable|exists:users,id',
        ], [
            'title.required' => 'Tytuł jest wymagany.',
            'title.max' => 'Tytuł nie może być dłuższe niż 25 znaków.',
            'status.required' => 'Status jest wymagany.',
            'status.in' => 'Wybrany status jest nieprawidłowy.',
        ]);

        $task->update($validated);

        return redirect()->route('tasks.index')->with('success', 'Zadanie zostało pomyślnie zaktualizowane!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        // Autoryzacja: tylko właściciel zadania może je usunąć
        if (Auth::user()->id !== $task->user_id) {
            return redirect()->route('tasks.index')->with('error', 'Nie masz uprawnień do usunięcia tego zadania.');
        }

        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Zadanie zostało pomyślnie usunięte!');
    }
}
