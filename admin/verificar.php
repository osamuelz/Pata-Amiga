<?php
include __DIR__ . '/../config/conexao.php';

// Quem não fez login volta para a tela de entrada.
if (empty($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

// Buscamos o usuário novamente para conferir se a conta ainda existe.
$sql = $pdo->prepare('SELECT id, nome, tipo_perfil, principal, tutor_id FROM usuarios WHERE id = ?');
$sql->execute(array($_SESSION['usuario_id']));
$usuario = $sql->fetch();
if (!$usuario) {
    unset($_SESSION['usuario_id']);
    header('Location: login.php');
    exit;
}
$administradorPrincipal = (bool) $usuario['principal'];
?>
