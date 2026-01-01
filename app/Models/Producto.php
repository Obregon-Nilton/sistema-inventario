<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model{
    protected $table = 'productos';
    protected $primaryKey = 'id_producto';
    protected $fillable = ['nombre', 'precio', 'stock', 'id_almacen'];
    public $timestamps = false;

    public function almacen(){
        return $this->belongsTo(Almacen::class, 'id_almacen');
    }

    public function clientes(){
        return $this->belongsToMany(Cliente::class, 'compras', 'id_producto', 'id_cliente')
           ->withPivot(['cantidad', 'precio_compra', 'fecha', 'hora', 'id_pago']);
    }

}
