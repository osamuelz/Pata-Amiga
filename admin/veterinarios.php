<?php
include __DIR__ . '/verificar.php';
$titulo = 'Veterinários';
$erro = '';
$id = 0;
// 1. Valores iniciais do formulário.
$nome = '';
$crmv = '';
$especialidade = '';
$telefone = '';
$email = '';
$situacao = 'Ativo';

// 2. Se a URL tem um id, buscamos os dados para editar.
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $sql = $pdo->prepare('SELECT * FROM veterinarios WHERE id = ?');
    $sql->execute(array($id));
    $registro = $sql->fetch();
    if (!$registro) {
        header('Location: veterinarios.php');
        exit;
    }
    $nome = $registro['nome'];
    $crmv = $registro['crmv'];
    $especialidade = $registro['especialidade'];
    $telefone = $registro['telefone'];
    $email = $registro['email'];
    $situacao = $registro['situacao'];
}

// 3. Recebemos os botões e os campos enviados pelo formulário.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        if (isset($_POST['excluir'])) {
            $sql = $pdo->prepare('DELETE FROM veterinarios WHERE id = ?');
            $sql->execute(array(campo('excluir')));
            header('Location: veterinarios.php');
            exit;
        }
        $nome = campo('nome');
        $crmv = campo('crmv');
        $especialidade = campo('especialidade');
        $telefone = campo('telefone');
        $email = campo('email');
        $situacao = campo('situacao');
        if ($nome == '' || $crmv == '' || $especialidade == '' || $telefone == '' || $email == '') {
            throw new Exception('Preencha todos os campos do veterinário.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Informe um e-mail válido.');
        }
        if ($situacao != 'Ativo' && $situacao != 'Inativo') {
            throw new Exception('Selecione uma situação válida.');
        }
        if ($id == 0) {
            $sql = $pdo->prepare('INSERT INTO veterinarios (nome, crmv, especialidade, telefone, email, situacao) VALUES (?, ?, ?, ?, ?, ?)');
            $sql->execute(array($nome, $crmv, $especialidade, $telefone, $email, $situacao));
        } else {
            $sql = $pdo->prepare('UPDATE veterinarios SET nome = ?, crmv = ?, especialidade = ?, telefone = ?, email = ?, situacao = ? WHERE id = ?');
            $sql->execute(array($nome, $crmv, $especialidade, $telefone, $email, $situacao, $id));
        }
        header('Location: veterinarios.php');
        exit;
    } catch (Exception $e) {
        $erro = 'Não foi possível salvar: confira os campos e os vínculos do cadastro.';
        if (!($e instanceof PDOException)) {
            $erro = $e->getMessage();
        }
    }
}

$registros = $pdo->query('SELECT * FROM veterinarios ORDER BY nome');
// 4. A parte abaixo mostra o formulário e a lista.
include __DIR__ . '/cabecalho.php';
?>
<section class="caixa">
    <h2>Cadastro</h2>
    <p class="ajuda">Preencha os dados fictícios para o projeto acadêmico.</p>
    <?php if ($erro != '') { ?>
    <p class="erro" role="alert"><?php echo texto($erro); ?></p>
    <?php } ?>
    <form method="post">
        <input type="hidden" name="formulario" value="<?php echo $_SESSION['formulario']; ?>">
        <label for="nome">Nome</label>
        <input id="nome" type="text" name="nome" value="<?php echo texto($nome); ?>" required>
        <label for="crmv">CRMV fictício (com UF)</label>
        <input id="crmv" type="text" name="crmv" value="<?php echo texto($crmv); ?>" required>
        <label for="especialidade">Especialidade</label>
        <input id="especialidade" type="text" name="especialidade" value="<?php echo texto($especialidade); ?>" required>
        <label for="telefone">Telefone fictício</label>
        <input id="telefone" type="tel" name="telefone" value="<?php echo texto($telefone); ?>" required>
        <label for="email">E-mail</label>
        <input id="email" type="email" name="email" value="<?php echo texto($email); ?>" required>
        <label for="situacao">Situação</label>
        <select id="situacao" name="situacao" required>
            <option <?php if ($situacao == 'Ativo') { echo 'selected'; } ?>>Ativo</option>
            <option <?php if ($situacao == 'Inativo') { echo 'selected'; } ?>>Inativo</option>
        </select>
        <div class="botoes">
            <button class="botao" type="submit">Salvar cadastro</button>
            <a class="botao contorno" href="veterinarios.php">Voltar à lista</a>
        </div>
    </form>
</section>
<section class="caixa">
    <h2>Cadastros</h2>
    <div class="rolagem-tabela">
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>CRMV fictício</th>
                    <th>Especialidade</th>
                    <th>Telefone</th>
                    <th>E-mail</th>
                    <th>Situação</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = $registros->fetch()) { ?>
                <tr>
                    <td><?php echo texto($item['nome']); ?></td>
                    <td><?php echo texto($item['crmv']); ?></td>
                    <td><?php echo texto($item['especialidade']); ?></td>
                    <td><?php echo texto($item['telefone']); ?></td>
                    <td><?php echo texto($item['email']); ?></td>
                    <td><?php echo texto($item['situacao']); ?></td>
                    <td class="acoes">
                        <a href="veterinarios.php?id=<?php echo $item['id']; ?>">Editar</a>
                        <form method="post">
        <input type="hidden" name="formulario" value="<?php echo $_SESSION['formulario']; ?>">
        <button name="excluir" value="<?php echo $item['id']; ?>">Excluir</button></form>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>
<?php include __DIR__ . '/rodape.php'; ?>

