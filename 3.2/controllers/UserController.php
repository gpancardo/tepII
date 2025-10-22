<?php

class UserController {
    private function checkAuth() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }
    }

    public function dashboard() {
        $this->checkAuth();
        $user = Database::findUserByEmail($_SESSION['user_id']);
        require_once 'views/user/dashboard_view.php';
    }

    public function profile() {
        $this->checkAuth();
        $user = Database::findUserByEmail($_SESSION['user_id']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf_token = $_POST['csrf_token'] ?? '';
            if (!User::validateCSRFToken($csrf_token)) {
                $_SESSION['error'] = "Solicitud no válida.";
                header('Location: index.php?action=profile');
                exit;
            }

            $name = User::sanitize($_POST['name'] ?? '');
            $email = User::sanitize($_POST['email'] ?? '');
            $current_email = $_SESSION['user_id'];

            if (empty($name) || empty($email)) {
                $_SESSION['error'] = "Nombre y email son obligatorios.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['error'] = "Email inválido.";
            } elseif ($email !== $current_email && Database::findUserByEmail($email)) {
                $_SESSION['error'] = "Otro usuario ya tiene ese email.";
            } else {
                Database::updateUser($current_email, ['name' => $name, 'email' => $email]);
                $_SESSION['user_id'] = $email;
                $_SESSION['success'] = "Perfil actualizado.";
                header('Location: index.php?action=profile');
                exit;
            }
        }

        $user = Database::findUserByEmail($_SESSION['user_id']);
        require_once 'views/user/profile_view.php';
    }

    public function changePassword() {
        $this->checkAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método no permitido');
        }

        $csrf_token = $_POST['csrf_token'] ?? '';
        if (!User::validateCSRFToken($csrf_token)) {
            $_SESSION['error'] = "Solicitud no válida.";
            header('Location: index.php?action=profile');
            exit;
        }

        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_new_password = $_POST['confirm_new_password'] ?? '';

        $user = Database::findUserByEmail($_SESSION['user_id']);
        if (!$user) {
            $_SESSION['error'] = "Usuario no encontrado.";
            header('Location: index.php?action=profile');
            exit;
        }

        if (!User::verifyPassword($current_password, $user['password_hash'])) {
            $_SESSION['error'] = "Contraseña actual incorrecta.";
        } elseif ($new_password !== $confirm_new_password) {
            $_SESSION['error'] = "Las nuevas contraseñas no coinciden.";
        } elseif (!User::validatePassword($new_password)) {
            $_SESSION['error'] = "La nueva contraseña no cumple los requisitos de seguridad.";
        } else {
            $new_hash = User::hashPassword($new_password);
            Database::updateUser($_SESSION['user_id'], ['password_hash' => $new_hash]);
            $_SESSION['success'] = "Contraseña actualizada.";
        }

        header('Location: index.php?action=profile');
        exit;
    }
}