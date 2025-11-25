<?php

namespace App\Services\Contracts;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface UserServiceInterface
{
    public function getAllUsers(): Collection;
    public function getUserById(int $id): ?User;
    public function createUser(array $userData, array $addressData): User;
    public function updateUser(int $userId, array $userData, array $addressData): bool;
    public function deleteUser(int $userId): bool;
    public function paginateUsers(int $perPage = 20): LengthAwarePaginator;
    public function searchUsers(string $query, int $perPage = 20): LengthAwarePaginator;
    public function getUserWithAddress(int $id): ?User;
}