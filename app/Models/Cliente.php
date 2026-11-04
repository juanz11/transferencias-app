<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'clientes';
    
    protected $fillable = [
        'codigo_cliente',
        'nombre_cliente',
        'drogueria',
        'zona'
    ];

    public function drogueriaRelacion()
    {
        return $this->belongsTo(Drogeria::class, 'drogueria');
    }

    public function transferencias()
    {
        return $this->hasMany(Transferencia::class, 'cliente_id');
    }

    public function charlas()
    {
        return $this->hasMany(Charla::class, 'cliente_id');
    }
}
