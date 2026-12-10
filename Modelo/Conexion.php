<?php
class Conexion
{
    // Refactorización (Actividad 6): modos de resultado con nombre, en vez de los números 0, 1 y 2.
    const SIN_RESULTADO = 0;
    const UN_REGISTRO = 1;
    const TODOS = 2;

    private $host;
    private $db;
    private $user;
    private $pass;
    private $dns;
    private $sql;
    private $conexion;
    private $resultado;
    private $resultadoAll;
    private $filasAfectadas;
    private $dato;

    // HU-01: los datos de conexión se leen de Modelo/config.local.php,
    // que cada integrante crea en su equipo y que el .gitignore no deja subir.
    public function __construct()
    {
        $archivo = __DIR__ . '/config.local.php';
        if (!file_exists($archivo)) {
            throw new \RuntimeException(
                'Falta Modelo/config.local.php. Copie Modelo/config.ejemplo.php con ese nombre y ponga sus datos de conexión.'
            );
        }
        $cfg = require $archivo;
        $this->host = $cfg['host'];
        $this->db   = $cfg['db'];
        $this->user = $cfg['user'];
        $this->pass = $cfg['pass'];
    }

    public function abrir()
    {
        $this->dns = "mysql:host=$this->host;dbname=$this->db;";
        try{
            $this->conexion = new PDO($this->dns, $this->user,$this->pass);
            $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_SILENT);
            return $this->conexion;
        }
        catch (\PDOException $e) {
            throw new \PDOException($e->getMessage(), (int)$e->getCode());
        }
    }
    
    public function cerrar()
    {
        $this->conexion= null;
    }
    public function consulta($sql,$opcion)
    {
        $this->sql=$sql;
        try {
            
            $this->sql->execute();
            if($opcion==1){
                $this->resultado=$this->sql->fetch(PDO::FETCH_ASSOC);
            }elseif($opcion==2){
                $this->resultadoAll = $this->sql->fetchAll(PDO::FETCH_ASSOC);
            }
            $this->filasAfectadas = $this->sql->rowCount();
            $this->dato = $this->conexion->lastInsertId();
        
        }
        catch(\PDOException $e){
            // Corrección: antes se lanzaba "new \PDO(...)", que no es una excepción.
            throw new \PDOException($e->getMessage(),(int)$e->getCode());
        }
        
    }
    /**
     * Refactorización (Actividad 6): reúne en un solo método los pasos que
     * cada gestor repetía: abrir la conexión, preparar la consulta, enlazar
     * los parámetros, ejecutarla, leer el resultado y cerrar la conexión.
     *
     * @param string $consulta   SQL con parámetros con nombre (:nombre).
     * @param array  $parametros Valores de los parámetros, por ejemplo [':id' => 5].
     * @param int    $modo       SIN_RESULTADO (filas afectadas), UN_REGISTRO o TODOS.
     */
    public function ejecutar($consulta, array $parametros = [], $modo = self::SIN_RESULTADO)
    {
        $enlace = $this->abrir();
        try {
            $sql = $enlace->prepare($consulta);
            foreach ($parametros as $nombre => $valor) {
                $sql->bindValue($nombre, $valor, $this->tipoParametro($valor));
            }
            $this->consulta($sql, $modo);

            if ($modo === self::UN_REGISTRO) {
                return $this->resultado;
            }
            if ($modo === self::TODOS) {
                return $this->resultadoAll;
            }
            return $this->filasAfectadas;
        } finally {
            $this->cerrar();
        }
    }

    private function tipoParametro($valor)
    {
        if (is_int($valor)) {
            return PDO::PARAM_INT;
        }
        if (is_null($valor)) {
            return PDO::PARAM_NULL;
        }
        return PDO::PARAM_STR;
    }

    public function obtenerResultado()
    {
        return $this->resultado;
    }
    public function obtenerResultadoAll()
    {
        return $this->resultadoAll;
    }
    public function obtenerFilasAfectadas()
    {
        return $this->filasAfectadas;
    }
    public function obtenerDato()
    {
        return $this->dato;
    }
    public function getConexion()
    {
        return $this->conexion;
    }
}
?>