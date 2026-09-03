<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoriaReparacion extends Model
{
    use HasFactory;

    protected $table = 'categorias_reparaciones';

    protected $fillable = [
        'nombre',
        'descripcion'
    ];

    public function componentes()
    {
        return $this->hasMany(Componente::class, 'categoria_id');
    }

    public function reparaciones()
    {
        return $this->hasMany(Reparacion::class, 'categoria_id');
    }
}
