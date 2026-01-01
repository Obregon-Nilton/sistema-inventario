<?php

namespace App\Helpers;

class Helper{

    public static function mayuscula(array $datos){
        foreach($datos as &$dato){
            if(is_string($dato)){
                $dato = mb_strtoupper($dato, 'UTF-8');
            }
        }
        return $datos;
    }

}
