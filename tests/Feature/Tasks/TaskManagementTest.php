<?php

use App\Models\User;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('pozwala utworzyć zadanie i pojawia się ono w bazie', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $payload = [
        'title' => 'Nowe zadanie',
        'description' => 'Opis zadania',
        'status' => 'to-do',
        'due_date' => now()->addDay()->format('Y-m-d'),
    ];

    $response = $this->post(route('tasks.store'), $payload);

    $response->assertRedirect(route('tasks.index'));
    $this->assertDatabaseHas('tasks', [
        'title' => 'Nowe zadanie',
        'user_id' => $user->id,
    ]);
});

it('właściciel widzi swoje zadanie (show)', function () {
    $owner = User::factory()->create();
    $task  = Task::factory()->for($owner, 'user')->create();

    $this->actingAs($owner)
        ->get(route('tasks.show', $task))
        ->assertOk()
        ->assertSee($task->title);
});

it('obserwator może podejrzeć zadanie', function () {
    $owner = User::factory()->create();
    $observer = User::factory()->create();

    $task = Task::factory()->for($owner, 'user')->create([
        'observer_id' => $observer->id,
    ]);

    $this->actingAs($observer)
        ->get(route('tasks.show', $task))
        ->assertOk()
        ->assertSee($task->title);
});

it('osoba trzecia nie ma dostępu do cudzego zadania (redirect z komunikatem)', function () {
    $owner = User::factory()->create();
    $stranger = User::factory()->create();

    $task = Task::factory()->for($owner, 'user')->create();

    $response = $this->actingAs($stranger)
        ->get(route('tasks.show', $task));

    $response->assertRedirect(route('tasks.index'));

    // sprawdź treść po przekierowaniu
    $this->followRedirects($response)
        ->assertSee('Nie masz uprawnień');
});

it('tylko właściciel może edytować/usuwać', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $task  = Task::factory()->for($owner, 'user')->create();

    // właściciel
    $this->actingAs($owner)
        ->put(route('tasks.update', $task), [
            'title' => 'Zmieniony tytuł',
            'status' => 'in-progress',
        ])->assertRedirect();

    $this->assertDatabaseHas('tasks', ['id' => $task->id, 'title' => 'Zmieniony tytuł']);

    // nie-właściciel (np. redirect albo 403 – zależnie od Twojej implementacji)
    $this->actingAs($other)
        ->delete(route('tasks.destroy', $task))
        ->assertRedirect(); // np. na index z komunikatem o braku uprawnień

    // upewnij się, że nie usunął
    $this->assertDatabaseHas('tasks', ['id' => $task->id]);
});
