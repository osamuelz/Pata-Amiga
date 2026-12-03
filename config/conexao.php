<?php
include __DIR__ . '/validacao.php';
// A sessão mantém o login e identifica os formulários deste navegador.
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');
session_start();
// O código aleatório liga os formulários à sessão deste navegador.
if (empty($_SESSION['formulario'])) {
    $codigoAleatorio = random_bytes(16);
    $_SESSION['formulario'] = bin2hex($codigoAleatorio);
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!hash_equals($_SESSION['formulario'], campo('formulario'))) {
        http_response_code(403);
        exit('Atualize a página e envie o formulário novamente.');
    }
}

// Mostra um texto sem transformar o conteúdo em HTML.
function texto($valor) {
    $texto = (string) $valor;
    $textoSeguro = htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    return $textoSeguro;
}

// 1. Escolhemos a pasta onde o banco será guardado.
$pastaDados = __DIR__ . '/../database';

// No Render esta variável aponta para o disco persistente.
// No computador ela fica vazia, então usamos a pasta database normalmente.
$pastaHospedagem = getenv('PATA_DADOS');
if ($pastaHospedagem) {
    $pastaDados = $pastaHospedagem;
}
if (!is_dir($pastaDados)) {
    mkdir($pastaDados, 0775, true);
}
// 2. Abrimos a conexão. PDO é a ferramenta do PHP que conversa com o SQLite.
$arquivoBanco = $pastaDados . '/pata-amiga.sqlite';
$pdo = new PDO('sqlite:' . $arquivoBanco);
// O PDO é uma ferramenta pronta do PHP. Não criamos classes próprias.
// Se o banco recusar uma operação, podemos tratar o erro com try/catch.
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
// Mantém os vínculos: por exemplo, um pet precisa de um tutor existente.
$pdo->exec('PRAGMA foreign_keys = ON');
$pdo->exec('PRAGMA busy_timeout = 5000');

// 3. Criamos as tabelas que ainda não existem.
$estrutura = file_get_contents(__DIR__ . '/../database/estrutura.sql');
$pdo->exec($estrutura);
// Atualiza bancos antigos sem apagar os dados.
$colunas = $pdo->query('PRAGMA table_info(pets)')->fetchAll(PDO::FETCH_COLUMN, 1);
if (!in_array('foto', $colunas)) {
    $pdo->exec("ALTER TABLE pets ADD COLUMN foto TEXT NOT NULL DEFAULT ''");
}

// As fotos acompanham o banco no disco persistente da hospedagem.
$pastaFotos = $pastaDados . '/fotos';
if (!is_dir($pastaFotos)) {
    mkdir($pastaFotos, 0775, true);
}

date_default_timezone_set('America/Sao_Paulo');
include __DIR__ . '/atualizacao.php';
include __DIR__ . '/exemplos.php';
?>
