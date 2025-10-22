<?php require_once 'views/shared/header_view.php'; ?>

<h2>Iniciar Sesión</h2>
<form method="POST" action="index.php?action=do_login">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(User::generateCSRFToken(), ENT_QUOTES, 'UTF-8') ?>">
    <label>Email: <input type="email" name="email" required></label><br><br>
    <label>Contraseña: <input type="password" name="password" required></label><br><br>
    <button type="submit">Iniciar Sesión</button>
</form>
<p>¿No tienes cuenta? <a href="index.php?action=register">Regístrate</a></p>

<?php require_once 'views/shared/footer_view.php'; ?>