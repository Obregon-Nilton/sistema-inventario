<?php

namespace App\Http\Controllers;

use App\Services\RolService;
use Illuminate\Http\Request;

class RolController extends Controller{
    protected $service;

    public function __construct(RolService $service){
        $this->service = $service;
    }

    public function agregarRol(Request $request){
        $rol = $this->service->agregarRol($request->only(['nombre']));
        return response()->json(['success' => true, 'data' => $rol]);
    }

    public function editarRol($id, Request $request){
        $rol = $this->service->editarRol($id, $request->only(['nombre']));
        return response()->json(['success' => true, 'data' => $rol]);
    }

    public function verRol($id){
        $rol = $this->service->verRol($id);
        return response()->json(['success' => true, 'data' => $rol]);
    }

    public function eliminarRol($id){
        $this->service->eliminarRol($id);
        return response()->json(['success' => true]);
    }

    public function listarRoles(){
        $roles = $this->service->listarRol();
        return response()->json(['success' => true, 'data' => $roles]);
    }

    // RolController.php

public function index() {
    return view('pages.roles'); // tu blade con la tabla, modal y template
}

}
