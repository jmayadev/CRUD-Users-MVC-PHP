<?php

declare(strict_types=1);

require_once __DIR__ . "/../models/HorarioModel.php";

/**
 * Controlador para gestionar el registro y visualización de horarios (entradas/salidas).
 */
class HorarioController
{
    private readonly HorarioModel $horarioModel;

    /**
     * Constructor del controlador que inicializa el modelo de horarios.
     */
    public function __construct()
    {
        $this->horarioModel = new HorarioModel();
    }

    /**
     * Muestra la vista de gestión horaria con los registros correspondientes al usuario o a todos los usuarios si es admin.
     * 
     * @throws Exception Si ocurre un error al obtener los registros de horario.
     */
    public function gestionHoraria(): void
    {
        try {
            if ($_SESSION['user']['rol'] === 'admin') {
                $data = $this->horarioModel->listarRegistrosHorarios();
            } else {
                $data = $this->horarioModel->listarRegistrosHorariosPorUsuario($_SESSION['user_id']);
            }
        } catch (PDOException $e) {
            // error al consultar la base de datos, mostramos mensaje de error en la vista
            $data = [];
            $errorMsg = 'Error al obtener registros: ' . $e->getMessage();
        }
        require_once(__DIR__ . "/../views/gestionHoraria.php");
    }

    /**
     * Muestra el formulario para crear un nuevo registro horario y procesa el envío.
     *
     * GET  -> carga la vista.
     * POST -> guarda la entrada o salida y redirige a gestión horaria.
     */
    public function crearRegistro(): void
    {
        $userId = (int)($_SESSION['user_id'] ?? 0);

        // obtener el registro de hoy para decidir qué opciones mostrar
        $registroHoy = $this->horarioModel->obtenerRegistroDelDia($userId);

        // si ya hay entrada y salida registradas, no hay nada que hacer
        if ($registroHoy && $registroHoy['time_in'] !== null && $registroHoy['time_out'] !== null) {
            header("Location: " . URLSITE . "index.php?m=gestionHoraria");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn'])) {
            $tipo = $_POST['tipo'] ?? '';
            $observaciones = trim($_POST['observaciones'] ?? '');

            try {
                $this->horarioModel->guardarRegistroHorario($userId, $tipo, $observaciones);
            } catch (InvalidArgumentException $e) {
                // tipo inválido, simplemente redirigimos de nuevo
            }

            header("Location: " . URLSITE . "index.php?m=gestionHoraria");
            exit;
        }

        // mostrar formulario; el view podrá leer $registroHoy para ajustar los radios
        require_once(__DIR__ . "/../views/crearRegistro.php");
    }
}
