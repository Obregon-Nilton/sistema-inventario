<?php

namespace App\Utils;

use DomainException;
use App\Helpers\Helper;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class Utilidad{

    public static function validarId($id){
        if(empty($id) || !is_numeric($id)){
            throw new DomainException("No existe el objeto");
        }
        return $id;
    }


    public static function validator($datos, $reglas, $mensajes, $convertirMayuscula = true){
        $validator = Validator::make($datos, $reglas, $mensajes);
        if($validator->fails()){
            throw new ValidationException($validator);
        }
        $resultado = $validator->validated();
        if(!$convertirMayuscula){
            return $resultado;
        }
        return Helper::mayuscula($validator->validated());
    }

}


