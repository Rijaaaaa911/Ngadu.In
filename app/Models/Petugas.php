<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class Petugas extends User
{
    protected static function booted(): void
    {
        static::addGlobalScope('petugas', function (Builder $builder) {
            $builder->where('role', 'petugas');
        });
    }
}
