<?php

namespace App\Services;

use App\Repositories\ClienteRepository;
use App\Repositories\PersonaRepository;
use App\Utils\Utilidad;
use DomainException;
use Illuminate\Support\Facades\DB;

class ClienteService{
    protected $repository;
    protected $personaRepo;
    protected $userServi;

    public function __construct(
        ClienteRepository $repository,
            PersonaRepository $personaRepo,
              UserService $userServi)
    {
        $this->repository = $repository;
        $this->personaRepo = $personaRepo;
        $this->userServi = $userServi;
    }

    public function validarIdCliente($id){
        Utilidad::validarId($id);
        $cliente = $this->repository->ver($id);
        if(!$cliente){
            throw new DomainException("No existe el cliente");
        }
        return $cliente;
    }

    public function validarIdPersona($id){
        return $this->userServi->validarIdPersona($id);
    }

    public function validarDatosPersona(array $datos){
        return $this->userServi->validarDatosPersona($datos);
    }

    public function agregarCliente(array $datos){
        return DB::transaction(function() use($datos){
            $datosPersona = $this->validarDatosPersona($datos);
            $datosPersona['id_rol'] = $this->personaRepo->asignarRol('CLIENTE');
            $objPersona = $this->personaRepo->agregar($datosPersona);

            $datos['id_persona'] = $objPersona['id_persona'];
            return $this->repository->agregar($datos);
        });
    }

    public function editarCliente($id, array $datos){
        return DB::transaction(function() use($id, $datos){
            $objCliente = $this->validarIdCliente($id);
            $objPersona = $this->validarIdPersona($objCliente->id_persona);
            $datosPersona = $this->validarDatosPersona($datos);
            $dataPersona = array_merge($objPersona->toArray(), $datosPersona);
            $this->personaRepo->editar($objCliente->id_persona, $dataPersona);
            return $objCliente;
        });
    }

    public function verCliente($id){
        return $this->validarIdCliente($id);
    }

    public function eliminarCliente($idPersona){
        return $this->personaRepo->eliminar($idPersona);
    }

    public function listarCliente(){
        return $this->repository->listar();
    }


}
