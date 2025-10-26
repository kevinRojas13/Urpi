<?php

namespace app\models;
use app\models\mainModel;
use \PDO;

class reportePagosModel extends mainModel {

    /*---------- Obtener pagos por cliente ----------*/
    public function obtenerPagosPorClienteModelo($usuario_id) {
        $sql = $this->conectar()->prepare("SELECT * FROM pagos WHERE usuario_id = :usuario_id ORDER BY fecha_pago DESC");
        $sql->bindParam(":usuario_id", $usuario_id, PDO::PARAM_INT);
        $sql->execute();
        return $sql;
    }
}
