<?php

namespace app\models;
use \PDO;

class creditosModel extends mainModel {

    /* Inserta un crédito y devuelve el id */
    protected function insertarCreditoModelo($datos){
        $db = $this->conectar();
        $sql = $db->prepare("INSERT INTO creditos (usuario_id, monto, cuotas, interes, fecha_inicio, creado_en) VALUES (:usuario_id,:monto,:cuotas,:interes,:fecha_inicio,NOW())");
        $sql->bindParam(":usuario_id",$datos['usuario_id'],PDO::PARAM_INT);
        $sql->bindParam(":monto",$datos['monto']);
        $sql->bindParam(":cuotas",$datos['cuotas'],PDO::PARAM_INT);
        $sql->bindParam(":interes",$datos['interes']);
        $sql->bindParam(":fecha_inicio",$datos['fecha_inicio']);
        if($sql->execute()){
            return $db->lastInsertId();
        }
        return false;
    }

    /* Obtiene cronograma por crédito */
    protected function obtenerCronogramaModelo($credito_id){
        $sql = $this->conectar()->prepare("SELECT * FROM cronograma WHERE credito_id = :credito_id ORDER BY cuota_num");
        $sql->bindParam(":credito_id",$credito_id,PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    /* Genera y guarda cronograma simple */
    protected function generarYGuardarCronogramaModelo($credito_id, $monto, $cuotas, $interes, $fecha_inicio){
        $monto = floatval($monto);
        $cuotas = intval($cuotas);
        $interes = floatval($interes);
        if($monto <= 0 || $cuotas < 1) return false;

        // calculo simple: interés aplicado al monto total y dividido en cuotas iguales
        $tasa_total = $monto * ($interes/100);
        $total = $monto + $tasa_total;
        $cuota_valor = round($total / $cuotas, 2);

        $fecha = new \DateTime($fecha_inicio);
        $db = $this->conectar();
        $db->beginTransaction();
        try{
            $stmt = $db->prepare("INSERT INTO cronograma (credito_id, cuota_num, fecha_pago, monto_cuota, saldo_restante, creado_en) VALUES (:credito_id,:cuota_num,:fecha_pago,:monto_cuota,:saldo_restante,NOW())");
            $saldo = $total;
            for($i=1;$i<=$cuotas;$i++){
                // en la práctica ajustar últimos decimales para sumar exactamente el total
                $fecha_pago = $fecha->format('Y-m-d');
                $saldo = round($saldo - $cuota_valor, 2);
                $stmt->execute([
                    ':credito_id'=>$credito_id,
                    ':cuota_num'=>$i,
                    ':fecha_pago'=>$fecha_pago,
                    ':monto_cuota'=>$cuota_valor,
                    ':saldo_restante'=> max($saldo,0)
                ]);
                $fecha->modify('+1 month');
            }
            $db->commit();
            return true;
        }catch(\Exception $e){
            $db->rollback();
            return false;
        }
    }

}