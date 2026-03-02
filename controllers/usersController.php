<?php

declare(strict_types=1);

require_once __DIR__ . "/../models/UsersModel.php";

/**
 * Controlador para gestionar las operaciones relacionadas con los usuarios.
 */
class UsersController
{
    private readonly UsersModel $userModel;

    /**
     * Constructor del controlador que inicializa el modelo de usuarios.
     */
    public function __construct()
    {
        $this->userModel = new UsersModel();
    }

    /**
     * Muestra la vista principal del sitio.
     */
    public function index(): void
    {
        require_once(__DIR__ . "/../views/index.php");
    }

    /**
     * Lista todos los usuarios y muestra la vista correspondiente.
     */
    public function users(): void
    {
        $data = $this->userModel->listar();
        require_once(__DIR__ . "/../views/users.php");
    }

    /**
     * Muestra la vista de creación de un nuevo usuario.
     */
    public function nuevoUser(): void
    {
        require_once(__DIR__ . "/../views/crearUser.php");
    }

    /**
     * Procesa la creación de un nuevo usuario a partir de los datos del formulario.
     */
    public function crear(): void
    {
        if (isset($_POST['btn'])) {
            $name = trim($_POST['name']);
            $surname = trim($_POST['surname']);
            $username = trim($_POST['username']);
            $pass = trim($_POST['pass']);
            $rol = trim($_POST['rol']);

            if ($name === '' || $surname === '' || $username === '' || $pass === '' || $rol === '') {
                header("Location: " . URLSITE . "index.php?m=nuevoUser");
                exit;
            }

            $data = [
                'name' => $name,
                'surname' => $surname,
                'username' => $username,
                'pass' => password_hash($pass, PASSWORD_DEFAULT),
                'rol' => $rol
            ];

            $this->userModel->insertar("Users", $data);
            header("Location: " . URLSITE . "index.php?m=users");
            exit;
        }
    }

    /**
     * Muestra la vista de edición de un usuario específico.
     */
    public function editar(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id === null || $id === false) {
            header("Location: " . URLSITE . "index.php?m=users");
            exit;
        }
        $data = $this->userModel->obtenerPorId("Users", "id = ?", [$id]);
        if ($data === null) {
            header("Location: " . URLSITE . "index.php?m=users");
            exit;
        }
        require_once(__DIR__ . "/../views/editarUser.php");
    }

    /**
     * Procesa la actualización de un usuario a partir de los datos del formulario.
     */
    public function guardar(): void
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($id === null || $id === false) {
            header("Location: " . URLSITE . "index.php?m=users");
            exit;
        }
        $name = trim($_POST['name']);
        $surname = trim($_POST['surname']);
        $username = trim($_POST['username']);
        $pass = trim($_POST['pass']);
        $rol = trim($_POST['rol']);

        if ($name === '' || $surname === '' || $username === '' || $rol === '') {
            header("Location: " . URLSITE . "index.php?m=editar&id=" . $id);
            exit;
        }

        $data = match (true) {
            $pass !== '' => [
                'name' => $name,
                'surname' => $surname,
                'username' => $username,
                'pass' => password_hash($pass, PASSWORD_DEFAULT),
                'rol' => $rol
            ],
            default     => [
                'name' => $name,
                'surname' => $surname,
                'username' => $username,
                'rol' => $rol
            ]
        };

        $this->userModel->actualizar("Users", $data, $id);
        header("Location: " . URLSITE . "index.php?m=users");
        exit;
    }

    /**
     * Elimina un usuario específico a partir de su ID.
     */
    public function eliminar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if ($id !== null && $id !== false) {
                $this->userModel->eliminar("Users", "id = ?", [$id]);
            }
        }
        header("Location: " . URLSITE . "index.php?m=users");
        exit;
    }
}
