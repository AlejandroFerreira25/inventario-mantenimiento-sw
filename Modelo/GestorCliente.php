<?php
class GestorCliente
{
    public function agregarCliente(Cliente $cliente)
    {
        $conexion = new Conexion();
        return $conexion->ejecutar(
            "INSERT INTO clientes VALUES (NULL, :nombre, :telefono, :direccion)",
            [
                ':nombre'    => $cliente->obtenerNombre(),
                ':telefono'  => $cliente->obtenerTelefono(),
                ':direccion' => $cliente->obtenerDireccion(),
            ]
        );
    }

    public function listarClientes()
    {
        $conexion = new Conexion();
        return $conexion->ejecutar("SELECT * FROM clientes;", [], Conexion::TODOS);
    }

    public function editarClientes($id, $nuevoNombre, $nuevoTelefono, $nuevaDireccion)
    {
        $conexion = new Conexion();
        return $conexion->ejecutar(
            "UPDATE clientes SET cli_nombre = :nuevoNombre, cli_telefono = :nuevoTelefono, cli_direccion = :nuevaDireccion WHERE cli_id = :id",
            [
                ':id'             => $id,
                ':nuevoNombre'    => $nuevoNombre,
                ':nuevoTelefono'  => $nuevoTelefono,
                ':nuevaDireccion' => $nuevaDireccion,
            ]
        );
    }
}
