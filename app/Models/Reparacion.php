<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reparacion extends Model
{
    use HasFactory;

    protected $table = 'reparaciones';

    protected $fillable = [
        'marca_id',
        'modelo_id',
        'nombre_modelo_id',
        'prefijo_serie',
        'rango_serie',
        'categoria_id',
        'componente_id',
        'referencia',
        'es_reparacion',
        'tipo_componente'
    ];

    protected $casts = [
        'es_reparacion' => 'boolean'
    ];

    // Relaciones
    public function marca()
    {
        return $this->belongsTo(marcas::class, 'marca_id');
    }

    public function modelo()
    {
        return $this->belongsTo(modelos::class, 'modelo_id');
    }

    public function nombreModelo()
    {
        return $this->belongsTo(nombre_modelos::class, 'nombre_modelo_id');
    }

    public function categoria()
    {
        return $this->belongsTo(CategoriaReparacion::class, 'categoria_id');
    }

    public function componente()
    {
        return $this->belongsTo(Componente::class, 'componente_id');
    }

    public function repuestos()
    {
        return $this->hasMany(RepuestoReparacion::class, 'reparacion_id');
    }
}
