<?php require_once 'views/shared/header_view.php'; ?>

<h2>Error</h2>
<p><?= htmlspecialchars($_SESSION['error'] ?? "Ha ocurrido un error.", ENT_QUOTES, 'UTF-8') ?></p>
<a href="index.php?action=dashboard">Volver al inicio</a>

<?php require_once 'views/shared/footer_view.php'; ?>