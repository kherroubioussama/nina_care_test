<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Address extends Model
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'country',
        'city',
        'post_code',
        'street',
    ];

    /**
     * Get the user that owns the address.
     */

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
