<?php

namespace app\controllers;
use app\models\reportePagosModel;

class reportePagosController extends reportePagosModel {

    /* Controlador: obtener reporte de pagos del usuario logueado */
    public function obtenerPagosControlador($id_cliente){
        $consulta = $this->obtenerPagosPorClienteModelo($id_cliente);
        $datos = $consulta->fetchAll();
        return $datos;
    }
}
