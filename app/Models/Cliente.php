<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model{
    protected $table = 'clientes';
    protected $primaryKey = 'id_cliente';
    protected $fillable = ['id_persona'];
    public $timestamps = false;

    public function persona(){
        return $this->belongsTo(Persona::class, 'id_persona');
    }

    public function productos(){
        return $this->belongsToMany(Producto::class,'compras', 'id_cliente', 'id_producto')
           ->withPivot(['cantidad', 'precio_compra', 'fecha', 'hora', 'id_pago']);

    }

}
