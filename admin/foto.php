<?php
// A fotografia só é exibida para usuários autenticados.
include __DIR__ . '/verificar.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$sql = $pdo->prepare('SELECT foto FROM pets WHERE id = ?');
$sql->execute(array($id));
$foto = $sql->fetchColumn();
if (!$foto || !preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $foto)) {
    http_response_code(404);
    exit;
}
$arquivo = $pastaFotos . '/' . $foto;
if (!is_file($arquivo)) {
    http_response_code(404);
    exit;
}
$imagem = getimagesize($arquivo);
if (!$imagem) {
    http_response_code(404);
    exit;
}
header('Content-Type: ' . $imagem['mime']);
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
readfile($arquivo);
