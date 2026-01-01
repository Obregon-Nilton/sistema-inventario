<?php

namespace App\Services;

use App\Repositories\AlmacenRepository;
use App\Utils\Utilidad;
use DomainException;

class AlmacenService{
    protected $repository;

    public function __construct(AlmacenRepository $repository){
        $this->repository = $repository;
    }

    public function validarIdAlmacen($id){
        Utilidad::validarId($id);
        $objAlmacen = $this->repository->ver($id);
        if(!$objAlmacen){
            throw new DomainException("No existe el Almacén");
        }
        return $objAlmacen;
    }

    public function validarDatosAlmacen(array $datos){
        $reglas = ['categoria' => 'required|string|unique:almacens,categoria|max:100|min:2'];

        $mensajes = [
            'categoria.required' => 'El campo de categoria no puede ir vacío',
            'categoria.string' => 'En el campo categoria solo se permite texto',
            'categoria.unique' => 'El amacén ya éxiste, no se permite duplicado',
            'categoria.max' => 'El caracter maxímo debe de ser 100',
            'categoria.min' => 'El caracter mínimo debe de ser 2'
        ];
        return Utilidad::validator($datos, $reglas, $mensajes, true);
    }

    public function agregarStore(array $datos){
        $datosAlmacen = $this->validarDatosAlmacen($datos);
        return $this->repository->agregar($datosAlmacen);
    }

    public function editarStore($id, array $datos){
        $objAlmacen = $this->validarIdAlmacen($id);
        $datosAlmacen = $this->validarDatosAlmacen($datos);
        $dataAlmacen = array_merge($objAlmacen->toArray(), $datosAlmacen);
        return $this->repository->editar($objAlmacen->id_almacen, $dataAlmacen);
    }

    public function verStore($id){
        return $this->validarIdAlmacen($id);
    }

    public function eliminarStore($id){
        $objAlmacen = $this->validarIdAlmacen($id);
        return $this->repository->eliminar($objAlmacen->id_almacen);
    }

    public function listaStores(){
        return $this->repository->listar();
    }

}
