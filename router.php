<?php
// Este arquivo organiza o servidor local. As telas estão em index.php e admin.
$endereco = $_SERVER['REQUEST_URI'];
$caminho = parse_url($endereco, PHP_URL_PATH);
$caminho = rawurldecode($caminho);
if ($caminho == '/admin') {
    header('Location: /admin/');
    exit;
}
if ($caminho == '/') {
    include __DIR__ . '/index.php';
    return true;
}
if ($caminho == '/admin/') {
    include __DIR__ . '/admin/painel.php';
    return true;
}
// Somente estas páginas podem ser abertas pelo navegador.
$paginas = array(
    '/index.php',
    '/admin/consultas.php',
    '/admin/estoque.php',
    '/admin/financeiro.php',
    '/admin/login.php',
    '/admin/painel.php',
    '/admin/pets.php',
    '/admin/foto.php',
    '/admin/prontuarios.php',
    '/admin/tutores.php',
    '/admin/usuarios.php',
    '/admin/veterinarios.php'
);
// false manda o servidor do PHP abrir o arquivo solicitado.
if (in_array($caminho, $paginas)) {
    return false;
}
// Permitimos CSS e imagens, mas nunca o banco ou os arquivos internos.
$pasta = dirname($caminho);
$extensao = pathinfo($caminho, PATHINFO_EXTENSION);
if (($pasta == '/img' || $pasta == '/css') && in_array($extensao, array('png','jpg','jpeg','svg','webp','css'))) {
    if (is_file(__DIR__ . $caminho)) { return false; }
}
http_response_code(404);
echo 'Página não encontrada.';
?>
