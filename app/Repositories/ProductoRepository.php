<?php

namespace App\Repositories;

use App\Interface\InterfaceCrud;
use App\Models\Producto;

class ProductoRepository implements InterfaceCrud{
    protected $model;

    public function __construct(Producto $model){
        $this->model = $model;
    }


    public function agregar($idAlmacen, array $datos)
    {
        $datos['id_almacen'] = $idAlmacen;
        return $this->model->create($datos);
    }

    public function ver($id)
    {
         return $this->model->with('almacen','clientes')->find($id);
    }

    public function editar($id, array $datos)
    {
         $producto = $this->ver($id);
         if($producto){
            $producto->update($datos);
            return $producto;
         }
         return false;
    }

    public function eliminar($id)
    {
        $producto = $this->ver($id);
        return $producto ? $producto->delete() : false;
    }

// administrar, ira en crud de almacen
    public function listar($idAlmacen){
        return $this->model
           ->where('id_almacen', $idAlmacen)
           ->get();
    }

}
