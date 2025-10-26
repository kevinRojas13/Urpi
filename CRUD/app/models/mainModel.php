<?php

namespace app\models;
use \PDO;

if(file_exists(__DIR__."/../../config/server.php")){
    require_once __DIR__."/../../config/server.php";
}

class mainModel{

  private $server = "localhost";
    private $db     = "urpi2000";
    private $user   = "root";
    private $pass   = "";


    // Reutilizar la misma instancia PDO
    protected $pdo = null;

    /*----------  Funcion conectar a BD  ----------*/
    protected function conectar(){
        if($this->pdo === null){
            $dsn = "mysql:host={$this->server};dbname={$this->db};charset=utf8";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ];
            $this->pdo = new PDO($dsn, $this->user, $this->pass, $options);
            $this->pdo->exec("SET NAMES utf8");
        }
        return $this->pdo;
    }

    /*----------  Transacciones y helper lastInsertId  ----------*/
    protected function iniciarTransaccion(){
        $this->conectar()->beginTransaction();
    }

    protected function commitTransaccion(){
        if($this->conectar()->inTransaction()){
            $this->conectar()->commit();
        }
    }

    protected function rollbackTransaccion(){
        if($this->conectar()->inTransaction()){
            $this->conectar()->rollBack();
        }
    }

    protected function obtenerUltimoId(){
        return $this->conectar()->lastInsertId();
    }

    /*----------  Funcion ejecutar consultas  ----------*/
    protected function ejecutarConsulta($consulta, $params = []){
        $sql = $this->conectar()->prepare($consulta);
        if(!empty($params)){
            $sql->execute($params);
        }else{
            $sql->execute();
        }
        return $sql;
    }

    /*----------  Funcion limpiar cadenas  ----------*/
    public function limpiarCadena($cadena){

        $palabras = [
            '<script>','</script>','<script src','<script type=',
            'SELECT * FROM','SELECT ',' SELECT ','DELETE FROM','INSERT INTO',
            'DROP TABLE','DROP DATABASE','TRUNCATE TABLE','SHOW TABLES',
            'SHOW DATABASES','<?php','?>','--','^','<','>','==','=',
            ';','::'
        ];

        $cadena = trim($cadena);
        $cadena = stripslashes($cadena);

        foreach($palabras as $palabra){
            $cadena = str_ireplace($palabra, "", $cadena);
        }

        $cadena = trim($cadena);
        $cadena = stripslashes($cadena);

        return $cadena;
    }

    /*---------- Funcion verificar datos (expresion regular) ----------*/
    protected function verificarDatos($filtro,$cadena){
        if(preg_match("/^".$filtro."$/", $cadena)){
            return false;
        }else{
            return true;
        }
    }

    /*----------  Helper para tipo PDO  ----------*/
    private function _pdoParamType($valor){
        if(is_int($valor)) return PDO::PARAM_INT;
        if(is_bool($valor)) return PDO::PARAM_BOOL;
        if($valor === null) return PDO::PARAM_NULL;
        return PDO::PARAM_STR;
    }

    /*----------  Funcion para ejecutar una consulta INSERT preparada  ----------*/
    protected function guardarDatos($tabla,$datos){

        $query = "INSERT INTO $tabla (";

        $C = 0;
        foreach ($datos as $clave){
            if($C>=1){ $query .= ","; }
            $query .= $clave["campo_nombre"];
            $C++;
        }

        $query .= ") VALUES(";

        $C = 0;
        foreach ($datos as $clave){
            if($C>=1){ $query .= ","; }
            $query .= $clave["campo_marcador"];
            $C++;
        }

        $query .= ")";

        $sql = $this->conectar()->prepare($query);

        foreach ($datos as $clave){
            $marker = $clave["campo_marcador"];
            $value  = $clave["campo_valor"];
            $sql->bindValue($marker, $value, $this->_pdoParamType($value));
        }

        $sql->execute();

        return $sql;
    }

    /*---------- Funcion seleccionar datos ----------*/
    public function seleccionarDatos($tipo,$tabla,$campo,$id){
        $tipo = $this->limpiarCadena($tipo);
        $tabla = $this->limpiarCadena($tabla);
        $campo = $this->limpiarCadena($campo);
        $id = $this->limpiarCadena($id);

        if($tipo == "Unico"){
            $sql = $this->conectar()->prepare("SELECT * FROM $tabla WHERE $campo=:ID");
            $sql->bindValue(":ID", $id, $this->_pdoParamType($id));
        }elseif($tipo == "Normal"){
            $sql = $this->conectar()->prepare("SELECT $campo FROM $tabla");
        }else{
            // por defecto seleccionar todo
            $sql = $this->conectar()->prepare("SELECT * FROM $tabla");
        }
        $sql->execute();

        return $sql;
    }

    /*----------  Funcion para ejecutar una consulta UPDATE preparada  ----------*/
    protected function actualizarDatos($tabla,$datos,$condicion){

        $query = "UPDATE $tabla SET ";

        $C = 0;
        foreach ($datos as $clave){
            if($C>=1){ $query .= ","; }
            $query .= $clave["campo_nombre"]."=".$clave["campo_marcador"];
            $C++;
        }

        $query .= " WHERE ".$condicion["condicion_campo"]."=".$condicion["condicion_marcador"];

        $sql = $this->conectar()->prepare($query);

        foreach ($datos as $clave){
            $sql->bindValue($clave["campo_marcador"], $clave["campo_valor"], $this->_pdoParamType($clave["campo_valor"]));
        }

        $sql->bindValue($condicion["condicion_marcador"], $condicion["condicion_valor"], $this->_pdoParamType($condicion["condicion_valor"]));

        $sql->execute();

        return $sql;
    }

    /*---------- Funcion eliminar registro ----------*/
    protected function eliminarRegistro($tabla,$campo,$id){
        $sql = $this->conectar()->prepare("DELETE FROM $tabla WHERE $campo=:id");
        $sql->bindValue(":id", $id, $this->_pdoParamType($id));
        $sql->execute();

        return $sql;
    }

    /*---------- Paginador de tablas ----------*/
    protected function paginadorTablas($pagina,$numeroPaginas,$url,$botones){
        $tabla = '<nav class="pagination is-centered is-rounded" role="navigation" aria-label="pagination">';

        if($pagina<=1){
            $tabla.='
            <a class="pagination-previous is-disabled" disabled >Anterior</a>
            <ul class="pagination-list">
            ';
        }else{
            $tabla.='
            <a class="pagination-previous" href="'.$url.($pagina-1).'/">Anterior</a>
            <ul class="pagination-list">
                <li><a class="pagination-link" href="'.$url.'1/">1</a></li>
                <li><span class="pagination-ellipsis">&hellip;</span></li>
            ';
        }

        $ci=0;
        for($i=$pagina; $i<=$numeroPaginas; $i++){
            if($ci>=$botones){
                break;
            }

            if($pagina==$i){
                $tabla.='<li><a class="pagination-link is-current" href="'.$url.$i.'/">'.$i.'</a></li>';
            }else{
                $tabla.='<li><a class="pagination-link" href="'.$url.$i.'/">'.$i.'</a></li>';
            }

            $ci++;
        }

        if($pagina==$numeroPaginas){
            $tabla.='
            </ul>
            <a class="pagination-next is-disabled" disabled >Siguiente</a>
            ';
        }else{
            $tabla.='
                <li><span class="pagination-ellipsis">&hellip;</span></li>
                <li><a class="pagination-link" href="'.$url.$numeroPaginas.'/">'.$numeroPaginas.'</a></li>
            </ul>
            <a class="pagination-next" href="'.$url.($pagina+1).'/">Siguiente</a>
            ';
        }

        $tabla.='</nav>';
        return $tabla;
    }

}
?>