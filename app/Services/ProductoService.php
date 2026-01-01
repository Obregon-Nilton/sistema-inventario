<?php
namespace App\Services;

use App\Repositories\ProductoRepository;
use App\Utils\Utilidad;
use DomainException;

class ProductoService{
    protected $repository;
    protected $almacenServi;

    public function __construct(ProductoRepository $repository, AlmacenService $almacenServi){
        $this->repository = $repository;
        $this->almacenServi = $almacenServi;
    }

    public function validarIdAlmacen($idAlmacen){
         return $this->almacenServi->validarIdAlmacen($idAlmacen);
    }

    public function validarIdProducto($idProducto){
        $id = Utilidad::validarId($idProducto);
        $objProducto = $this->repository->ver($id);
        if(!$objProducto){
            throw new DomainException("No existe el producto");
        }
        return $objProducto;
    }

    public function validarDatosProducto(array $datos){
        $reglas = [
            'nombre' => 'required|string|max:50|min:2',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0'
        ];

        $mensajes = [
            'nombre.required' => 'El nombre del producto no puede ir vacio',
            'nombre.string' => 'En el campo nombre solo se permiten letras',
            'nombre.max' => 'El caracter maximo que se permite es 50',
            'nombre.min' => 'El caracter minimo que se permite es 3',
            'precio.required' => 'El precio del producto no puede ir vacio',
            'precio.numeric' => 'En el campo precio solo se permiten numeros',
            'precio.min' => 'El precio no puede ser negativo',
            'stock.required' => 'El stock del producto no puede ir vacio',
            'stock.integer' => 'En el campo stock solo se permiten numeros',
            'stock.min' => 'El stock no puede ser negativo',
        ];
        return Utilidad::validator($datos, $reglas, $mensajes, true);
    }

    public function agregarProduct($idAlmacen, $datos){
        $almacen = $this->validarIdAlmacen($idAlmacen);
        $datosProducto = $this->validarDatosProducto($datos);
        return $this->repository->agregar($almacen->id_almacen, $datosProducto);
    }

    public function verProduct($idProducto){
        return $this->validarIdProducto($idProducto);
    }

    public function editarProduct($idProducto, $datos){
        $objProducto = $this->validarIdProducto($idProducto);
        $datosProducto = $this->validarDatosProducto($datos);
       // $dataProducto = array_merge($objProducto->toArray(), $datosProducto);
        return $this->repository->editar($objProducto->id_producto, $datosProducto);
    }

    public function eliminarProduct($idProducto){
        $objProducto = $this->validarIdProducto($idProducto);
        return $this->repository->eliminar($objProducto->id_producto);
    }

    public function listarProducto($idAlmacen){
        $almacen = $this->validarIdAlmacen($idAlmacen);
        return $this->repository->listar($almacen->id_almacen);
    }

}
