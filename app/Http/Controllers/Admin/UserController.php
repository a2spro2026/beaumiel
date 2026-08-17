<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __invoke(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'role' => ['nullable', 'in:admin,commercial'],
            'status' => ['nullable', 'in:actif,suspendu'],
        ]);

        $users = User::query();
        if ($search = $filters['search'] ?? null) {
            $users->where(fn (Builder $query) => $query
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"));
        }
        foreach (['role', 'status'] as $field) {
            if ($value = $filters[$field] ?? null) {
                $users->where($field, $value);
            }
        }

        return view('admin.users.index', [
            'users' => $users->orderBy('name')->paginate(20)->withQueryString(),
        ]);
    }
}
