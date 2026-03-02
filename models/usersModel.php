<?php

declare(strict_types=1);

require_once __DIR__ . "/../config.php";

/**
 * Modelo para gestionar las operaciones CRUD de usuarios en la base de datos.
 */
class UsersModel
{
    private const ALLOWED_TABLES = ['Users'];

    private const ALLOWED_COLUMNS = ['id', 'name', 'surname', 'username', 'pass', 'rol'];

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
     * Valida que el nombre de tabla esté en la whitelist.
     *
     * @param string $tabla Nombre de la tabla a validar.
     * @throws InvalidArgumentException Si la tabla no está permitida.
     */
    private function validarTabla(string $tabla): void
    {
        if (!in_array($tabla, self::ALLOWED_TABLES, true)) {
            throw new InvalidArgumentException("Tabla no permitida: $tabla");
        }
    }

    /**
     * Valida que los nombres de columna estén en la whitelist.
     *
     * @param array<string> $columnas Nombres de columnas a validar.
     * @throws InvalidArgumentException Si alguna columna no está permitida.
     */
    private function validarColumnas(array $columnas): void
    {
        foreach ($columnas as $columna) {
            if (!in_array($columna, self::ALLOWED_COLUMNS, true)) {
                throw new InvalidArgumentException("Columna no permitida: $columna");
            }
        }
    }

    /**
     * Lista todos los usuarios de la base de datos.
     *
     * @return array<int, array<string, mixed>> Array de usuarios.
     */
    public function listar(): array
    {
        $stmt = $this->db->query("SELECT id, name, surname, username, rol FROM Users");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Inserta un nuevo registro en la tabla especificada.
     *
     * @param string $tabla Nombre de la tabla donde se insertará el registro.
     * @param array<string, mixed> $data Datos a insertar (clave = columna, valor = dato).
     * @return bool True si la inserción fue exitosa.
     * @throws InvalidArgumentException Si la tabla o columnas no están permitidas.
     */
    public function insertar(string $tabla, array $data): bool
    {
        $this->validarTabla($tabla);
        $this->validarColumnas(array_keys($data));

        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO $tabla ($columns) VALUES ($placeholders)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(array_values($data));
    }

    /**
     * Actualiza un registro existente en la tabla especificada.
     *
     * @param string $tabla Nombre de la tabla donde se actualizará el registro.
     * @param array<string, mixed> $data Datos a actualizar (clave = columna, valor = dato).
     * @param int $id ID del registro a actualizar.
     * @return bool True si la actualización fue exitosa.
     * @throws InvalidArgumentException Si la tabla o columnas no están permitidas.
     */
    public function actualizar(string $tabla, array $data, int $id): bool
    {
        $this->validarTabla($tabla);
        $this->validarColumnas(array_keys($data));

        $campos = [];
        foreach ($data as $key => $value) {
            $campos[] = "$key = ?";
        }
        $setClause = implode(', ', $campos);
        $sql = "UPDATE $tabla SET $setClause WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $values = array_values($data);
        $values[] = $id;
        return $stmt->execute($values);
    }

    /**
     * Elimina un registro de la tabla especificada.
     *
     * @param string $tabla Nombre de la tabla.
     * @param string $condicion Condición WHERE (e.g. "id = ?").
     * @param array<int, mixed> $params Parámetros para la consulta preparada.
     * @return bool True si la eliminación fue exitosa.
     * @throws InvalidArgumentException Si la tabla no está permitida.
     */
    public function eliminar(string $tabla, string $condicion, array $params = []): bool
    {
        $this->validarTabla($tabla);

        $sql = "DELETE FROM $tabla WHERE $condicion";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Obtiene un registro específico por condición.
     *
     * @param string $tabla Nombre de la tabla.
     * @param string $condicion Condición WHERE (e.g. "id = ?").
     * @param array<int, mixed> $params Parámetros para la consulta preparada.
     * @return array<string, mixed>|null Datos del registro o null si no existe.
     * @throws InvalidArgumentException Si la tabla no está permitida.
     */
    public function obtenerPorId(string $tabla, string $condicion, array $params = []): ?array
    {
        $this->validarTabla($tabla);

        $sql = "SELECT id, name, surname, username, pass, rol FROM $tabla WHERE $condicion";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }
}
