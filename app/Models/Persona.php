<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persona extends Model{
    protected $table = 'personas';
    protected $primaryKey = 'id_persona';
    protected $fillable = [
        'nombre',
        'apellido',
        'fecha_nacimiento',
        'dni',
        'telefono',
        'id_rol'
    ];
    public $timestamps = false;

    public function rol(){
        return $this->belongsTo(Rol::class, 'id_rol');
    }

    public function user(){
        return $this->hasOne(User::class, 'id_persona');
    }

    public function cliente(){
        return $this->hasOne(Cliente::class, 'id_persona');
    }

}
