<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="color-scheme" content="light">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo $titulo; ?> | Pata Amiga</title>
        <link rel="icon" href="../img/favicon.svg">
        <link rel="stylesheet" href="../css/style.css?v=requisitos-20261203">
    </head>
    <body class="painel">
        <header class="topo-painel">
            <div class="container linha">
                <a class="marca" href="painel.php">
                    <img src="../img/favicon.svg" alt="">
                    Pata
                    <span>Amiga</span>
                </a>
                <div class="linha">
                    <span>Olá, <?php echo texto($usuario['nome']); ?></span>
                    <a href="../index.php">Ver site</a>
                    <a href="login.php?sair=1">Sair</a>
                </div>
            </div>
        </header>
        <nav class="container menu-painel" aria-label="Menu do sistema">
            <a href="painel.php">Início</a>
            <a href="tutores.php">Tutores</a>
            <a href="pets.php">Pets</a>
            <a href="veterinarios.php">Veterinários</a>
            <a href="consultas.php">Consultas</a>
            <a href="prontuarios.php">Prontuários</a>
            <a href="financeiro.php">Financeiro</a>
            <a href="estoque.php">Medicamentos</a>
            <a href="painel.php#mensagens">Mensagens</a>
            <?php if ($usuario['tipo_perfil'] == 'admin') { ?>
            <a href="usuarios.php">Usuários</a>
            <?php } ?>
        </nav>
        <main class="container conteudo-painel">
            <h1><?php echo $titulo; ?></h1>
