<?php

namespace App\Http\Controllers;

use App\Services\ClienteService;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    protected $service;

    public function __construct(ClienteService $service){
        $this->service = $service;
    }

    public function index(){
        return view('pages.cliente');
    }

    public function agregarCliente(Request $request){
        $cliente = $this->service->agregarCliente($request->only([
            'nombre', 'apellido', 'fecha_nacimiento', 'dni', 'telefono']));
        return response()->json(['success' => true, 'data' => $cliente]);
    }

    public function editarCliente($id, Request $request){
        $cliente = $this->service->editarCliente($id, $request->only([
            'nombre', 'apellido', 'fecha_nacimiento', 'dni', 'telefono']));
        return response()->json(['success' => true, 'data'=> $cliente]);
    }

    public function verCliente($id){
        $cliente = $this->service->verCliente($id);
        return response()->json(['success' => true, 'data' => $cliente]);
    }

    public function listarClientes(){
        $clientes = $this->service->listarCliente();
        return response()->json(['success' => true, 'data' => $clientes]);
    }

    public function eliminarCliente($id){
        $this->service->eliminarCliente($id);
        return response()->json(['success' => true]);
    }

}
