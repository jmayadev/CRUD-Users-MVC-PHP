<?php

declare(strict_types=1);

require_once __DIR__ . "/../models/UsersModel.php";

/**
 * Controlador para gestionar el proceso de inicio de sesión y cierre de sesión.
 */
class LoginController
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
     * Muestra la vista de login o procesa el formulario de inicio de sesión si se ha enviado.
     * 
     * @return void
     */
    public function index(): void
    {
        if (isset($_POST['btn'])) {
            $this->login();
        } else {
            require_once(__DIR__ . "/../views/login.php");
        }
    }

    /**
     * Procesa el inicio de sesión verificando las credenciales del usuario y estableciendo la sesión si son válidas.
     * Soporta contraseñas almacenadas en texto plano y migrará automáticamente a hash si se detecta una contraseña en texto plano válida.
     * Si las credenciales son incorrectas, redirige de nuevo a la página de login.
     * 
     * @return void
     */
    public function login(): void
    {
        if (isset($_POST['btn'])) {
            $username = trim($_POST['username']);
            $pass = trim($_POST['pass']);

            if ($username === '' || $pass === '') {
                header("Location: " . URLSITE . "index.php?m=login");
                exit;
            }

            // Obtener usuario por username
            $data = $this->userModel->obtenerPorId("Users", "username = ?", [$username]);
            
            // Verificar contraseña (soporta hash y texto plano con auto-migración)
            $passwordValid = false;
            if ($data !== null) {
                if (password_verify($pass, $data['pass'])) {
                    $passwordValid = true;
                } elseif ($pass === $data['pass']) {
                    // Contraseña en texto plano: auto-migrar a hash
                    $passwordValid = true;
                    $hashedPass = password_hash($pass, PASSWORD_DEFAULT);
                    $this->userModel->actualizar("Users", ['pass' => $hashedPass], (int) $data['id']);
                }
            }

            if ($passwordValid) {
                $_SESSION['user_id'] = $data['id'];
                $_SESSION['user'] = [
                    'id' => $data['id'],
                    'name' => $data['name'],
                    'surname' => $data['surname'],
                    'username' => $data['username'],
                    'rol' => $data['rol']
                ];
                header("Location: " . URLSITE . "index.php?m=index");
                exit;
            } else {
                header("Location: " . URLSITE . "index.php?m=login");
                exit;
            }
        } else {
            header("Location: " . URLSITE . "index.php?m=login");
            exit;
        }
    }

    /**
     * Cierra la sesión del usuario actual y redirige al login.
     * 
     * @return void
     */
    public function logout(): void
    {
        session_destroy();
        header("Location: " . URLSITE . "index.php?m=login");
        exit;
    }
}
