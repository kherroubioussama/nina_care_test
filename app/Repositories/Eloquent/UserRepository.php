<?php 

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class UserRepository implements UserRepositoryInterface
{
    protected $cacheTtl = 3600; // 1 hour

    /**
     * Get all users with address
     */
    public function all(): Collection
    {
        return Cache::tags(['users'])->remember('users.all', $this->cacheTtl, function () {
            return User::with('address')->get();
        });
    }

    /**
     * Find a user by ID
     */
    public function find(int $id, bool $withAddress = true): ?User
    {
        $cacheKey = $withAddress ? "user.with_address.{$id}" : "user.{$id}";

        return Cache::tags(['users'])->remember($cacheKey, $this->cacheTtl, function () use ($id, $withAddress) {
            return $withAddress ? User::with('address')->find($id) : User::find($id);
        });
    }

    /**
     * Create a user
     */
    public function create(array $data): User
    {
        $user = User::create($data);
        $this->clearUsersCache();
        return $user;
    }

    /**
     * Update a user
     */
    public function update(int $id, array $data): bool
    {
        $user = User::findOrFail($id);
        $result = $user->update($data);
        
        if ($result) {
            $this->clearUserCache($id);
            $this->clearUsersCache();
        }
        
        return $result;
    }

    /**
     * Delete a user
     */
    public function delete(int $id): bool
    {
        $user = User::findOrFail($id);
        $result = $user->delete();
        
        if ($result) {
            $this->clearUserCache($id);
            $this->clearUsersCache();
        }
        
        return $result;
    }

    /**
     * Paginate users
     */
    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        $page = request()->get('page', 1);
        $cacheKey = "users.paginate.{$perPage}.{$page}";

        return Cache::tags(['users'])->remember($cacheKey, $this->cacheTtl, function () use ($perPage) {
            return User::with('address')
                ->orderBy('id', 'desc')
                ->paginate($perPage);
        });
    }

    /**
     * Search users
     */
    public function search(string $query, int $perPage = 20): LengthAwarePaginator
    {
        if (empty(trim($query))) {
            return $this->paginate($perPage);
        }

        $page = request()->get('page', 1);
        $cacheKey = "users.search.{$query}.{$perPage}.{$page}";

        return Cache::tags(['users'])->remember($cacheKey, $this->cacheTtl / 2, function () use ($query, $perPage) {
            return User::with('address')
                ->where(function ($q) use ($query) {
                    $q->where('first_name', 'like', "%{$query}%")
                      ->orWhere('last_name', 'like', "%{$query}%")
                      ->orWhere('email', 'like', "%{$query}%")
                      ->orWhereHas('address', function ($q) use ($query) {
                          $q->where('country', 'like', "%{$query}%")
                            ->orWhere('city', 'like', "%{$query}%")
                            ->orWhere('post_code', 'like', "%{$query}%")
                            ->orWhere('street', 'like', "%{$query}%");
                      });
                })
                ->orderBy('id', 'desc')
                ->paginate($perPage);
        });
    }

    /**
     * Create a user with address in transaction
     */
    public function createWithAddress(array $userData, array $addressData): User
    {
        return DB::transaction(function () use ($userData, $addressData) {
            $user = $this->create($userData);
            $user->address()->create($addressData);

            $this->clearUsersCache();
            return $user->load('address');
        });
    }

    /**
     * Update user with address
     */
    public function updateWithAddress(int $userId, array $userData, array $addressData): bool
    {
        return DB::transaction(function () use ($userId, $userData, $addressData) {
            $user = User::findOrFail($userId);
            $userUpdated = $user->update($userData);
            
            if ($user->address) {
                $addressUpdated = $user->address()->update($addressData);
            } else {
                $addressUpdated = (bool) $user->address()->create($addressData);
            }

            if ($userUpdated || $addressUpdated) {
                $this->clearUserCache($userId);
                $this->clearUsersCache();
                return true;
            }

            return false;
        });
    }

    /**
     * Clear single user cache
     */
    protected function clearUserCache(int $userId): void
    {
        Cache::tags(['users'])->forget("user.{$userId}");
        Cache::tags(['users'])->forget("user.with_address.{$userId}");
    }

    /**
     * Clear all users cache
     */
    protected function clearUsersCache(): void
    {
        Cache::tags(['users'])->flush();
    }
}
