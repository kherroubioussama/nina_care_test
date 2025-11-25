<?php

namespace App\Repositories\Contracts;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface UserRepositoryInterface
{
    public function all(): Collection;
    public function find(int $id, bool $withAddress = true): ?User;
    public function create(array $data): User;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
    public function paginate(int $perPage = 20): LengthAwarePaginator;
    public function search(string $query, int $perPage = 20): LengthAwarePaginator;
    public function createWithAddress(array $userData, array $addressData): User;
    public function updateWithAddress(int $userId, array $userData, array $addressData): bool;
}