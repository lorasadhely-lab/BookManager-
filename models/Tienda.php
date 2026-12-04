<?php

class Tienda
{
    private PDO $conexion;

    public function __construct(PDO $conexion)
    {
        $this->conexion = $conexion;
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM tiendas
                ORDER BY nombre_tienda ASC";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getById(string $id)
    {
        $sql = "SELECT * FROM tiendas
                WHERE id_tienda = :id";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    public function create(array $datos): bool
    {
        $sql = "INSERT INTO tiendas
                (id_tienda, nombre_tienda,
                direcc_tienda, ciudad, estado,
                pais, cod_postal, terminos)
                VALUES
                (:id_tienda, :nombre_tienda,
                :direcc_tienda, :ciudad, :estado,
                :pais, :cod_postal, :terminos)";

        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute($datos);
    }

    public function update(string $id, array $datos): bool
    {
        $sql = "UPDATE tiendas SET
                nombre_tienda = :nombre_tienda,
                direcc_tienda = :direcc_tienda,
                ciudad = :ciudad,
                estado = :estado,
                pais = :pais,
                cod_postal = :cod_postal,
                terminos = :terminos
                WHERE id_tienda = :id";

        $datos['id'] = $id;

        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute($datos);
    }

    public function delete(string $id): bool
    {
        $sql = "DELETE FROM tiendas
                WHERE id_tienda = :id";

        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute(['id' => $id]);
    }
}