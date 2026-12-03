<?php
include __DIR__ . '/verificar.php';
$titulo = 'Tutores';
$erro = '';
$id = 0;
// 1. Valores iniciais do formulário.
$nome = '';
$cpf = '';
$telefone = '';
$email = '';
$endereco = '';

// 2. Se a URL tem um id, buscamos os dados para editar.
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $sql = $pdo->prepare('SELECT * FROM tutores WHERE id = ?');
    $sql->execute(array($id));
    $registro = $sql->fetch();
    if (!$registro) {
        header('Location: tutores.php');
        exit;
    }
    $nome = $registro['nome'];
    $cpf = $registro['cpf'];
    $telefone = $registro['telefone'];
    $email = $registro['email'];
    $endereco = $registro['endereco'];
}

// 3. Recebemos os botões e os campos enviados pelo formulário.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        if (isset($_POST['excluir'])) {
            $sql = $pdo->prepare('DELETE FROM tutores WHERE id = ?');
            $sql->execute(array(campo('excluir')));
            header('Location: tutores.php');
            exit;
        }
        $nome = campo('nome');
        $cpf = campo('cpf');
        $telefone = campo('telefone');
        $email = campo('email');
        $endereco = campo('endereco');
        if ($nome == '' || $cpf == '' || $telefone == '' || $email == '' || $endereco == '') {
            throw new Exception('Preencha nome, CPF fictício, telefone, e-mail e endereço.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Informe um e-mail válido.');
        }
        if ($id == 0) {
            $sql = $pdo->prepare('INSERT INTO tutores (nome, cpf, telefone, email, endereco, data_cadastro) VALUES (?, ?, ?, ?, ?, ?)');
            $sql->execute(array($nome, $cpf, $telefone, $email, $endereco, date('Y-m-d')));
        } else {
            $sql = $pdo->prepare('UPDATE tutores SET nome = ?, cpf = ?, telefone = ?, email = ?, endereco = ? WHERE id = ?');
            $sql->execute(array($nome, $cpf, $telefone, $email, $endereco, $id));
        }
        header('Location: tutores.php');
        exit;
    } catch (Exception $e) {
        $erro = 'Não foi possível salvar: confira os campos e os vínculos do cadastro.';
        if (!($e instanceof PDOException)) {
            $erro = $e->getMessage();
        }
    }
}

$registros = $pdo->query('SELECT * FROM tutores ORDER BY nome');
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
        <label for="cpf">CPF fictício</label>
        <input id="cpf" type="text" name="cpf" value="<?php echo texto($cpf); ?>" required>
        <label for="telefone">Telefone fictício</label>
        <input id="telefone" type="tel" name="telefone" value="<?php echo texto($telefone); ?>" required>
        <label for="email">E-mail</label>
        <input id="email" type="email" name="email" value="<?php echo texto($email); ?>" required>
        <label for="endereco">Endereço fictício</label>
        <input id="endereco" type="text" name="endereco" value="<?php echo texto($endereco); ?>" required>
        <div class="botoes">
            <button class="botao" type="submit">Salvar cadastro</button>
            <a class="botao contorno" href="tutores.php">Voltar à lista</a>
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
                    <th>CPF fictício</th>
                    <th>Telefone</th>
                    <th>E-mail</th>
                    <th>Endereço</th>
                    <th>Cadastro</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = $registros->fetch()) { ?>
                <tr>
                    <td><?php echo texto($item['nome']); ?></td>
                    <td><?php echo texto($item['cpf']); ?></td>
                    <td><?php echo texto($item['telefone']); ?></td>
                    <td><?php echo texto($item['email']); ?></td>
                    <td><?php echo texto($item['endereco']); ?></td>
                    <td><?php echo texto($item['data_cadastro']); ?></td>
                    <td class="acoes">
                        <a href="tutores.php?id=<?php echo $item['id']; ?>">Editar</a>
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

