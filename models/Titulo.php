
<?php

require_once __DIR__ . "/../config/database.php";

class Titulo
{
    private PDO $connection;

    public function __construct()
    {
        $database = new Database();
        $this->connection = $database->getConnection();
    }

    public function getAll(): array
    {
        $sql = "SELECT titulos.*, publicadores.nombre_pub
                FROM titulos
                INNER JOIN publicadores
                ON titulos.id_pub = publicadores.id_pub
                ORDER BY titulos.id_titulo";

        $query = $this->connection->prepare($sql);
        $query->execute();

        return $query->fetchAll();
    }

    public function getById(string $id): array|false
    {
        $sql = "SELECT * FROM titulos WHERE id_titulo = :id";

        $query = $this->connection->prepare($sql);
        $query->execute(["id" => $id]);

        return $query->fetch();
    }

    public function getPublicadores(): array
    {
        $sql = "SELECT * FROM publicadores ORDER BY nombre_pub";

        $query = $this->connection->prepare($sql);
        $query->execute();

        return $query->fetchAll();
    }

    public function create(array $datos): bool
    {
        $sql = "INSERT INTO titulos
                (id_titulo, titulo, tipo, id_pub, precio, avance,
                total_ventas, notas, fecha_pub, contrato)
                VALUES
                (:id_titulo, :titulo, :tipo, :id_pub, :precio, :avance,
                :total_ventas, :notas, :fecha_pub, :contrato)";

        $query = $this->connection->prepare($sql);

        return $query->execute($datos);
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

        $query = $this->connection->prepare($sql);

        $datos["id"] = $id;

        return $query->execute($datos);
    }

    public function delete(string $id): bool
    {
        $sql = "DELETE FROM titulos WHERE id_titulo = :id";

        $query = $this->connection->prepare($sql);
        $query->execute(["id" => $id]);

        return $query->rowCount() > 0;
    }
}
