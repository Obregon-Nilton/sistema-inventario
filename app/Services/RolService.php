<?php
namespace App\Services;

use App\Helpers\Helper;
use App\Repositories\RolRepository;
use App\Utils\Utilidad;
use DomainException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class RolService{
    protected $repository;

    public function __construct(RolRepository $repository){
        $this->repository = $repository;
    }

    public function validarIdRol($id){
        Utilidad::validarId($id);
        $rol = $this->repository->ver($id);
        if(!$rol){
            throw new DomainException("No existe el rol");
        }
        return $rol;
    }

    public function validarDatosRol(array $datos){
        $reglas = ['nombre' => 'required|string|min:3|max:50'];
        $mensajes = [
            'nombre.required' => 'El campo no debe de ir vacio',
            'nombre.string' => 'Solo se aceptan caracteres de tipo texto',
            'nombre.min' => 'Minimo 3 caracteres se permite',
            'nombre.max' => 'Maximo 50 caracteres'
        ];
        $validator = Validator::make($datos,$reglas,$mensajes);
        if($validator->fails()){
            throw new ValidationException($validator);
        }
        return Helper::mayuscula($validator->validated());
    }

    public function agregarRol(array $datos){
        $datoValidado = $this->validarDatosRol($datos);
        return $this->repository->agregar($datoValidado);
    }

    public function editarRol($id, array $datos){
        $rolObj = $this->validarIdRol($id);
        $datosValidados = $this->validarDatosRol($datos);
        $dataRol = array_merge($rolObj->toArray(), $datosValidados);
        return $this->repository->editar($rolObj->id_rol, $dataRol);
    }

    public function verRol($id){
        return $this->validarIdRol($id);
    }

    public function eliminarRol($id){
        $objtRol = $this->validarIdRol($id);
        return $this->repository->eliminar($objtRol->id_rol);
    }

    public function listarRol(){
        return $this->repository->listar();
    }


    }

