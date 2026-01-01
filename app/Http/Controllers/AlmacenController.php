<?php

namespace App\Http\Controllers;

use App\Services\AlmacenService;
use Illuminate\Http\Request;

class AlmacenController extends Controller
{
    protected $service;

    public function __construct(AlmacenService $service){
        $this->service = $service;
    }

    public function index(){
        return view('pages.almacen');
    }

    public function agregarAlmacen(Request $request){
        $almacen = $this->service->agregarStore($request->only(['categoria']));
        return response()->json(['success' => true, 'data' => $almacen]);
    }

    public function editarAlmacen($id, Request $request){
        $almacen = $this->service->editarStore($id, $request->only(['categoria']));
        return response()->json(['success' => true, 'data' => $almacen]);
    }

    public function verAlmacen($id){
        $almacen = $this->service->verStore($id);
        return response()->json(['success' => true, 'data' => $almacen]);
    }

    public function listarAlmacenes(){
        $almacenes = $this->service->listaStores();
        return response()->json(['success' => true, 'data' => $almacenes]);
    }

    public function eliminarAlmacen($id){
        $this->service->eliminarStore($id);
        return response()->json(['success' => true]);
    }
}
