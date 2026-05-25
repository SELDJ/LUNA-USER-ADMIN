<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $search = $request->string('search')->trim();
        $perPage = min(20, max(5, (int) $request->input('per_page', 10)));

        $query = User::query()->select('id', 'fullname', 'username', 'role', 'created_at');

        if ($search->isNotEmpty()) {
            $query->where(function ($q) use ($search) {
                $q->where('fullname', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('id')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data'    => $users->items(),
            'meta'    => [
                'page'        => $users->currentPage(),
                'per_page'    => $users->perPage(),
                'total'       => $users->total(),
                'total_pages' => $users->lastPage(),
            ],
        ]);
    }

    public function show(User $user): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => $user->only(['id', 'fullname', 'username', 'role']),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validateUser($request);

        if (User::where('username', $validated['username'])->exists()) {
            return response()->json(['success' => false, 'message' => 'Username already exists.'], 422);
        }

        $user = User::create($validated);
        ActivityLogger::log($request->user(), $request->user()->username, "Add User {$user->fullname}");

        return response()->json(['success' => true, 'message' => 'User created successfully.']);
    }

    public function update(Request $request, User $user): JsonResponse
    {
        $validated = $this->validateUser($request, $user, false);

        if (User::where('username', $validated['username'])->where('id', '!=', $user->id)->exists()) {
            return response()->json(['success' => false, 'message' => 'Username already exists.'], 422);
        }

        $user->update($validated);
        ActivityLogger::log($request->user(), $request->user()->username, "Edit User {$user->fullname}");

        return response()->json(['success' => true, 'message' => 'User updated successfully.']);
    }

    public function destroy(Request $request, User $user): JsonResponse
    {
        if ($user->id === $request->user()->id) {
            return response()->json(['success' => false, 'message' => 'You cannot delete your own account.'], 422);
        }

        $fullname = $user->fullname;
        $user->delete();
        ActivityLogger::log($request->user(), $request->user()->username, "Delete User {$fullname}");

        return response()->json(['success' => true, 'message' => 'User deleted successfully.']);
    }

    private function validateUser(Request $request, ?User $user = null, bool $passwordRequired = true): array
    {
        $passwordRule = $passwordRequired
            ? ['required', 'string', 'min:8', 'regex:/[A-Z]/', 'regex:/[a-z]/', 'regex:/[0-9]/']
            : ['nullable', 'string', 'min:8', 'regex:/[A-Z]/', 'regex:/[a-z]/', 'regex:/[0-9]/'];

        $validated = $request->validate([
            'fullname' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\p{L}\s\'.\-]+$/u'],
            'username' => [
                'required',
                'string',
                'min:3',
                'max:50',
                'regex:/^[a-zA-Z0-9_]+$/',
                Rule::unique('users', 'username')->ignore($user?->id),
            ],
            'password' => $passwordRule,
            'role'     => ['required', Rule::in(['admin', 'user'])],
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        return $validated;
    }
}
