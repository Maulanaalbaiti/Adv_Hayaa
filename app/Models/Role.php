<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = ['role_name'];

    public $timestamps = true;

    /**
     * Relationship: Role memiliki banyak Users
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
