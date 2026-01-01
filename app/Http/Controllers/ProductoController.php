<?php

namespace App\Http\Controllers;

use App\Services\ProductoService;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    protected $service;

    public function __construct(ProductoService $service){
        $this->service = $service;
    }

    public function index(Request $request){
        $idAlmacen = $request->query('almacen');
        return view('pages.producto', compact('idAlmacen'));
    }


    public function agregarProducto($idAlmacen, Request $request){
        $producto = $this->service->agregarProduct($idAlmacen, $request
           ->only(['nombre', 'precio', 'stock']));
        return response()->json(['success' => true, 'data' => $producto]);
    }

    public function editarProducto($idProducto, Request $request){
        $producto = $this->service->editarProduct($idProducto, $request
           ->only(['nombre', 'precio', 'stock']));//no incluye id_almacen
        return response()->json(['success' => true, 'data' => $producto]);
    }

    public function verProducto($idProducto){
        $producto = $this->service->verProduct($idProducto);
        return response()->json(['success' => true, 'data' => $producto]);
    }

    public function listarProductos($idAlmacen){
        $productos = $this->service->listarProducto($idAlmacen);
        return response()->json(['success' => true, 'data' => $productos]);
    }

    public function eliminarProducto($idProducto){
        $this->service->eliminarProduct($idProducto);
        return response()->json(['success' => true]);
    }

}
