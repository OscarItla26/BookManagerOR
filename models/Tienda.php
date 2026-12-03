
<?php

class Tienda
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Obtener todas las tiendas
    public function getAll(): array
    {
        $sql = "SELECT * FROM tiendas ORDER BY nombre_tienda ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Buscar una tienda por su ID
    public function getById(string $id): array|false
    {
        $sql = "SELECT * FROM tiendas WHERE id_tienda = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    // Registrar una tienda
    public function create(array $datos): bool
    {
        $sql = "INSERT INTO tiendas
                (id_tienda, nombre_tienda, direcc_tienda, ciudad,
                 estado, pais, cod_postal, terminos)
                VALUES
                (:id, :nombre, :direccion, :ciudad,
                 :estado, :pais, :codigo, :terminos)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $datos['id_tienda'],
            'nombre' => $datos['nombre_tienda'],
            'direccion' => $datos['direcc_tienda'],
            'ciudad' => $datos['ciudad'],
            'estado' => $datos['estado'],
            'pais' => $datos['pais'],
            'codigo' => $datos['cod_postal'],
            'terminos' => $datos['terminos']
        ]);
    }

    // Actualizar una tienda
    public function update(string $id, array $datos): bool
    {
        $sql = "UPDATE tiendas SET
                nombre_tienda = :nombre,
                direcc_tienda = :direccion,
                ciudad = :ciudad,
                estado = :estado,
                pais = :pais,
                cod_postal = :codigo,
                terminos = :terminos
                WHERE id_tienda = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'nombre' => $datos['nombre_tienda'],
            'direccion' => $datos['direcc_tienda'],
            'ciudad' => $datos['ciudad'],
            'estado' => $datos['estado'],
            'pais' => $datos['pais'],
            'codigo' => $datos['cod_postal'],
            'terminos' => $datos['terminos']
        ]);
    }

    // Eliminar una tienda
    public function delete(string $id): bool
    {
        $sql = "DELETE FROM tiendas WHERE id_tienda = :id";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute(['id' => $id]);
    }
}
