<?php require_once 'views/shared/header_view.php'; ?>

<h2>Mi Perfil</h2>

<h3>Editar Datos</h3>
<form method="POST" action="index.php?action=profile">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(User::generateCSRFToken(), ENT_QUOTES, 'UTF-8') ?>">
    <label>Nombre: <input type="text" name="name" value="<?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?>" required></label><br><br>
    <label>Email: <input type="email" name="email" value="<?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>" required></label><br><br>
    <button type="submit">Actualizar Perfil</button>
</form>

<h3>Cambiar Contraseña</h3>
<form method="POST" action="index.php?action=change_password">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(User::generateCSRFToken(), ENT_QUOTES, 'UTF-8') ?>">
    <label>Contraseña Actual: <input type="password" name="current_password" required></label><br><br>
    <label>Nueva Contraseña: <input type="password" name="new_password" required minlength="8"></label><br><br>
    <label>Confirmar Nueva Contraseña: <input type="password" name="confirm_new_password" required></label><br><br>
    <button type="submit">Cambiar Contraseña</button>
</form>

<?php require_once 'views/shared/footer_view.php'; ?>