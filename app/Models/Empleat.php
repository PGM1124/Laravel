<?php

namespace App\Models;

use App\Enums\Departament;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Empleat extends Model
{
    protected $table = 'empleats';

    protected $fillable = ['nom', 'email', 'departament', 'hores_setmanals', 'sou', 'telefon', 'oficina_id'];

    protected function casts(): array
    {
        return [
            'departament' => Departament::class,
            'sou' => 'decimal:2',
        ];
    }
    public function oficina(): BelongsTo
    {
        return $this->belongsTo(Oficina::class);
    }
}
