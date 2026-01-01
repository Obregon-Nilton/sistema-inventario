<?php
 namespace App\Repositories;

use App\Interface\InterfaceCrud;
use App\Models\Cliente;

 class ClienteRepository implements InterfaceCrud{
    protected $model;

    public function __construct(Cliente $model){
        $this->model = $model;
    }

    public function agregar(array $datos)
    {
        return $this->model->create($datos);
    }

    public function ver($id)
    {
        return $this->model->with('persona', 'productos')->find($id);
    }

    public function editar($id, array $datos)
    {
        $cliente = $this->ver($id);
        if($cliente){
            $cliente->update($datos);
            return $cliente;
        }
        return false;
    }

    public function eliminar($id)
    {
        $cliente = $this->ver($id);
        return $cliente ? $cliente->delete() : false;
    }

    public function listar(){
        return $this->model->with('persona', 'productos')->get();

    }

 }
