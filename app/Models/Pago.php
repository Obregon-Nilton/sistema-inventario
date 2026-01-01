<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pago extends Model{
    protected $table = 'pagos';
    protected $primaryKey = 'id_pago';
    protected $fillable = ['tipo'];
    public $timestamps = false;

    public function compras(){
        return $this->hasMany(Compra::class, 'id_pago');
    }

}
