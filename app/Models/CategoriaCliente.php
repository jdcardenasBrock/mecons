<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoriaCliente extends Model
{
    use HasFactory;

    protected $table = 'categorias';

    protected $fillable = [
        'nombre',
        'descripcion'
    ];

    /**
     * Relación con clientes
     */
    public function clientes()
    {
        return $this->belongsToMany(clients::class, 'categoria_client', 'categoria_id', 'client_id')
                    ->withTimestamps();
    }
}
