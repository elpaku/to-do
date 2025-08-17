<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sprawdź, czy istnieją użytkownicy, jeśli nie, utwórz
        if (User::count() === 0) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => Hash::make('password'),
            ]);
            User::factory()->create([
                'name' => 'Observer User',
                'email' => 'observer@example.com',
                'password' => Hash::make('password'),
            ]);
            User::factory()->create([
                'name' => 'bob',
                'email' => 'bob@example.com',
                'password' => Hash::make('password'),
            ]);
        }

        $users = User::all();
        $testUser = User::where('email', 'test@example.com')->first();
        $observerUser = User::where('email', 'observer@example.com')->first();
        $bob = User::where('email', 'bob@example.com')->first();


        foreach ($users as $user) {
            // Utwórz 3 zadania dla każdego użytkownika
            Task::factory(3)->create([
                'user_id' => $user->id,
                'observer_id' => null, // Domyślnie bez obserwatora
            ]);
        }

        // Przykładowe zadania z przypisanymi obserwatorami
        if ($testUser && $observerUser) {
            Task::factory()->create([
                'user_id' => $testUser->id,
                'observer_id' => $observerUser->id,
                'title' => 'Zadanie obserwowane przez Observer User',
                'description' => 'To zadanie ma przypisanego obserwatora, który może je tylko przeglądać.',
                'status' => 'to-do',
                'due_date' => now()->addDays(10),
            ]);
        }

        if ($testUser && $bob) {
            Task::factory()->create([
                'user_id' => $testUser->id,
                'observer_id' => $bob->id,
                'title' => 'Zadanie obserwowane przez Boba',
                'description' => 'Inne zadanie z innym obserwatorem.',
                'status' => 'in-progress',
                'due_date' => now()->addDays(5),
            ]);
        }

        if ($observerUser && $testUser) {
            Task::factory()->create([
                'user_id' => $observerUser->id,
                'observer_id' => $testUser->id,
                'title' => 'Zadanie Observera, obserwowane przez Test User',
                'description' => 'Testowanie, czy obserwator może być również właścicielem innych zadań.',
                'status' => 'done',
                'due_date' => now()->subDays(1),
            ]);
        }

        Task::factory()->create([
            'user_id' => $testUser->id,
            'title' => 'Ważne zadanie do wykonania (bez obserwatora)',
            'description' => 'To jest opis bardzo ważnego zadania, które musi zostać ukończone jak najszybciej.',
            'status' => 'in-progress',
            'due_date' => now()->addDays(7),
        ]);

        Task::factory()->create([
            'user_id' => $observerUser->id,
            'title' => 'Zakończone zadanie (bez obserwatora)',
            'description' => 'To zadanie zostało już ukończone.',
            'status' => 'done',
            'due_date' => now()->subDays(2),
        ]);
    }
}
