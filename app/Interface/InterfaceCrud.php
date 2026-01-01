<?php

namespace App\Interface;

interface InterfaceCrud{

   // public function agregar(array $datos);

    public function editar($id, array $datos);

    public function ver($id);

    public function eliminar($id);

}
