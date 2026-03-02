<?php

declare(strict_types=1);

require_once __DIR__ . "/../config.php";

/**
 * Modelo para gestionar los registros de horario (entradas/salidas) en la tabla signing.
 */
class HorarioModel
{
    private readonly PDO $db;

    /**
     * Constructor del modelo que establece la conexión a la base de datos utilizando PDO.
     *
     * @throws RuntimeException Si ocurre un error al conectar con la base de datos.
     */
    public function __construct()
    {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $this->db = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]);
        } catch (PDOException $e) {
            throw new RuntimeException("Error de conexión a la base de datos: " . $e->getMessage(), 0, $e);
        }
    }

    /**
     * Lista todos los registros de horario.
     *
     * @return array<int, array<string, mixed>> Array de registros de horario.
     */
    public function listarRegistrosHorarios(): array
    {
        $stmt = $this->db->query(
            "SELECT u.id, u.username,
                    h.date AS fecha,
                    h.time_in AS hora_entrada,
                    h.time_out AS hora_salida,
                    h.total_time AS tiempo_trabajado,
                    h.observaciones
             FROM Users u
             INNER JOIN signing h ON u.id = h.id_user
             ORDER BY h.date DESC"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Lista los registros de horario de un usuario específico.
     *
     * @param int $userId ID del usuario.
     * @return array<int, array<string, mixed>> Array de registros de horario del usuario.
     */
    public function listarRegistrosHorariosPorUsuario(int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT u.id, u.username,
                    h.date AS fecha,
                    h.time_in AS hora_entrada,
                    h.time_out AS hora_salida,
                    h.total_time AS tiempo_trabajado,
                    h.observaciones
             FROM Users u
             INNER JOIN signing h ON u.id = h.id_user
             WHERE u.id = ?
             ORDER BY h.date DESC"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Guarda un registro de horario (entrada o salida).
     *
     * Si se trata de una entrada se inserta una nueva fila. Para una salida
     * se actualiza el registro existente del día actual.
     *
     * @param int $userId ID del usuario.
     * @param string $tipo 'entrada' o 'salida'.
     * @param string|null $observaciones Texto libre.
     * @return bool True si la operación tuvo éxito.
     * @throws InvalidArgumentException Si el tipo no es válido.
     */
    public function guardarRegistroHorario(int $userId, string $tipo, ?string $observaciones): bool
    {
        $ahora = date('Y-m-d H:i:s');
        $fechaHoy = date('Y-m-d');
        if ($tipo === 'entrada') {
            $sql = "INSERT INTO signing (id_user, date, time_in, observaciones) VALUES (?, ?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$userId, $ahora, $ahora, $observaciones]);
        }

        if ($tipo === 'salida') {
            $sql = "UPDATE signing SET time_out = ?, observaciones = ?,
                    total_time = TIMEDIFF(?, time_in)
                    WHERE id_user = ? AND DATE(date) = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$ahora, $observaciones, $ahora, $userId, $fechaHoy]);
        }

        throw new InvalidArgumentException('Tipo de registro no válido');
    }

    /**
     * Obtiene el registro de horario del día actual para un usuario.
     *
     * @param int $userId
     * @return array<string,mixed>|null
     */
    public function obtenerRegistroDelDia(int $userId): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM signing WHERE id_user = ? AND DATE(date) = ?"
        );
        $stmt->execute([$userId, date('Y-m-d')]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }
}
