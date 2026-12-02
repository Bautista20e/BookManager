
<?php

require_once __DIR__ . "/../config/database.php";

class Tienda
{
    private PDO $connection;

    private string $id_tienda = "";
    private string $nombre_tienda = "";
    private string $direcc_tienda = "";
    private string $ciudad = "";
    private string $estado = "";
    private string $pais = "";
    private string $cod_postal = "";
    private string $terminos = "";

    public function __construct()
    {
        $database = new Database();
        $this->connection = $database->getConnection();
    }

    // Obtener todas las tiendas
    public function getAll(): array
    {
        $sql = "SELECT * FROM tiendas ORDER BY id_tienda";
        $query = $this->connection->prepare($sql);
        $query->execute();

        return $query->fetchAll();
    }

    // Obtener una tienda por su ID
    public function getById(string $id): array|false
    {
        $sql = "SELECT * FROM tiendas WHERE id_tienda = :id";
        $query = $this->connection->prepare($sql);
        $query->execute(["id" => $id]);

        return $query->fetch();
    }

    // Registrar una tienda
    public function create(array $datos): bool
    {
        $sql = "INSERT INTO tiendas
                (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
                VALUES
                (:id_tienda, :nombre_tienda, :direcc_tienda, :ciudad, :estado, :pais, :cod_postal, :terminos)";

        $query = $this->connection->prepare($sql);

        return $query->execute($datos);
    }

    // Actualizar una tienda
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

        $query = $this->connection->prepare($sql);

        $datos["id"] = $id;

        return $query->execute($datos);
    }

    // Eliminar una tienda
    public function delete(string $id): bool
    {
        $sql = "DELETE FROM tiendas WHERE id_tienda = :id";
        $query = $this->connection->prepare($sql);
        $query->execute(["id" => $id]);

        return $query->rowCount() > 0;
    }
}
