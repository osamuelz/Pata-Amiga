<?php
include __DIR__ . '/../config/conexao.php';
if (isset($_GET['sair'])) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}
// 1. Contamos as contas para saber se este é o primeiro acesso.
$erro = '';
$sql = $pdo->query('SELECT COUNT(*) FROM usuarios');
$total = $sql->fetchColumn();

// 2. Recebemos o e-mail e a senha enviados pelo formulário.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = campo('email');
    $senha = campo('senha', false);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $senha == '') {
        $erro = 'Preencha um e-mail válido e a senha.';
    } else {
        if ($total == 0) {
            // No primeiro acesso, criamos uma conta de administrador.
            $nome = campo('nome');
            if ($nome == '') {
                $erro = 'Preencha o nome.';
            } else {
                $senhaGuardada = password_hash($senha, PASSWORD_DEFAULT);
                $sql = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, tipo_perfil) VALUES (?, ?, ?, 'admin')");
                $sql->execute(array($nome, $email, $senhaGuardada));
                header('Location: login.php');
                exit;
            }
        } else {
            // Nos próximos acessos, buscamos a conta e conferimos a senha.
            $sql = $pdo->prepare('SELECT * FROM usuarios WHERE email = ?');
            $sql->execute(array($email));
            $conta = $sql->fetch();

            if ($conta) {
                $senhaCorreta = password_verify($senha, $conta['senha']);
                if ($senhaCorreta) {
                    session_regenerate_id(true);
                    $_SESSION['usuario_id'] = $conta['id'];
                    header('Location: painel.php');
                    exit;
                }
            }
            $erro = 'E-mail ou senha incorretos.';
        }
    }
}
// 3. Abaixo fica o HTML da tela de entrada.
?>
<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="color-scheme" content="light">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Entrar no sistema | Pata Amiga</title>
        <link rel="icon" href="../img/favicon.svg">
        <link rel="stylesheet" href="../css/style.css?v=requisitos-20261203">
    </head>
    <body class="tela-login">
        <main class="caixa-login">
            <a class="marca" href="../index.php">
                <img src="../img/favicon.svg" alt="">
                Pata
                <span>Amiga</span>
            </a>
            <h1>Acesso ao sistema</h1>
            <?php if ($erro != '') { ?>
            <p class="erro" role="alert"><?php echo texto($erro); ?></p>
            <?php } ?>
            <p>Vamos cuidar da rotina da clínica?</p>
            <form method="post">
        <input type="hidden" name="formulario" value="<?php echo $_SESSION['formulario']; ?>">
        
                <?php if ($total == 0) { ?>
                <p>Primeiro acesso: cadastre o administrador.</p>
                <label for="nome">Nome</label>
                <input id="nome" name="nome" required>
                <?php } ?>
                <label for="email">E-mail</label>
                <input id="email" type="email" name="email" autocomplete="username" required>
                <label for="senha">Senha</label>
                <input id="senha" type="password" name="senha" autocomplete="current-password" required>
                <button class="botao" type="submit">Entrar</button>
            </form>
            <p>
                <a href="../index.php">Voltar ao site</a>
            </p>
        </main>
    </body>
</html>
