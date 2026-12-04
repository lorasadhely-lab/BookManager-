<?php

class Titulo
{
    private PDO $conexion;

    public function __construct(PDO $conexion)
    {
        $this->conexion = $conexion;
    }

    public function getAll(): array
    {
        $sql = "SELECT t.*, p.nombre_pub
                FROM titulos t
                LEFT JOIN publicadores p
                ON t.id_pub = p.id_pub
                ORDER BY t.titulo ASC";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getById(string $id)
    {
        $sql = "SELECT * FROM titulos
                WHERE id_titulo = :id";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    public function getPublicadores(): array
    {
        $sql = "SELECT * FROM publicadores
                ORDER BY nombre_pub ASC";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function create(array $datos): bool
    {
        $sql = "INSERT INTO titulos
                (id_titulo, titulo, tipo, id_pub,
                precio, avance, total_ventas,
                notas, fecha_pub, contrato)
                VALUES
                (:id_titulo, :titulo, :tipo, :id_pub,
                :precio, :avance, :total_ventas,
                :notas, :fecha_pub, :contrato)";

        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute($datos);
    }

    public function update(string $id, array $datos): bool
    {
        $sql = "UPDATE titulos SET
                titulo = :titulo,
                tipo = :tipo,
                id_pub = :id_pub,
                precio = :precio,
                avance = :avance,
                total_ventas = :total_ventas,
                notas = :notas,
                fecha_pub = :fecha_pub,
                contrato = :contrato
                WHERE id_titulo = :id";

        unset($datos['id_titulo']);
        $datos['id'] = $id;

        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute($datos);
    }

    public function delete(string $id): bool
    {
        $sql = "DELETE FROM titulos
                WHERE id_titulo = :id";

        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute(['id' => $id]);
    }
} 