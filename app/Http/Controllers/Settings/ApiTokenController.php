<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ApiTokenController extends Controller
{
    public function index(Request $request)
    {
        return view('settings.api-token', [
            'newToken' => session('new_token'),  // plaintext nowego tokenu (widoczny JEDEN raz)
        ]);
    }

    public function refresh(Request $request)
    {
        $user = $request->user();

        // unieważnij poprzednie tokeny i wygeneruj nowy
        $user->tokens()->delete();

        $token = $user->createToken('primary');
        // Zapisz plaintext token w sesji, żeby pokazać go raz we widoku:
        return redirect()
            ->route('settings.api_token.index')
            ->with('new_token', $token->plainTextToken);
    }
}
