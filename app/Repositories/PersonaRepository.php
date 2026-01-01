<?php
 namespace App\Repositories;

use App\Interface\InterfaceCrud;
use App\Models\Persona;

class PersonaRepository implements InterfaceCrud{
    protected $model;
    protected $rolRepo;

    public function __construct(Persona $model, RolRepository $rolRepo){
        $this->model = $model;
        $this->rolRepo = $rolRepo;
    }

    public function agregar(array $datos){
        return $this->model->create($datos);
    }

    public function ver($id){
        return $this->model->with('rol', 'user', 'cliente')->find($id);
    }

    public function editar($id, array $datos){
        $persona = $this->ver($id);
        if($persona){
            $persona->update($datos);
            return $persona;
        }
        return false;
    }

    public function eliminar($id){
        $persona = $this->ver($id);
        return $persona ? $persona->delete() : false;
    }

    public function listar(){
        return $this->model->with('rol', 'user', 'cliente')->get();
    }

    public function asignarRol($nombreRol){
        return $this->rolRepo->obtenerRol($nombreRol);
    }
}
