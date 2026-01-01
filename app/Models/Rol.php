<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rol extends Model{
    protected $table = 'rols';
    protected $primaryKey = 'id_rol';
    protected $fillable = ['nombre'];
    public $timestamps = false;

    public function personas(){
        return $this->hasMany(Persona::class, 'id_rol');
    }

}
