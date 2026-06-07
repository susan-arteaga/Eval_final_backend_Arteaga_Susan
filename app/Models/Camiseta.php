<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Camiseta extends Model
{
    protected $fillable = [
        'titulo',
        'club',
        'pais',
        'tipo',
        'color',
        'precio',
        'precio_oferta',
        'detalles',
        'codigo_producto',
    ];

    public function tallas(): BelongsToMany
    {
        return $this->belongsToMany(Talla::class, 'camiseta_talla');
    }
}
