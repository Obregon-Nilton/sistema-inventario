<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compra extends Model{
    protected $table = 'compras';
    protected $primaryKey = 'id_compra';
    public $timestamps = false;
    protected $fillable = [
        'cantidad',
        'precio_compra',
        'fecha',
        'hora',
        'id_cliente',
        'id_producto',
        'id_pago'
    ];

    public function cliente(){
        return $this->belongsTo(Cliente::class, 'id_cliente');
    }

    public function producto(){
        return $this->belongsTo(Producto::class, 'id_producto');
    }

    public function pago(){
        return $this->belongsTo(Pago::class, 'id_pago');
    }

}
