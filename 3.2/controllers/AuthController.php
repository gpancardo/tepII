<?php

class AuthController {
    public function showLogin() {
        require_once 'views/auth/login_view.php';
    }

    public function showRegister() {
        require_once 'views/auth/register_view.php';
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->showLogin();
            return;
        }

        $csrf_token = $_POST['csrf_token'] ?? '';
        if (!User::validateCSRFToken($csrf_token)) {
            $_SESSION['error'] = "Solicitud no válida.";
            header('Location: index.php?action=login');
            exit;
        }

        $email = User::sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $_SESSION['error'] = "Todos los campos son obligatorios.";
            header('Location: index.php?action=login');
            exit;
        }

        $user = Database::findUserByEmail($email);
        if (!$user || !User::verifyPassword($password, $user['password_hash'])) {
            $_SESSION['error'] = "Credenciales incorrectas.";
            header('Location: index.php?action=login');
            exit;
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        header('Location: index.php?action=dashboard');
        exit;
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->showRegister();
            return;
        }

        $csrf_token = $_POST['csrf_token'] ?? '';
        if (!User::validateCSRFToken($csrf_token)) {
            $_SESSION['error'] = "Solicitud no válida.";
            header('Location: index.php?action=register');
            exit;
        }

        $name = User::sanitize($_POST['name'] ?? '');
        $email = User::sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
            $_SESSION['error'] = "Todos los campos son obligatorios.";
            header('Location: index.php?action=register');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = "Email inválido.";
            header('Location: index.php?action=register');
            exit;
        }

        if (Database::findUserByEmail($email)) {
            $_SESSION['error'] = "El email ya está registrado.";
            header('Location: index.php?action=register');
            exit;
        }

        if ($password !== $confirm_password) {
            $_SESSION['error'] = "Las contraseñas no coinciden.";
            header('Location: index.php?action=register');
            exit;
        }

        if (!User::validatePassword($password)) {
            $_SESSION['error'] = "La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula y un número.";
            header('Location: index.php?action=register');
            exit;
        }

        $hashedPassword = User::hashPassword($password);
        $newUser = [
            'name' => $name,
            'email' => $email,
            'password_hash' => $hashedPassword,
            'role' => 'user'
        ];

        Database::addUser($newUser);

        $_SESSION['success'] = "Registro exitoso. Ahora puedes iniciar sesión.";
        header('Location: index.php?action=login');
        exit;
    }

    public function logout() {
        session_destroy();
        session_start();
        $_SESSION['success'] = "Sesión cerrada correctamente.";
        header('Location: index.php?action=login');
        exit;
    }
}