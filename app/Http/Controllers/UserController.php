<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Exibe a listagem de usuários administradores (exclusivo para administradores).
     */
    public function index(Request $request): JsonResponse|View
    {
        Gate::authorize('manage-monitors');

        $users = User::query()->orderBy('name')->get();

        if ($request->wantsJson()) {
            return response()->json($users);
        }

        return view('pages.dashboard.index', compact('users'));
    }

    /**
     * Exibe os detalhes de um usuário específico.
     */
    public function show(User $user): JsonResponse
    {
        Gate::authorize('manage-monitors');

        return response()->json($user);
    }
}
