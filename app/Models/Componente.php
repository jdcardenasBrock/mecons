<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Componente extends Model
{
    use HasFactory;

    protected $table = 'componentes';

    protected $fillable = [
        'nombre',
        'descripcion',
        'categoria_id'
    ];

    public function categoria()
    {
        return $this->belongsTo(CategoriaReparacion::class, 'categoria_id');
    }

    public function reparaciones()
    {
        return $this->hasMany(Reparacion::class, 'componente_id');
    }
}
