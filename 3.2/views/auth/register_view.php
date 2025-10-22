<?php require_once 'views/shared/header_view.php'; ?>

<h2>Registro</h2>
<form method="POST" action="index.php?action=do_register">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(User::generateCSRFToken(), ENT_QUOTES, 'UTF-8') ?>">
    <label>Nombre: <input type="text" name="name" required></label><br><br>
    <label>Email: <input type="email" name="email" required></label><br><br>
    <label>Contraseña: <input type="password" name="password" required minlength="8"></label><br><br>
    <label>Confirmar Contraseña: <input type="password" name="confirm_password" required></label><br><br>
    <button type="submit">Registrarse</button>
</form>
<p>¿Ya tienes cuenta? <a href="index.php?action=login">Inicia sesión</a></p>

<?php require_once 'views/shared/footer_view.php'; ?>