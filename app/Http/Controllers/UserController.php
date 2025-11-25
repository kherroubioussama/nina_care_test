<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchUserRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Services\Contracts\UserServiceInterface;
use Inertia\Inertia;


class UserController extends Controller
{
    public function __construct(
        private UserServiceInterface $userService
    ) {}


    public function index()
    {
        $users = $this->userService->paginateUsers(20);

        return Inertia::render('Dashboard', [
            'users' => $users,
        ]);
    }

     public function search(SearchUserRequest $request)
    {
        $search = $request->getSearchQuery();
        $users = $this->userService->searchUsers($search, 20);

        return Inertia::render('Dashboard', [
            'users' => $users,
            'search' => $search,
        ]);
    }

    public function show(int $id)
    {
        $user = $this->userService->getUserWithAddress($id);

        if (!$user) {
            abort(404, 'User not found');
        }

        return Inertia::render('UserDetail', [
            'user' => $user,
        ]);
    }

    public function edit(int $id)
    {
        $user = $this->userService->getUserWithAddress($id);

        if (!$user) {
            abort(404, 'User not found');
        }

        return Inertia::render('UserEdit', [
            'user' => $user,
        ]);
    }

    public function store(StoreUserRequest $request)
    {
        try {
            $this->userService->createUser(
                $request->getUserData(),
                $request->getAddressData()
            );

            return redirect()
                ->route('admin.dashboard')
                ->with('success', 'User created successfully.');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Failed to create user: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function update(UpdateUserRequest $request, int $id)
    {
        try {
            $updated = $this->userService->updateUser(
                $id,
                $request->getUserData(),
                $request->getAddressData()
            );

            if (!$updated) {
                throw new \Exception('User update failed');
            }

            return redirect()
                ->route('admin.users.show', $id)
                ->with('success', 'User updated successfully.');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Failed to update user: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(int $id)
    {
        try {
            $deleted = $this->userService->deleteUser($id);

            if (!$deleted) {
                throw new \Exception('User deletion failed');
            }

            return redirect()
                ->route('admin.dashboard')
                ->with('success', 'User deleted successfully.');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Failed to delete user: ' . $e->getMessage());
        }
    }
}
