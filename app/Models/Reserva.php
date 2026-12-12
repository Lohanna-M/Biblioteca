<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $fillable = [
        "livro_id",
        "cliente_id",
        "data_devolucao",
        "data_reserva",
    ];

    protected $casts = [
        "data_devolucao" => "date",
        "data_reserva" => "date",
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id', 'id');
    }

    public function livro()
    {
        return $this->belongsTo(Livro::class, 'livro_id', 'id');
    }
}
