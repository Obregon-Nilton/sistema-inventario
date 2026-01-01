<?php

namespace App\Repositories;

use App\Interface\InterfaceCrud;
use App\Models\Almacen;

class AlmacenRepository implements InterfaceCrud{
    protected $model;

    public function __construct(Almacen $model){
        $this->model = $model;
    }

    public function agregar(array $datos)
    {
        return $this->model->create($datos);
    }

    public function ver($id)
    {
        return $this->model->with('productos')->find($id);
    }

    public function eliminar($id)
    {
        $almacen = $this->ver($id);
        return $almacen ? $almacen->delete() : false;
    }

    public function editar($id, array $datos)
    {
        $almacen = $this->ver($id);
        if($almacen){
            $almacen->update($datos);
            return $almacen;
        }
        return false;
    }

    public function listar(){
        return $this->model->with('productos')->get();
    }

}
