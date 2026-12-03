
<?php

class Titulo
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Obtener todos los títulos junto con su publicador
    public function getAll(): array
    {
        $sql = "SELECT t.*, p.nombre_pub
                FROM titulos t
                LEFT JOIN publicadores p ON t.id_pub = p.id_pub
                ORDER BY t.titulo ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Buscar un título por su ID
    public function getById(string $id): array|false
    {
        $sql = "SELECT * FROM titulos WHERE id_titulo = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    // Registrar un título
    public function create(array $datos): bool
    {
        $sql = "INSERT INTO titulos
                (id_titulo, titulo, tipo, id_pub, precio, avance,
                 total_ventas, notas, fecha_pub, contrato)
                VALUES
                (:id, :titulo, :tipo, :publicador, :precio, :avance,
                 :ventas, :notas, :fecha, :contrato)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $datos['id_titulo'],
            'titulo' => $datos['titulo'],
            'tipo' => $datos['tipo'],
            'publicador' => $datos['id_pub'],
            'precio' => $datos['precio'],
            'avance' => $datos['avance'],
            'ventas' => $datos['total_ventas'],
            'notas' => $datos['notas'],
            'fecha' => $datos['fecha_pub'],
            'contrato' => $datos['contrato']
        ]);
    }

    // Actualizar un título
    public function update(string $id, array $datos): bool
    {
        $sql = "UPDATE titulos SET
                titulo = :titulo,
                tipo = :tipo,
                id_pub = :publicador,
                precio = :precio,
                avance = :avance,
                total_ventas = :ventas,
                notas = :notas,
                fecha_pub = :fecha,
                contrato = :contrato
                WHERE id_titulo = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'titulo' => $datos['titulo'],
            'tipo' => $datos['tipo'],
            'publicador' => $datos['id_pub'],
            'precio' => $datos['precio'],
            'avance' => $datos['avance'],
            'ventas' => $datos['total_ventas'],
            'notas' => $datos['notas'],
            'fecha' => $datos['fecha_pub'],
            'contrato' => $datos['contrato']
        ]);
    }

    // Eliminar un título
    public function delete(string $id): bool
    {
        $sql = "DELETE FROM titulos WHERE id_titulo = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    // Obtener los publicadores para los formularios
    public function getPublicadores(): array
    {
        $sql = "SELECT * FROM publicadores ORDER BY nombre_pub ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

// Verificar si un publicador existe
     public function publicadorExiste(string $id): bool
    {
        $sql = "SELECT COUNT(*) FROM publicadores WHERE id_pub = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return (int) $stmt->fetchColumn() > 0;
    }
}