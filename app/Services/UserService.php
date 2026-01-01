<?php
namespace App\Services;

use App\Repositories\PersonaRepository;
use App\Repositories\UserRepository;
use App\Utils\Utilidad;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class UserService{
    protected $repository;
    protected $personaRepo;

    public function __construct(UserRepository $repository, PersonaRepository $personaRepo){
        $this->repository = $repository;
        $this->personaRepo = $personaRepo;
    }

    public function validarIdUser($idUser){
        $id = Utilidad::validarId($idUser);
        $user = $this->repository->ver($id);
        if(!$user){
            throw new DomainException("No existe el usuario");
        }
        return $user;
    }

    public function validarIdPersona($id){
        Utilidad::validarId($id);
        $persona = $this->personaRepo->ver($id);
        if(!$persona){
            throw new DomainException("No existe la Persona");
        }
        return $persona;
    }

    public function validarDatosPersona(array $datos){
        $reglas = [
            'nombre' => 'required|string|min:3|max:100',
            'apellido' => 'required|string|min:3|max:100',
            'fecha_nacimiento' => 'required|date|before:today',
            'dni' => 'required|min:8|max:12',
            'telefono' => 'required|min:9|max:15'
        ];
        $mensaje = [
            'nombre.required' => 'No se permite nombres vacíos',
            'nombre.string' => 'El nombre deve de ser en tipo texto',
            'nombre.min' => 'El nombre debe tener minimo 3 caracteres',
            'nombre.max' => 'El nombre debe de tener maximo 100 caracteres',
            'apellido.required' => 'No se permite apellido vacío',
            'apellido.string' => 'El apellido deve de ser en tipo texto',
            'apellido.min' => 'El apellido debe tener minimo 3 caracteres',
            'apellido.max' => 'El apellido debe de tener maximo 100 caracteres',
            'fecha_nacimiento.required' => 'No se permite fecha vacío',
            'fecha_nacimiento.date' => 'La fecha debe de ser tipo fecha',
            'fecha_nacimiento.before' => 'La fecha no debe ser mayor a lo actual',
            'dni.required' => 'No se permite DNI vacío',
            'dni.min' => 'Su DNI debe de tener minimo 8 digitos',
            'dni.max' => 'Su DNI debe de tener maximo 12 digitos',
            'telefono.required' => 'No se permite telefono vacío',
            'telefono.min' => 'El número debe de tener minimo 9 digitos',
            'telefono.max' => 'El número debe de tener maximo 15 digitos',
        ];
        return Utilidad::validator($datos, $reglas, $mensaje, true);
    }

    public function validarDatosUser(array $datos){
        $reglas = [
            'email' => 'required|email|min:10|max:50',
            'password' => 'required|min:5|max:255'
        ];
        $mensaje = [
            'email.required' => 'No se permite correo vacío',
            'email.email' => 'El correo deve de ser en tipo email',
            'email.min' => 'El correo debe tener minimo 10 caracteres',
            'email.max' => 'El correo debe de tener maximo 50 caracteres',
            'password.required' => 'No se permite contraseña vací',
            'password.min' => 'La contraseña debe tener minimo 5 caracteres',
            'password.max' => 'La contraseña debe de tener maximo 255 caracteres',
        ];
        return Utilidad::validator($datos, $reglas, $mensaje, false);
    }

    public function agregarUsuario(array $datos){
        return DB::transaction(function() use ($datos){
            $PersonaDatos = $this->validarDatosPersona($datos);
            $PersonaDatos['id_rol'] = $this->personaRepo->asignarRol('USUARIO');
            $idPersona = $this->personaRepo->agregar($PersonaDatos);
            $userDatos = $this->validarDatosUser($datos);
            $userDatos['id_persona'] = $idPersona->id_persona;
            return $this->repository->agregar($userDatos);
        });
    }

    public function editarUsuario($id, array $datos){
        return DB::transaction(function() use ($id, $datos){
            $objUser = $this->validarIdUser($id);
            $objPersona = $this->validarIdPersona($objUser->id_persona);
            $personaDatos = $this->validarDatosPersona($datos);
            $dataPersona = array_merge($objPersona->toArray(), $personaDatos);
            $this->personaRepo->editar($objPersona->id_persona, $dataPersona);
            return $objUser;
        });
    }

    public function verUser($id){
        return $this->validarIdUser($id);
    }

    public function eliminarUser($idPersona){
        $objPersona = $this->validarIdPersona($idPersona);
        return $this->personaRepo->eliminar($objPersona->id_persona);
    }

    public function listarUsers(){
        return $this->repository->listar();
    }

    public function iniciarSesion(array $datos){
        //automaticamente busca por correo y toma la clave
        if(Auth::attempt(['email' => $datos['email'], 'password' => $datos['password']])){
            //Autenticacion exitosa
            $user = Auth::user(); //devuelve objeto del usuario
            session()->regenerate();//proteje contra fijacion de sesion
            return $user;
        }
        throw new DomainException("Credenciales incorrectas");
    }

    public function cerrarSesion(){
        Auth::logout();//sierra sesion del usuario actual
        session()->invalidate();//destruye toda la sesion existente
        session()->regenerateToken();//seguridad CSRF
        return true;
    }

    public function estarLogueado(){
        return Auth::check(); // true si hay usuario logueado
    }
}
