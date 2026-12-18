<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// el model: app/Models/Oficina.php
class Oficina extends Model
{
    protected $table = 'oficines';
    protected $fillable = ['nom'];

    public function empleats(): HasMany
    {
        return $this->hasMany(Empleat::class);
    }
}
