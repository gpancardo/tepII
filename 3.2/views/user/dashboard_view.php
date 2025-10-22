<?php require_once 'views/shared/header_view.php'; ?>

<h2>Dashboard</h2>
<p>Bienvenido, <strong><?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></strong>!</p>
<p>Rol: <?= htmlspecialchars(ucfirst($user['role']), ENT_QUOTES, 'UTF-8') ?></p>

<?php if ($user['role'] === 'admin'): ?>
    <p>Tienes acceso de administrador.</p>
<?php endif; ?>

<?php require_once 'views/shared/footer_view.php'; ?>