<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller{
    protected $service;

    public function __construct(UserService $service){
        $this->service = $service;
    }

    // Renderiza la vista principal (interfaz gráfica)
    public function index(){
        return view('pages.users'); // Cambia si tu vista está en otra carpeta
    }

    // API JSON
    public function agregarUsuario(Request $request){
        $usuario = $this->service->agregarUsuario($request->only([
            'nombre', 'apellido', 'fecha_nacimiento', 'dni', 'telefono', 'email', 'password'
        ]));
        return response()->json(['success' => true, 'data' => $usuario]);
    }

    public function editarUsuario($id, Request $request){
        $usuario = $this->service->editarUsuario($id, $request->only([
            'nombre', 'apellido', 'fecha_nacimiento', 'dni', 'telefono'
        ]));
        return response()->json(['success' => true, 'data' => $usuario]);
    }

    public function verUsuario($id){
        $usuario = $this->service->verUser($id);
        return response()->json(['success' => true, 'data' => $usuario]);
    }

    public function listarUsuarios(){
        $usuarios = $this->service->listarUsers();
        return response()->json(['success' => true, 'data' => $usuarios]);
    }

    public function eliminarUsuario($id){
        $this->service->eliminarUser($id);
        return response()->json(['success' => true]);
    }
}
