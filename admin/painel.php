<?php
include __DIR__ . '/verificar.php';
$titulo = 'Bem-vindo à Pata Amiga';
$sql = $pdo->query('SELECT COUNT(*) FROM tutores');
$totalTutores = $sql->fetchColumn();
$sql = $pdo->query('SELECT COUNT(*) FROM pets');
$totalPets = $sql->fetchColumn();
$sql = $pdo->query('SELECT COUNT(*) FROM veterinarios');
$totalVeterinarios = $sql->fetchColumn();
$sql = $pdo->query('SELECT COUNT(*) FROM consultas');
$totalConsultas = $sql->fetchColumn();
$sql = $pdo->query('SELECT COUNT(*) FROM mensagens');
$totalMensagens = $sql->fetchColumn();
$sql = $pdo->query('SELECT COUNT(*) FROM medicamentos WHERE quantidade <= estoque_minimo');
$estoqueBaixo = $sql->fetchColumn();
$mensagens = $pdo->query('SELECT * FROM mensagens ORDER BY id DESC');
include __DIR__ . '/cabecalho.php';
?>
<p>Organize os atendimentos, os animais e os cuidados da clínica.</p>
<div class="grade-tres">
    <a class="caixa cartao-painel" href="tutores.php">
        <strong><?php echo $totalTutores; ?></strong>
        <span>Tutores cadastrados</span>
    </a>
    <a class="caixa cartao-painel" href="pets.php">
        <strong><?php echo $totalPets; ?></strong>
        <span>Pets cadastrados</span>
    </a>
    <a class="caixa cartao-painel" href="veterinarios.php">
        <strong><?php echo $totalVeterinarios; ?></strong>
        <span>Veterinários</span>
    </a>
    <a class="caixa cartao-painel" href="consultas.php">
        <strong><?php echo $totalConsultas; ?></strong>
        <span>Consultas no histórico</span>
    </a>
    <a class="caixa cartao-painel" href="painel.php#mensagens">
        <strong><?php echo $totalMensagens; ?></strong>
        <span>Contatos do site</span>
    </a>
    <a class="caixa cartao-painel" href="estoque.php">
        <strong><?php echo $estoqueBaixo; ?></strong>
        <span>Itens com estoque baixo</span>
    </a>
</div>
<section class="caixa">
    <h2>Como começar</h2>
    <ol>
        <li>
            Cadastre o tutor e o veterinário.
        </li>
        <li>
            Cadastre o pet e escolha seu tutor.
        </li>
        <li>
            Agende a consulta escolhendo o pet e o profissional.
        </li>
        <li>
            Registre o atendimento no prontuário e o pagamento no financeiro.
        </li>
    </ol>
    <p>Os campos CPF, CRMV, telefone e endereço devem conter somente informações fictícias.</p>
</section>
<h2 id="mensagens">Mensagens do site</h2>
<p>O formulário público guarda contatos. Ele não envia e-mails nem confirma agendamentos automaticamente.</p>
<?php while ($mensagem = $mensagens->fetch()) { ?>
<article class="caixa">
    <h2><?php echo texto($mensagem['nome']); ?></h2>
    <p>
        <strong>Serviço:</strong>
        <?php echo texto($mensagem['servico']); ?>
    </p>
    <p>
        <strong>E-mail:</strong>
        <?php echo texto($mensagem['email']); ?>
    </p>
    <p>
        <strong>Telefone:</strong>
        <?php echo texto($mensagem['telefone']); ?>
    </p>
    <p>
        <strong>Recebida em:</strong>
        <?php echo texto($mensagem['criada_em']); ?>
    </p>
    <p class="texto-longo"><?php echo texto($mensagem['mensagem']); ?></p>
</article>
<?php } ?>
<?php include __DIR__ . '/rodape.php'; ?>

