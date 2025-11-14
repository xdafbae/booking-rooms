<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim($request->string('q')->toString());
        $perPage = (int)($request->input('per_page', 10)) ?: 10;

        $query = User::query();

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%")
                  ->orWhere('role', 'like', "%{$q}%");
            });
        }

        $users = $query->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function toggleActive(Request $request, User $user)
    {
        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $user->is_active = (bool)$validated['is_active'];
        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('feedback', [
                'type' => 'success',
                'title' => $user->is_active ? 'User diaktifkan' : 'User dinonaktifkan',
                'message' => 'Status user telah diperbarui.',
            ]);
    }
}