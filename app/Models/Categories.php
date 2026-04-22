<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categories extends Model
{
    public function books(): HasMany{
        return $this->hasMany(Books::class);
    }
    protected $fillable = [
        'name',
        'description'
        ];
}
