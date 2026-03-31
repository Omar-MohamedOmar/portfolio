<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = ['name', 'icon', 'description'];

    public function skills(): HasMany
    {
        return $this->hasMany(Skill::class);
    }
}
