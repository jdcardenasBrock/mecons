<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RepuestoReparacion extends Model
{
    use HasFactory;

    protected $table = 'repuestos_reparacion';

    protected $fillable = [
        'reparacion_id',
        'referencia',
        'descripcion',
        'cantidad',
        'notas'
    ];

    public function reparacion()
    {
        return $this->belongsTo(Reparacion::class, 'reparacion_id');
    }
}
