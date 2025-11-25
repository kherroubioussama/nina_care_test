<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\Contracts\UserServiceInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class UserService implements UserServiceInterface
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {}

    public function getAllUsers(): Collection
    {
        return $this->userRepository->all();
    }

    public function getUserById(int $id): ?User
    {
        return $this->userRepository->find($id,false);
    }

    public function createUser(array $userData, array $addressData): User
    {
        return $this->userRepository->createWithAddress($userData, $addressData);
    }

    public function updateUser(int $userId, array $userData, array $addressData): bool
    {
        return $this->userRepository->updateWithAddress($userId, $userData, $addressData);
    }

    public function deleteUser(int $userId): bool
    {
        return $this->userRepository->delete($userId);
    }

    public function paginateUsers(int $perPage = 20): LengthAwarePaginator
    {
        return $this->userRepository->paginate($perPage);
    }

    public function searchUsers(string $query, int $perPage = 20): LengthAwarePaginator
    {
        if (empty(trim($query))) {
            return $this->paginateUsers($perPage);
        }

        return $this->userRepository->search($query, $perPage);
    }

    public function getUserWithAddress(int $id): ?User
    {
        return $this->userRepository->find($id);
    }
}