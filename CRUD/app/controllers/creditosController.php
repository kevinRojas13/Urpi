<?php

namespace app\controllers;
use app\models\creditosModel;

class creditosController extends creditosModel {

    /* Crear crédito y generar cronograma (retorna JSON string) */
    public function crearCreditoControlador(){
        if(!isset($_SESSION['id'])) return json_encode(['tipo'=>'error','mensaje'=>'No autorizado']);

        $usuario_id = intval($this->limpiarCadena($_POST['usuario_id'] ?? $_SESSION['id']));
        $monto = $this->limpiarCadena($_POST['monto'] ?? '0');
        $cuotas = intval($this->limpiarCadena($_POST['cuotas'] ?? '1'));
        $interes = $this->limpiarCadena($_POST['interes'] ?? '0');
        $fecha_inicio = $this->limpiarCadena($_POST['fecha_inicio'] ?? date('Y-m-d'));

        if(floatval($monto) <= 0 || $cuotas < 1){
            return json_encode(['tipo'=>'error','mensaje'=>'Monto o cuotas inválidas']);
        }

        $datos = [
            'usuario_id'=>$usuario_id,
            'monto'=>$monto,
            'cuotas'=>$cuotas,
            'interes'=>$interes,
            'fecha_inicio'=>$fecha_inicio
        ];

        $id = $this->insertarCreditoModelo($datos);
        if($id){
            $ok = $this->generarYGuardarCronogramaModelo($id,$monto,$cuotas,$interes,$fecha_inicio);
            if($ok){
                return json_encode(['tipo'=>'success','mensaje'=>'Crédito creado correctamente','credito_id'=>$id]);
            }else{
                return json_encode(['tipo'=>'error','mensaje'=>'Error generando cronograma']);
            }
        }else{
            return json_encode(['tipo'=>'error','mensaje'=>'Error al crear crédito']);
        }
    }

    /* Ver cronograma (retorna array) */
    public function verCronogramaControlador($credito_id){
        $credito_id = intval($this->limpiarCadena($credito_id));
        if($credito_id <= 0) return [];
        return $this->obtenerCronogramaModelo($credito_id);
    }

}