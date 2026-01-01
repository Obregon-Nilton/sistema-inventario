<?php

namespace App\Repositories;

use App\Interface\InterfaceCrud;
use App\Models\User;

class UserRepository implements InterfaceCrud{
    protected $model;

    public function __construct(User $model){
        $this->model = $model;
    }

    public function agregar(array $datos){
        return $this->model->create($datos);
    }

    public function ver($id){
        return $this->model->with('persona.rol')->find($id);
    }

    public function editar($id, array $datos){
        $user = $this->ver($id);
        if($user){
            $user->update($datos);
            return $user;
        }
        return false;
    }

    public function eliminar($id){
        $user = $this->ver($id);
        return $user ? $user->delete() : false;
    }

    public function listar(){
        return $this->model->with('persona.rol')->get();
    }

}
