<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Almacen extends Model{
    protected $table = 'almacens';
    protected $primaryKey = 'id_almacen';
    protected $fillable = ['categoria'];
    public $timestamps = false;

    public function productos(){
        return $this->hasMany(Producto::class, 'id_almacen');
    }
    
}
