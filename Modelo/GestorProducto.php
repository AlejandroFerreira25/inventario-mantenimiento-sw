<?php
class GestorProducto
{
    public function agregarProducto(Producto $producto)
    {
        $conexion = new Conexion();
        return $conexion->ejecutar(
            "INSERT INTO productos VALUES (:produid, :nombreprod, :medidaprod, :tentprod, :tsalprod);",
            [
                ':produid'    => $producto->obtenerIDproducto(),
                ':nombreprod' => $producto->obtenerNombreprod(),
                ':medidaprod' => $producto->obtenerUnidadmedida(),
                ':tentprod'   => $producto->obtenerTotalentradas(),
                ':tsalprod'   => $producto->obtenerTotalsalidas(),
            ]
        );
    }

    public function obtenerDatosProductos()
    {
        $conexion = new Conexion();
        return $conexion->ejecutar("SELECT * FROM productos;", [], Conexion::TODOS);
    }

    public function actualizarProductos($prod_id, $prod_nombre, $prod_medida)
    {
        $conexion = new Conexion();
        return $conexion->ejecutar(
            "UPDATE productos SET prod_nombre = :nombre, prod_unidad_medida = :unidadmed WHERE prod_id = :id",
            [':id' => $prod_id, ':nombre' => $prod_nombre, ':unidadmed' => $prod_medida]
        );
    }
}
